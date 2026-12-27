<?php
namespace CWS\Members;
defined('ABSPATH') || exit;
require_once BASE . '/templates/profile-icons.php';

$profile = (array) get_user_meta($user->ID, PROFILE_KEY, true);
$password_error = $state['error'] && post('operation') === 'password';
$name = $user->display_name;
if ($state['error'] && post('operation') === 'profile' && wp_verify_nonce(post('cws_token'), $state['action'])) {
    try {
        $profile = submitted_profile();
        $name = display_name();
    } catch (\InvalidArgumentException $ignored) {
        // Use the saved values if the posted choices failed validation.
    }
}
$select = static function ($key, $options, $empty = 'Prefer not to say') use ($profile) {
    ?>
    <span class="choice">
        <select name="<?php echo esc_attr($key); ?>">
            <option value=""><?php echo esc_html($empty); ?></option>
            <?php foreach ($options as $value => $label) : ?>
                <option value="<?php echo esc_attr($value); ?>" <?php selected($profile[$key] ?? '', $value); ?>><?php echo esc_html($label); ?></option>
            <?php endforeach; ?>
        </select>
        <?php echo profile_icon('down'); ?>
    </span>
    <?php
};
?>
<main class="cwsu-profile" lang="en" id="primary">
    <div class="banner"><h1>My Account</h1></div>
    <div class="layout">
        <aside class="panel" aria-label="Account details">
            <div class="identity">
                <div class="portrait">
                    <?php echo avatar($user); ?>
                    <button type="button" id="cws-camera" aria-label="Change profile photo" aria-haspopup="dialog">
                        <?php echo profile_icon('photo'); ?>
                    </button>
                </div>
                <div class="details">
                    <h2 id="cws-full"><?php echo esc_html($name); ?></h2>
                    <p class="email"><?php echo esc_html($user->user_email); ?></p>
                    <p class="date"><?php echo profile_icon('date'); ?> Member since <?php
                        echo esc_html(get_date_from_gmt($user->user_registered, 'M Y'));
                    ?></p>
                </div>
            </div>
            <div class="account-actions">
                <button type="button" id="cws-change" aria-haspopup="dialog">
                    <?php echo profile_icon('password'); ?> Change Password <?php echo profile_icon('right'); ?>
                </button>
                <?php logout_form(); ?>
            </div>
        </aside>

        <form class="panel" method="post" action="<?php echo esc_url(route('my-account')); ?>"
            enctype="multipart/form-data" data-profile id="cws-editor" aria-labelledby="cws-info">
            <?php $hidden('profile'); ?>
            <input type="hidden" name="remove_picture" value="">
            <?php if ($state['error'] && !$password_error) : ?>
                <p role="alert"><?php echo esc_html($state['error']); ?></p>
            <?php elseif ($state['notice']) : ?>
                <p role="status"><?php echo esc_html($state['notice']); ?></p>
            <?php endif; ?>
            <h2 id="cws-info">Personal Information</h2>
            <div class="fields">
                <label class="field">Display Name
                    <input type="text" id="cws-name" name="display_name" maxlength="50" required autocomplete="nickname" value="<?php echo esc_attr($name); ?>">
                </label>
                <label class="field">Gender <?php $select('gender', GENDERS); ?></label>
                <label class="field">Place of Birth
                    <input type="text" name="birthplace" maxlength="100" placeholder="City or town" value="<?php echo esc_attr($profile['birthplace'] ?? ''); ?>">
                </label>
                <label class="field">Country of Residence <?php $select('country', countries(), 'Select a country or region'); ?></label>
                <label class="field wide"><span>Religion <small>(optional)</small></span>
                    <?php $select('religion', RELIGIONS); ?>
                </label>
                <label class="field wide" id="cws-custom">Religion in your own words
                    <input type="text" name="custom_religion" maxlength="80" value="<?php echo esc_attr($profile['custom_religion'] ?? ''); ?>">
                </label>
                <label class="field wide">Bio
                    <textarea name="bio" maxlength="300" rows="2" placeholder="Tell us a little about yourself." aria-describedby="cws-count"><?php echo esc_textarea($profile['bio'] ?? ''); ?></textarea>
                </label>
            </div>
            <p id="cws-count"></p>
            <section class="interests" aria-labelledby="cws-travel">
                <h2 id="cws-travel">Travel Interests</h2>
                <p>Select all that apply.</p>
                <div class="tags" role="group" aria-labelledby="cws-travel">
                    <?php foreach (INTERESTS as $value => $label) : ?>
                        <label class="tag">
                            <input type="checkbox" name="interests[]" value="<?php echo esc_attr($value); ?>"
                                <?php checked(in_array($value, $profile['interests'] ?? [], true)); ?>>
                            <span><?php echo profile_icon($value), esc_html($label), profile_icon('check'); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </section>
            <div class="actions">
                <a class="quiet" href="<?php echo esc_url(route('my-account')); ?>">Cancel</a>
                <button class="primary" type="submit">Save Changes</button>
            </div>
        </form>
    </div>
    <dialog id="cws-photo" aria-labelledby="cws-photo-title">
        <button type="button" class="close" aria-label="Close"><?php echo profile_icon('close'); ?></button>
        <h2 id="cws-photo-title">Profile Photo</h2>
        <p>Choose a JPG or PNG up to 2 MB. Select Save Changes to update your profile.</p>
        <input id="cws-picture" type="file" name="picture" form="cws-editor" accept="image/jpeg,image/png" hidden>
        <p role="alert" hidden></p>
        <button type="button" class="primary">Choose Photo</button>
        <button type="button" class="quiet">Remove Photo</button>
    </dialog>
    <dialog class="cwsu-card" id="cws-pass-dialog" aria-labelledby="cws-pass-title">
        <button type="button" class="close" aria-label="Close"><?php echo profile_icon('close'); ?></button>
        <h2 id="cws-pass-title">Change Password</h2>
        <?php if ($password_error) : ?><p role="alert"><?php echo esc_html($state['error']); ?></p><?php endif; ?>
        <form method="post" action="<?php echo esc_url(route('my-account')); ?>">
            <?php $hidden('password'); $secret('current', 'Current Password'); $new_password(); ?>
            <button class="cwsu-primary" type="submit">Update Password</button>
        </form>
    </dialog>
</main>
