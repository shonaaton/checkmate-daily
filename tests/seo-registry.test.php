<?php
// Isolated WordPress contract tests; run with php tests/seo-registry.test.php.
$options = $metadata = $hooks = $builds = $purges = array();
$can_edit = true;
$wpdb = new class {
    public $prefix = 'wp_';
    public $valid_schema = true;
    function get_row( $sql ) { return (object) array( 'Key' => $this->valid_schema ? 'PRI' : '', 'Extra' => $this->valid_schema ? 'auto_increment' : '' ); }
};
function add_action( $name, $callback, $priority = 10, $args = 1 ) { $GLOBALS['hooks'][$name][] = $callback; }
function add_filter( $name, $callback, $priority = 10, $args = 1 ) { add_action( $name, $callback ); }
function current_user_can( $cap, $id ) { return $GLOBALS['can_edit']; }
function get_post_type( $id ) { return 'post'; }
function get_option( $key, $default = false ) { return $GLOBALS['options'][$key] ?? $default; }
function update_option( $key, $value, $autoload = null ) { $GLOBALS['options'][$key] = $value; return true; }
function delete_option( $key ) { unset( $GLOBALS['options'][$key] ); }
function wp_unslash( $value ) { return stripslashes( $value ); }
function wp_slash( $value ) { return addslashes( $value ); }
function sanitize_textarea_field( $value ) { return trim( strip_tags( $value ) ); }
function sanitize_key( $value ) { return $value; }
function current_time( $format ) { return '2026-10-05 12:00:00'; }
function wp_json_encode( $value ) { return json_encode( $value ); }
function clean_post_cache( $id ) {}
function wp_is_post_autosave( $id ) { return false; }
function wp_is_post_revision( $id ) { return false; }
function wp_verify_nonce( $nonce, $action ) { return $nonce === 'valid'; }
function get_post_meta( $id, $key = '', $single = false ) {
    $filtered = cd_restore_yoast_editor_meta_on_read( null, $id, $key, $single );
    if ( null !== $filtered ) return $filtered;
    $meta = $GLOBALS['metadata'][$id] ?? array();
    return '' === $key ? $meta : ( $single ? ( $meta[$key][0] ?? '' ) : ( $meta[$key] ?? array() ) );
}
function update_post_meta( $id, $key, $value ) {
    $value = wp_unslash( $value );
    $GLOBALS['metadata'][$id][$key] = array( $value );
    cd_sync_yoast_editor_registry( 1, $id, $key, $value );
    return true;
}
function delete_post_meta( $id, $key ) { unset( $GLOBALS['metadata'][$id][$key] ); }
function do_action( $name, $id ) { if ( 'litespeed_purge_post' === $name ) $GLOBALS['purges'][] = $id; }
class WPSEO_Utils { static function sanitize_text_field( $value ) { return trim( strip_tags( $value ) ); } }
class WP_Post { public $ID = 9607; public $post_type = 'post'; }
class WP_REST_Request {
    function __construct( private $params ) {}
    function get_param( $key ) { return $this->params[$key] ?? null; }
}
class WP_REST_Response {
    function __construct( private $data ) {}
    function get_data() { return $this->data; }
    function set_data( $data ) { $this->data = $data; }
}
class FakeRepository { function find_by_id_and_type( $id, $type, $create ) { return (object) array( 'object_id' => $id, 'id' => 1 ); } }
class FakeBuilder {
    function build_for_id_and_type( $id, $type, $existing ) {
        if ( $existing->object_id !== $id ) throw new Exception( 'Wrong indexable' );
        $GLOBALS['builds'][] = get_post_meta( $id );
    }
}
class FakeClasses { function get( $name ) { return str_contains( $name, 'Repository' ) ? new FakeRepository() : new FakeBuilder(); } }
function YoastSEO() { return (object) array( 'classes' => new FakeClasses() ); }

$source = file_get_contents( __DIR__ . '/../functions.php' );
$start = strpos( $source, 'function cd_get_yoast_editor_meta_keys()' );
$end = strpos( $source, 'function cd_ajax_save_yoast_editor_values()', $start );
eval( substr( $source, $start, $end - $start ) );
function same( $expected, $actual, $label ) {
    if ( $expected !== $actual ) throw new Exception( $label . ': ' . var_export( $actual, true ) );
    echo "PASS $label\n";
}

