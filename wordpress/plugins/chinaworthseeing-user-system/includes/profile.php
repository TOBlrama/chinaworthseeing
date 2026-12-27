<?php
namespace CWS\Members;
defined('ABSPATH') || exit;

use InvalidArgumentException as Invalid;

const PROFILE_KEY = '_cws_travel_profile';
const GENDERS = ['female' => 'Female', 'male' => 'Male', 'nonbinary' => 'Non-binary', 'other' => 'Another gender'];
const RELIGIONS = [
    'none' => 'No religion', 'buddhism' => 'Buddhism', 'christianity' => 'Christianity',
    'hinduism' => 'Hinduism', 'islam' => 'Islam', 'judaism' => 'Judaism',
    'sikhism' => 'Sikhism', 'taoism' => 'Taoism', 'other' => 'Other',
];
const INTERESTS = [
    'heritage' => 'History & Heritage', 'food' => 'Local Food', 'nature' => 'Nature',
    'photography' => 'Photography', 'city' => 'City Walks', 'hiking' => 'Hiking',
    'art' => 'Art & Museums', 'tea' => 'Tea Culture', 'festivals' => 'Festivals',
    'architecture' => 'Architecture',
];

function countries(): array {
    static $countries;
    return $countries ??= json_decode(file_get_contents(BASE . '/assets/countries.json'), true, 2, JSON_THROW_ON_ERROR);
}

function profile_text(string $field, int $limit): string {
    $value = $field === 'bio' ? sanitize_textarea_field(post($field)) : sanitize_text_field(post($field));
    if (!preg_match('/^.{0,' . $limit . '}$/usD', $value)) {
        throw new Invalid("Please shorten your entry to $limit characters.");
    }
    return $value;
}

function profile_choice(string $field, array $options): string {
    $value = post($field);
    if (!isset($_POST[$field]) || !is_string($_POST[$field]) || ($value !== '' && !isset($options[$value]))) {
        throw new Invalid('Please review your profile selections and try again.');
    }
    return $value;
}

function submitted_profile(): array {
    $interests = $_POST['interests'] ?? [];
    if (!is_array($interests) || count($interests) > count(INTERESTS)) {
        throw new Invalid('Please review your travel interests.');
    }
    foreach ($interests as $key) {
        if (!is_string($key) || !isset(INTERESTS[$key])) {
            throw new Invalid('Please select interests from the list.');
        }
    }
    $religion = profile_choice('religion', RELIGIONS);
    $data = [
        'gender' => profile_choice('gender', GENDERS),
        'birthplace' => profile_text('birthplace', 100),
        'country' => profile_choice('country', countries()),
        'religion' => $religion,
        'custom_religion' => $religion === 'other' ? profile_text('custom_religion', 80) : '',
        'bio' => profile_text('bio', 300),
        'interests' => array_values(array_intersect(array_keys(INTERESTS), $interests)),
    ];
    return array_filter($data, static fn($value) => $value !== '' && $value !== []);
}

function update_profile(\WP_User $user): void {
    $name = display_name();
    $profile = submitted_profile();
    $file = $_FILES['picture'] ?? [];
    $changes = [PROFILE_KEY => $profile];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $changes['_cws_avatar'] = thumbnail($file);
    } elseif (post('remove_picture')) {
        $changes['_cws_avatar'] = '';
    }

    $renamed = $name !== $user->display_name;
    if ($renamed && is_wp_error(wp_update_user(['ID' => $user->ID, 'display_name' => wp_slash($name), 'nickname' => wp_slash($name)]))) {
        throw new Invalid('Your name could not be saved.');
    }
    $changed = false;
    foreach ($changes as $key => $value) {
        if (get_user_meta($user->ID, $key, true) === $value) {
            continue;
        }
        if ($value === [] || $value === '') {
            if (!metadata_exists('user', $user->ID, $key)) {
                continue;
            }
            $ok = delete_user_meta($user->ID, $key);
        } else {
            $ok = update_user_meta($user->ID, $key, wp_slash($value));
        }
        if (!$ok) {
            throw new Invalid('Some changes could not be saved. Reload your profile to check and try again.');
        }
        $changed = true;
    }
    // WordPress already records a display name change through profile_update.
    if ($changed && !$renamed) {
        record($user, 'profile');
    }
}
