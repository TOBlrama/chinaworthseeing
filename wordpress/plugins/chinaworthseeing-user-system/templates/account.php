<?php
namespace CWS\Members;
defined('ABSPATH') || exit;
$user = wp_get_current_user();
$token = wp_create_nonce($state['action']);
$args = $state['args'];
$hidden = static function ($op = '') use ($token) {
    printf('<input type="hidden" name="cws_token" value="%s"><input type="hidden" name="operation" value="%s">', esc_attr($token), esc_attr($op));
};
$minimum = password_minimum($slug);
$secret = static function ($field, $label, $new = false) use ($minimum) {
    ?>
    <label for="cws-<?php echo esc_attr($field); ?>"><?php echo esc_html($label); ?></label>
    <div class="cwsu-secret">
        <input id="cws-<?php echo esc_attr($field); ?>" name="<?php echo esc_attr($field); ?>" type="password"
            autocomplete="<?php echo $new ? 'new-password' : 'current-password'; ?>" <?php echo $new ? 'minlength="' . $minimum . '" maxlength="256"' : ''; ?> required>
        <button type="button" aria-pressed="false" aria-controls="cws-<?php echo esc_attr($field); ?>">Show</button>
    </div>
    <?php
};
$new_password = static function ($register = false) use ($secret, $minimum) {
    $secret('password', $register ? 'Password' : 'New Password', true);
    echo "<small>Use $minimum or more characters with letters and a number or symbol.</small>";
    $secret('confirm', $register ? 'Confirm Password' : 'Confirm New Password', true);
};
get_header();
if ($slug === 'my-account' && member($user)) {
    require BASE . '/templates/profile.php';
    get_footer();
    return;
}
?>
<main class="cwsu-main" lang="en" id="primary">
<section class="cwsu-card <?php echo $slug === 'my-account' ? 'cwsu-wide' : ''; ?>">
    <h1><?php echo esc_html(ROUTES[$slug]); ?></h1>
    <?php if ($state['error']) : ?>
        <p role="alert"><?php echo esc_html($state['error']); ?></p>
    <?php elseif ($state['notice']) : ?>
        <p role="status"><?php echo esc_html($state['notice']); ?></p>
    <?php endif; ?>
    <?php if ($slug === 'my-account') : ?>
        <p><a href="<?php echo esc_url(admin_url('profile.php')); ?>">Manage your staff profile</a></p>
        <hr>
        <?php logout_form(); ?>
    <?php elseif ($slug === 'reset-password' && $state['error'] && !isset($_POST['cws_token'])) : ?>
        <a href="<?php echo esc_url(route('forgot-password')); ?>">Request a new link</a>
    <?php else : ?>
        <form method="post">
            <?php $hidden(); ?>
            <?php if ($slug === 'register') : ?>
                <label for="cws-name">Display Name</label>
                <input id="cws-name" type="text" name="display_name" autocomplete="nickname" maxlength="50" required value="<?php echo esc_attr(post('display_name')); ?>">
            <?php elseif ($slug === 'forgot-password') : ?>
                <p>Enter your email address to request a password reset link.</p>
            <?php endif; ?>
            <?php if ($slug !== 'reset-password') : ?>
                <label for="cws-email">Email Address</label>
                <input id="cws-email" type="email" name="email" autocomplete="email" placeholder="Enter your email address" maxlength="100" required value="<?php echo esc_attr(post('email')); ?>">
            <?php endif; ?>
            <?php if ($slug === 'login') : ?>
                <?php $secret('password', 'Password'); ?>
                <div class="cwsu-row">
                    <label class="cwsu-check"><input name="remember" value="1" type="checkbox"> Remember Me</label>
                    <a href="<?php echo esc_url(route('forgot-password')); ?>">Forgot Password?</a>
                </div>
            <?php elseif ($slug !== 'forgot-password') : ?>
                <?php $new_password($slug === 'register'); ?>
            <?php endif; ?>
            <button class="cwsu-primary" type="submit"><?php echo esc_html(['login' => 'Log In', 'register' => 'Create Account', 'forgot-password' => 'Send Reset Link', 'reset-password' => 'Reset Password'][$slug]); ?></button>
        </form>
        <p class="cwsu-switch">
            <?php if ($slug === 'login') : ?>
                Don't have an account? <a href="<?php echo esc_url(route('register', $args)); ?>">Register</a>
            <?php else : ?>
                <?php echo $slug === 'register' ? 'Already have an account?' : ''; ?>
                <a href="<?php echo esc_url(route('login', $args)); ?>">Log in</a>
            <?php endif; ?>
        </p>
    <?php endif; ?>
</section>
</main>
<?php get_footer(); ?>
