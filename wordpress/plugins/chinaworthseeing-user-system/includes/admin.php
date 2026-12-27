<?php
namespace CWS\Members;
defined('ABSPATH') || exit;

const ADMIN_PAGE = 'cws-member-admin';
const PAGE_SIZE = 15;

add_action('admin_menu', static function () {
    $hook = add_menu_page('ChinaWorthSeeing Admin', 'ChinaWorthSeeing Admin', 'manage_options',
        ADMIN_PAGE, __NAMESPACE__ . '\dashboard', 'dashicons-groups', 58);
    add_action("load-$hook", static fn() => asset('admin'));
});

function admin_url_for(array $args = []): string {
    return add_query_arg(['page' => ADMIN_PAGE] + $args, admin_url('admin.php'));
}

function require_manager(): void {
    if (!current_user_can('manage_options') || !current_user_can('list_users')) {
        wp_die('Access denied.', '', ['response' => 403]);
    }
}

add_action('admin_post_cws_member_status', static function () {
    require_manager();
    $id = absint(post('member'));
    $op = post('operation');
    check_admin_referer('cws_' . $op . '_' . $id);
    $target = get_userdata($id);
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !member($target) || $id === get_current_user_id()
        || !current_user_can('edit_user', $id) || !in_array($op, ['disable', 'enable'], true)) {
        wp_die('Cannot modify this account.', '', ['response' => 403]);
    }
    $changed = $op === 'disable'
        ? add_user_meta($id, '_cws_disabled', '1', true)
        : delete_user_meta($id, '_cws_disabled', '1');
    if ($op === 'disable') {
        \WP_Session_Tokens::get_instance($id)->destroy_all();
    }
    if ($changed) {
        record($target, $op, get_current_user_id());
    }
    go(admin_url_for(['member' => $id, 'result' => $changed ? $op : 'unchanged']));
});

function status_form(\WP_User $user): void {
    $op = disabled($user) ? 'enable' : 'disable';
    ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <?php wp_nonce_field('cws_' . $op . '_' . $user->ID); ?>
        <input type="hidden" name="action" value="cws_member_status">
        <input type="hidden" name="member" value="<?php echo (int) $user->ID; ?>">
        <input type="hidden" name="operation" value="<?php echo esc_attr($op); ?>">
        <button class="button" type="submit"><?php echo $op === 'disable' ? '停用账户' : '恢复账户'; ?></button>
    </form>
    <?php
}

function member_query(array $args = []): \WP_User_Query {
    return new \WP_User_Query($args + [
        'role' => 'subscriber', 'role__not_in' => array_diff(array_keys(wp_roles()->roles), ['subscriber']),
        'fields' => 'ID', 'count_total' => true, 'number' => 1,
    ]);
}

function summary(): void {
    $today = current_datetime()->setTime(0, 0);
    $since = static fn($date) => member_query(['date_query' => [[
        'after' => gmdate('Y-m-d H:i:s', $date->getTimestamp()), 'inclusive' => true,
    ]]])->get_total();
    $metrics = [
        '注册用户总数' => member_query()->get_total(),
        '今日新增' => $since($today),
        '近七天新增' => $since($today->modify('-6 days')),
        '今日登录用户' => member_query(['meta_key' => '_cws_last_login', 'meta_value' => $today->getTimestamp(),
            'meta_type' => 'NUMERIC', 'meta_compare' => '>='])->get_total(),
        '已停用用户' => member_query(['meta_key' => '_cws_disabled', 'meta_value' => '1'])->get_total(),
    ];
    echo '<div class="cwsu-metrics">';
    foreach ($metrics as $label => $value) {
        echo '<div>' . esc_html($label) . '<strong>' . (int) $value . '</strong></div>';
    }
    echo '</div><p>统计范围为普通订阅用户。登录人数按用户去重，近七天含今天。站点时区 ' . esc_html(wp_timezone_string()) . '</p>';
}

function pager(int $total, int $page, array $args): void {
    $pages = (int) ceil($total / PAGE_SIZE);
    if ($pages < 2) {
        return;
    }
    echo '<div class="tablenav"><div class="tablenav-pages">' . wp_kses_post(paginate_links([
        'base' => str_replace('999999', '%#%', admin_url_for($args + ['paged' => 999999])),
        'format' => '', 'current' => $page, 'total' => $pages, 'prev_text' => '上一页', 'next_text' => '下一页',
        'add_args' => false,
    ])) . '</div></div>';
}

function events(int $id, int $page): void {
    global $wpdb;
    $where = $id ? $wpdb->prepare(' WHERE user_id = %d', $id) : '';
    $table = table();
    $total = (int) $wpdb->get_var("SELECT COUNT(*) FROM $table" . $where);
    $rows = $wpdb->get_results($wpdb->prepare(
        "SELECT user_id, actor_id, event, occurred_at FROM $table" . $where . ' ORDER BY id DESC LIMIT %d OFFSET %d',
        PAGE_SIZE, ($page - 1) * PAGE_SIZE));
    echo '<h2>用户活动记录</h2><div class="cwsu-scroll"><table class="widefat striped"><thead><tr><th>时间</th><th>用户编号</th><th>事件</th><th>操作人编号</th></tr></thead><tbody>';
    foreach ($rows as $row) {
        printf('<tr><td>%s</td><td>#%d</td><td>%s</td><td>#%d</td></tr>',
            esc_html(wp_date('Y-m-d H:i:s', (int) $row->occurred_at)), $row->user_id,
            esc_html(EVENTS[$row->event] ?? '其他'), $row->actor_id);
    }
    if (!$rows) {
        echo '<tr><td colspan="4">暂无记录</td></tr>';
    }
    echo '</tbody></table></div>';
    pager($total, $page, $id ? ['member' => $id] : ['view' => 'events']);
}

