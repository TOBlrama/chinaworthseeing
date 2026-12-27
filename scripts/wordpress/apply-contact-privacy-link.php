<?php
/** Repair only the managed enquiry form's legacy privacy URL. Back up first. */
defined('ABSPATH') || exit;
$privacy_url = get_privacy_policy_url();
if (!$privacy_url || !function_exists('wpFluent')) {
    throw new RuntimeException('Privacy page or Fluent Forms is unavailable.');
}
$form = wpFluent()->table('fluentform_forms')->where('title', 'like', 'ChinaWorthSeeing Trip Enquiry%')->first();
if (!$form) { throw new RuntimeException('Managed enquiry form not found.'); }
$fields = json_decode($form->form_fields, true);
if (!is_array($fields)) { throw new RuntimeException('Invalid form definition.'); }
$changed = 0;
$repair = static function (&$value) use (&$repair, &$changed, $privacy_url) {
    if (is_array($value)) {
        foreach ($value as &$child) { $repair($child); }
        unset($child);
    } elseif (is_string($value)) {
        $value = str_replace(
            'href="https://www.chinaworthseeing.com/privacy-policy/"',
            'href="'.esc_url($privacy_url).'"', $value, $count
        );
        $changed += $count;
    }
};
$repair($fields);
if ($changed) {
    $result = wpFluent()->table('fluentform_forms')->where('id', $form->id)->update(['form_fields'=>wp_json_encode($fields)]);
    if (!$result) { throw new RuntimeException('Could not save privacy link.'); }
}
echo 'Privacy links repaired: '.$changed.PHP_EOL;
