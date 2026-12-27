<?php
// Standalone tests: never boot WordPress or touch a site's database.
function ensure($condition, $label) {
    if (!$condition) throw new RuntimeException($label);
}
$root = dirname(__DIR__);
foreach (['apply-home-why-travel.php'=>'section_css', 'apply-explore-architecture.php'=>'css'] as $file=>$variable) {
    $source = file_get_contents($root.'/scripts/wordpress/'.$file);
    preg_match('/\$'. $variable ." = <<<'CSS'\n(.*?)\nCSS;/s", $source, $match);
    ensure(isset($match[1]), 'CSS fixture found');
    ${$variable}=$match[1];
    $start=strpos($source,'// Replace only a known complete section.');
    $end=strpos($source,'if ( null === $updated_css )',$start);
    $code=substr($source,$start,$end-$start);
    $tail="\n/* unrelated */\n.other { color: red; }\n";
    $current_css='/* before */'."\n".trim(${$variable}).$tail;
    eval($code);
    ensure(str_ends_with($updated_css,$tail), 'Preserve trailing CSS: '.$file);
    ensure(str_starts_with($updated_css,'/* before */'), 'Preserve leading CSS');
    $current_css=$updated_css;
    eval($code);
    ensure($current_css===$updated_css,'Idempotent CSS update');
    $current_css='/* only unrelated */';
    eval($code);
    ensure(str_starts_with($updated_css,$current_css),'Append missing section');
    $current_css=$section_start."\n.custom-edit {color:blue}".$tail;
    $rejected=false;
    try { eval($code); } catch (RuntimeException $e) { $rejected=true; }
    ensure($rejected,'Reject ambiguous legacy section');
}
// Load actual restore functions; hook registration is inert in this test.
define('ABSPATH', __DIR__.'/');
function get_option($key) { return 13; }
function get_post_field(...$args) { return 'cws-brand-statement'; }
function wp_get_custom_css() { return $GLOBALS['edited_css']; }
foreach (['apply-home-why-travel.php'=>'Why Travel', 'apply-explore-architecture.php'=>'Explore China Architecture'] as $file=>$label) {
    $GLOBALS['edited_css']='/* ===== '.$label.' — 2026-08-11 ===== */ .edited { color: red; }';
    $rejected=false;
    try { include $root.'/scripts/wordpress/'.$file; }
    catch (RuntimeException $e) { $rejected=str_contains($e->getMessage(), 'Existing CSS section was edited'); }
    ensure($rejected, 'Reject ambiguous CSS before any WordPress write: '.$file);
}
function add_action(...$args) {}
require $root.'/recovery/sanitized-site/tool-source/restore.php';
class TestDatabase {
    public $prefix='wp_'; public $last_error=''; public $counts=[];
    function get_var($sql) { preg_match('/`wp_([^`]+)`/',$sql,$m); return $this->counts[$m[1]] ?? '0'; }
}
$wpdb=new TestDatabase();
cws_restore_require_empty_tables(['posts','fluentform_forms']);
foreach (['posts','fluentform_forms','fluentform_submissions'] as $table) {
    $wpdb->counts=[$table=>'1']; $rejected=false;
    try { cws_restore_require_empty_tables([$table]); } catch (RuntimeException $e) { $rejected=true; }
    ensure($rejected,'Reject occupied '.$table);
}
$wpdb->counts=[]; $wpdb->last_error='query failed'; $rejected=false;
try { cws_restore_require_empty_tables(['posts']); } catch (RuntimeException $e) { $rejected=true; }
ensure($rejected,'Fail closed on database errors');
echo "PASS: CSS preservation, idempotency, ambiguous legacy rejection, restore occupancy and query errors\n";