function members_list(int $page, int $id): void {
    $q = sanitize_text_field(request_value($_GET, 'q'));
    $status = request_value($_GET, 'status');
    $order = request_value($_GET, 'order') === 'ASC' ? 'ASC' : 'DESC';
    $args = ['number' => PAGE_SIZE, 'paged' => $page, 'orderby' => ['registered' => $order, 'ID' => $order], 'fields' => 'all'];
    if ($id) {
        $args = ['include' => [$id], 'fields' => 'all'];
        echo '<h2>会员详情</h2>';
    } else {
        if ($q !== '') {
            $args['search'] = '*' . trim($q, '*') . '*';
            $args['search_columns'] = ['display_name', 'user_email'];
            if (ctype_digit($q)) {
                $args['search_columns'][] = 'ID';
            }
        }
        if (in_array($status, ['active', 'disabled'], true)) {
            $args['meta_query'] = [['key' => '_cws_disabled', 'compare' => $status === 'active' ? 'NOT EXISTS' : 'EXISTS']];
        }
        ?>
        <form class="cwsu-search" method="get" action="<?php echo esc_url(admin_url('admin.php')); ?>">
            <input type="hidden" name="page" value="<?php echo esc_attr(ADMIN_PAGE); ?>">
            <input type="search" name="q" aria-label="搜索会员" placeholder="显示名称、邮箱或编号" value="<?php echo esc_attr($q); ?>">
            <select name="status" aria-label="账户状态">
                <option value="">全部状态</option>
                <option value="active" <?php selected($status, 'active'); ?>>正常</option>
                <option value="disabled" <?php selected($status, 'disabled'); ?>>已停用</option>
            </select>
            <select name="order" aria-label="注册时间排序">
                <option value="DESC" <?php selected($order, 'DESC'); ?>>注册时间从新到旧</option>
                <option value="ASC" <?php selected($order, 'ASC'); ?>>注册时间从旧到新</option>
            </select>
            <button class="button button-primary">搜索</button>
            <a href="<?php echo esc_url(admin_url_for()); ?>">重置</a>
        </form>
        <?php
    }
    $query = member_query($args);
    echo '<div class="cwsu-scroll"><table class="widefat striped"><thead><tr><th>编号</th><th>头像</th><th>显示名称</th><th>邮箱</th><th>注册时间</th><th>最近登录</th><th>状态</th><th>操作</th></tr></thead><tbody>';
    $shown = 0;
    foreach ($query->get_results() as $user) {
        if (!member($user)) {
            continue;
        }
        $shown++;
        $last = (int) get_user_meta($user->ID, '_cws_last_login', true);
        ?>
        <tr>
            <td><?php echo (int) $user->ID; ?></td>
            <td><?php echo avatar($user); ?></td>
            <td><a href="<?php echo esc_url(admin_url_for(['member' => $user->ID])); ?>"><?php echo esc_html($user->display_name); ?></a></td>
            <td><?php echo esc_html($user->user_email); ?></td>
            <td><?php echo esc_html(wp_date('Y-m-d H:i', strtotime($user->user_registered . ' UTC'))); ?></td>
            <td><?php echo $last ? esc_html(wp_date('Y-m-d H:i', $last)) : '暂无记录'; ?></td>
            <td><?php echo disabled($user) ? '已停用' : '正常'; ?></td>
            <td><?php if ($id) { status_form($user); } else { ?>
                <a href="<?php echo esc_url(admin_url_for(['member' => $user->ID])); ?>">查看详情</a>
            <?php } ?></td>
        </tr>
        <?php
    }
    if (!$shown) {
        echo '<tr><td colspan="8">未找到匹配的普通用户</td></tr>';
    }
    echo '</tbody></table></div>';
    if ($id && $shown) {
        events($id, $page);
    } elseif (!$id) {
        pager($query->get_total(), $page, compact('q', 'status', 'order'));
    }
}

function dashboard(): void {
    require_manager();
    $page = max(1, min(100000, absint(request_value($_GET, 'paged'))));
    $id = absint(request_value($_GET, 'member'));
    $logs = request_value($_GET, 'view') === 'events';
    ?>
    <div class="wrap cwsu-admin">
        <h1>ChinaWorthSeeing Admin</h1>
        <?php summary(); ?>
        <nav class="nav-tab-wrapper">
            <a class="nav-tab <?php echo !$logs ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(admin_url_for()); ?>">用户管理</a>
            <a class="nav-tab <?php echo $logs ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url(admin_url_for(['view' => 'events'])); ?>">活动记录</a>
        </nav>
        <?php
        if ($logs) {
            events(0, $page);
        } else {
            members_list($page, $id);
        }
        ?>
    </div>
    <?php
}