$title = '_yoast_wpseo_title';
$description = '_yoast_wpseo_metadesc';
$metadata[9607] = array( $title => array( 'Original article' ), 'unrelated' => array( 'keep' ) );
cd_store_yoast_editor_values( 9607, array( $title => 'Hrishikesh', $description => "Winner's path C:\\chess %%date%%" ) );
same( 'Hrishikesh', get_post_meta( 9607, $title, true ), 'individual metadata read' );
same( array( 'Hrishikesh' ), get_post_meta( 9607 )[$title], 'Yoast all-metadata read' );
same( array( 'keep' ), get_post_meta( 9607 )['unrelated'], 'unrelated metadata preserved' );
same( "Winner's path C:\\chess %%date%%", get_post_meta( 9607, $description, true ), 'slashes and Yoast variables preserved' );
same( 'Hrishikesh', $builds[0][$title][0], 'indexable rebuilt with saved SEO' );
same( array(9607), $purges, 'public cache purged after SEO save' );
unset( $metadata[9607][$title] );
same( 'Hrishikesh', get_post_meta( 9607 )[$title][0], 'Yoast reload recovers missing database row' );
cd_store_yoast_editor_values( 9607, array( $title => '' ) );
$metadata[9607][$title] = array( 'Old copied title' );
same( '', get_post_meta( 9607 )[$title][0], 'explicit clear cannot resurrect copied title' );
update_post_meta( 9607, $title, 'Native Yoast update' );
same( 'Native Yoast update', get_post_meta( 9607, $title, true ), 'native saves update backup' );
update_post_meta( 9700, $title, 'Cloned title' );
same( 'Cloned title', cd_get_yoast_editor_registry(9700)[$title], 'duplicate metadata gets its own backup' );
same( 'Native Yoast update', cd_get_yoast_editor_registry(9607)[$title], 'clone cannot change original backup' );
$request = new WP_REST_Request( array( 'meta' => array( $title => 'Stale meta' ), 'cd_yoast_editor_values' => array( $title => 'Captured form' ) ) );
same( array( $title => 'Captured form' ), cd_get_yoast_values_from_rest_request( $request ), 'captured form takes precedence over stale REST meta' );
$can_edit = false;
same( false, cd_store_yoast_editor_values(9607, array($title => 'Forbidden')), 'unauthorized write refused' );
same( 'Native Yoast update', cd_get_yoast_editor_registry(9607)[$title], 'unauthorized write leaves backup unchanged' );
$can_edit = true;
$_POST = array('ID' => 9607, 'yoast_free_metabox_nonce' => 'invalid', 'yoast_wpseo_title' => 'Forbidden');
cd_restore_classic_yoast_values_after_save(9607, new WP_Post(), true);
same( 'Native Yoast update', get_post_meta(9607, $title, true), 'classic save validates nonce' );
$_POST['yoast_free_metabox_nonce'] = 'valid';
$_POST['yoast_wpseo_title'] = wp_slash("Hrishikesh's title");
cd_restore_classic_yoast_values_after_save(9607, new WP_Post(), true);
same( "Hrishikesh's title", get_post_meta(9607, $title, true), 'classic save unslashes exactly once' );
same( array('cd_restore_classic_yoast_values_after_save'), $hooks['wp_insert_post'], 'classic restore runs after Yoast save hook' );
$response = new WP_REST_Response(array('meta' => array('unrelated' => 'keep')));
cd_include_yoast_editor_values_in_rest_response($response, new WP_Post(), new WP_REST_Request(array('context' => 'edit')));
same( "Hrishikesh's title", $response->get_data()['meta'][$title], 'save response returns saved metadata rather than stale defaults' );
same( cd_get_yoast_editor_registry(9607), $response->get_data()['cd_yoast_editor_values'], 'save response confirms persisted registry' );
$public_response = new WP_REST_Response(array('meta' => array()));
cd_include_yoast_editor_values_in_rest_response($public_response, new WP_Post(), new WP_REST_Request(array('context' => 'view')));
same( array('meta' => array()), $public_response->get_data(), 'public REST reads do not expose private editor fields' );
cd_restore_yoast_values_after_rest_save(new WP_Post(), new WP_REST_Request(array('cd_yoast_editor_values' => array($title => 'Confirmed'))), false);
$confirmed_response = new WP_REST_Response(array());
cd_include_yoast_editor_values_in_rest_response($confirmed_response, new WP_Post(), new WP_REST_Request(array('context' => 'edit')));
same( true, $confirmed_response->get_data()['cd_yoast_editor_saved'], 'REST write acknowledges canonical saved values' );
$wpdb->valid_schema = false;
$build_count = count($builds);
cd_store_yoast_editor_values(9607, array($title => 'Latest title'));
same( $build_count, count($builds), 'broken imported index table is never rebuilt unsafely' );
same( 'Latest title', get_post_meta(9607)[$title][0], 'SEO still saves with broken index table' );
