<?php
/** Retire the public directory and Guangzhou after taking a database backup. */
if (!defined('WP_CLI') || !WP_CLI) {
	exit;
}

$slugs = ['beijing', 'shanghai', 'xian', 'guilin', 'hangzhou', 'suzhou'];
$directory = get_page_by_path('destinations');
$guangzhou = get_page_by_path('destinations/guangzhou');
$hub = get_page_by_path('explore-china');
$home = get_post((int) get_option('page_on_front'));
$menu_id = (int) (get_nav_menu_locations()['menu-1'] ?? 0);
if (!$directory || $directory->post_status !== 'publish' || !$guangzhou || !$hub || !$home || !$menu_id || !EMPTY_TRASH_DAYS) {
	WP_CLI::error('Expected published directory, homepage, Explore China and enabled trash.');
}

$cities = [];
foreach ($slugs as $slug) {
	$city = get_page_by_path('destinations/' . $slug);
	if (!$city || $city->post_status !== 'publish' || (int) $city->post_parent !== $directory->ID) {
		WP_CLI::error('Unexpected city state: ' . $slug);
	}
	$cities[$slug] = $city;
}

$children = static function (int $id, string $status = 'any'): array {
	return get_posts([
		'post_type' => 'page', 'post_parent' => $id, 'post_status' => $status,
		'numberposts' => -1, 'orderby' => 'ID', 'order' => 'ASC',
	]);
};
$expected = array_map(static fn($city) => $city->ID, array_values($cities));
$expected[] = $guangzhou->ID;
if (array_diff($expected, wp_list_pluck($children($directory->ID), 'ID'))
	|| array_diff(wp_list_pluck($children($directory->ID), 'ID'), $expected)) {
	WP_CLI::error('Unexpected directory children. Review before changing the hierarchy.');
}
$public_routes = [];
foreach ($cities as $city) {
	foreach (array_merge([$city], get_pages(['child_of' => $city->ID, 'post_status' => 'publish'])) as $page) {
		$public_routes[$page->ID] = get_permalink($page);
	}
}
$guangzhou_children = get_pages(['child_of' => $guangzhou->ID, 'post_status' => 'publish']);

$remove_block = static function (string $content, string $class) {
	$found = 0;
	$prune = static function (array $blocks, array $fragments) use (&$prune, &$found, $class): array {
		$kept = [];
		$drop = [];
		foreach ($blocks as $block) {
			if (in_array($class, explode(' ', $block['attrs']['className'] ?? ''), true)) {
				$found++;
				$drop[] = true;
				continue;
			}
			$drop[] = false;
			[$block['innerBlocks'], $block['innerContent']] = $prune($block['innerBlocks'], $block['innerContent']);
			$kept[] = $block;
		}
		$index = 0;
		$fragments = array_values(array_filter($fragments, static function ($fragment) use ($drop, &$index) {
			return $fragment !== null || !$drop[$index++];
		}));
		return [$kept, $fragments];
	};
	[$blocks] = $prune(parse_blocks($content), []);
	if ($found !== 1) {
		WP_CLI::error('Expected exactly one matching block for ' . $class);
	}
	return serialize_blocks($blocks);
};
$home_content = $remove_block($home->post_content, 'cws-destination-card--guangzhou');
$hub_content = $remove_block($hub->post_content, 'cws-explore-place--guangzhou');
$hub_content = $remove_block($hub_content, 'cws-explore-section__action');
$shanghai = $cities['shanghai'];
$shanghai_content = str_replace('<a href="/destinations/">Places to go</a>', '<a href="/explore-china/">Explore China</a>', $shanghai->post_content, $changed);
if ($changed !== 1) {
	WP_CLI::error('The Shanghai directory link changed. Review it before proceeding.');
}

$menu = [];
foreach (wp_get_nav_menu_items($menu_id) as $item) {
	$menu[get_post_meta($item->ID, '_cws_nav_key', true)] = $item;
}
$group = $menu['group-places'] ?? null;
$remove = ['destination-guangzhou', 'view-all-places'];
if (!$group || (int) $group->object_id !== $directory->ID) {
	WP_CLI::error('Unexpected Places to Go menu group.');
}
foreach ($remove as $key) {
	if (!isset($menu[$key]) || (int) $menu[$key]->menu_item_parent !== $group->ID) {
		WP_CLI::error('Unexpected menu item: ' . $key);
	}
}
if (in_array('check', $args ?? [], true)) {
	WP_CLI::success('Preflight passed for ' . count($public_routes) . ' retained URLs.');
	return;
}

$check = static function ($result, string $operation): int {
	if (is_wp_error($result) || !$result) {
		WP_CLI::error($operation . ' failed. Check the pre-change backup.');
	}
	return (int) $result;
};

// Use a private parent to preserve the hierarchical URLs when the original
// directory is trashed and its slug is released.
$parent_id = $check(wp_insert_post([
	'post_type' => 'page', 'post_status' => 'private', 'post_title' => 'Destinations (URL structure)',
	'post_name' => 'cws-destinations-url-structure', 'comment_status' => 'closed', 'ping_status' => 'closed',
	'meta_input' => ['_cws_destination_url_parent' => '1'],
], true), 'Create private parent');
foreach ($guangzhou_children as $page) {
	$check(wp_update_post(['ID' => $page->ID, 'post_status' => 'draft'], true), 'Retire Guangzhou child');
}
$check((bool) wp_trash_post($guangzhou->ID), 'Trash Guangzhou');
$check((bool) wp_trash_post($directory->ID), 'Trash public directory');
$check(wp_update_post(['ID' => $parent_id, 'post_name' => 'destinations'], true), 'Set directory slug');
if (get_post_field('post_name', $parent_id) !== 'destinations') {
	WP_CLI::error('The private parent did not receive the destinations slug.');
}
foreach ($cities as $city) {
	$check(wp_update_post(['ID' => $city->ID, 'post_parent' => $parent_id], true), 'Move ' . $city->post_name);
}
foreach ($public_routes as $id => $url) {
	if (get_permalink($id) !== $url || get_post_status($id) !== 'publish') {
		WP_CLI::error('A retained URL or status changed: ' . $url);
	}
}

// The existing menu walker renders this group heading as a label.
$check(wp_update_nav_menu_item($menu_id, $group->ID, [
	'menu-item-title' => $group->title, 'menu-item-url' => '#', 'menu-item-type' => 'custom',
	'menu-item-status' => 'publish', 'menu-item-parent-id' => $group->menu_item_parent,
	'menu-item-position' => $group->menu_order, 'menu-item-classes' => implode(' ', $group->classes),
]), 'Disconnect group from retired page');
foreach ($remove as $key) {
	$check((bool) wp_trash_post($menu[$key]->ID), 'Remove ' . $key . ' menu entry');
}
foreach ([$home->ID => $home_content, $hub->ID => $hub_content, $shanghai->ID => $shanghai_content] as $id => $content) {
	$check(wp_update_post(wp_slash(['ID' => $id, 'post_content' => $content]), true), 'Update content ' . $id);
}

WP_CLI::success(sprintf(
	'Retired pages %d and %d, drafted %d Guangzhou children, and preserved %d published URLs under private parent %d.',
	$directory->ID, $guangzhou->ID, count($guangzhou_children), count($public_routes), $parent_id
));
