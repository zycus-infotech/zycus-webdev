<?php
// FlyingPress

$config = array (
  'license_key' => '0e073039-e54e-4ea3-9d79-5e445b6f2988',
  'license_active' => true,
  'license_status' => 'active',
  'vitals' => true,
  'css_js_minify' => true,
  'css_rucss' => true,
  'css_rucss_include_selectors' => 
  array (
  ),
  'js_delay' => true,
  'js_delay_method' => 'defer',
  'js_delay_excludes' => 
  array (
  ),
  'js_delay_third_party' => false,
  'js_delay_third_party_excludes' => 
  array (
  ),
  'js_delay_selected' => false,
  'js_delay_selected_includes' => 
  array (
  ),
  'css_js_self_host_third_party' => true,
  'lazy_load' => true,
  'lazy_load_exclusions' => 
  array (
  ),
  'properly_size_images' => true,
  'youtube_placeholder' => true,
  'self_host_gravatars' => true,
  'image_compression_type' => 'lossy',
  'image_format' => 'webp',
  'image_auto_optimize_uploads' => true,
  'image_optimizer_excludes' => 
  array (
  ),
  'fonts_preload' => true,
  'fonts_optimize_google' => true,
  'fonts_display_swap' => true,
  'lazy_render' => true,
  'lazy_render_excludes' => 
  array (
  ),
  'cache_link_prefetch' => true,
  'cache_mobile' => true,
  'cache_logged_in' => true,
  'cache_refresh' => false,
  'cache_refresh_interval' => '2hours',
  'cache_bypass_urls' => 
  array (
  ),
  'cache_include_queries' => 
  array (
  ),
  'cache_bypass_cookies' => 
  array (
  ),
  'cdn' => false,
  'cdn_type' => 'custom',
  'cdn_url' => '',
  'cdn_file_types' => 'all',
  'flying_cdn_api_key' => '',
  'cf_api_key' => '',
  'cf_email' => '',
  'cf_zone_id' => '',
  'cf_page_caching' => false,
  'cf_cache_ruleset_id' => '',
  'cf_cache_rule_id' => '',
  'cf_cache_file_rule_id' => '',
  'cf_rewrite_ruleset_id' => '',
  'cf_rewrite_rule_id' => '',
  'cf_rules_version' => 0,
  'db_auto_clean' => true,
  'db_auto_clean_interval' => 'weekly',
  'db_post_revisions' => true,
  'db_post_auto_drafts' => true,
  'db_post_trashed' => true,
  'db_comments_spam' => true,
  'db_comments_trashed' => true,
  'db_transients_expired' => true,
  'db_optimize_tables' => true,
  'bloat_disable_block_css' => true,
  'bloat_disable_dashicons' => true,
  'bloat_disable_emojis' => true,
  'bloat_disable_jquery_migrate' => true,
  'bloat_disable_xml_rpc' => true,
  'bloat_disable_rss_feed' => true,
  'bloat_disable_oembeds' => true,
  'bloat_post_revisions_control' => false,
  'bloat_heartbeat_control' => false,
  'cache_ignore_queries' => 
  array (
    0 => 'adgroupid',
    1 => 'adid',
    2 => 'aff',
    3 => 'age-verified',
    4 => 'ao_noptimize',
    5 => 'campaignid',
    6 => 'cn-reloaded',
    7 => 'dm_i',
    8 => 'ef_id',
    9 => 'epik',
    10 => 'fb_action_ids',
    11 => 'fb_action_types',
    12 => 'fb_source',
    13 => 'fbclid',
    14 => 'gad_campaignid',
    15 => 'gad_source',
    16 => 'gbraid',
    17 => 'gclid',
    18 => 'gclsrc',
    19 => 'gdfms',
    20 => 'gdftrk',
    21 => 'gdffi',
    22 => '_ga',
    23 => '_gl',
    24 => 'kboard_id',
    25 => 'mkwid',
    26 => 'mc_cid',
    27 => 'mc_eid',
    28 => 'msclkid',
    29 => 'mtm_campaign',
    30 => 'mtm_cid',
    31 => 'mtm_content',
    32 => 'mtm_keyword',
    33 => 'mtm_medium',
    34 => 'mtm_source',
    35 => 'pcrid',
    36 => 'pk_campaign',
    37 => 'pk_cid',
    38 => 'pk_content',
    39 => 'pk_keyword',
    40 => 'pk_medium',
    41 => 'pk_source',
    42 => 'pp',
    43 => 'ref',
    44 => 'redirect_log_mongo_id',
    45 => 'redirect_mongo_id',
    46 => 'sb_referer_host',
    47 => 's_kwcid',
    48 => 'srsltid',
    49 => 'sscid',
    50 => 'trk_contact',
    51 => 'trk_msg',
    52 => 'trk_module',
    53 => 'trk_sid',
    54 => 'ttclid',
    55 => 'utm_campaign',
    56 => 'utm_content',
    57 => 'utm_expid',
    58 => 'utm_id',
    59 => 'utm_medium',
    60 => 'utm_source',
    61 => 'utm_term',
  ),
  'cache_include_cookies' => 
  array (
  ),
);

if (!headers_sent()) {
  // Set response cache headers
  header('x-flying-press-cache: MISS');
  header('x-flying-press-source: PHP');
}

// Skip WP CLI requests
if (defined('WP_CLI') && WP_CLI) {
  return false;
}

// Check if its preload request
if (isset($_SERVER['HTTP_X_FLYING_PRESS_PRELOAD'])) {
  unset($_COOKIE['wordpress_logged_in_1']);
  return false;
}

// Check if the request method is HEAD or GET
if (!isset($_SERVER['REQUEST_METHOD']) || !in_array($_SERVER['REQUEST_METHOD'], ['HEAD', 'GET'])) {
  return false;
}

// Check if current page has any cookies set that should not be cached
foreach ($config['cache_bypass_cookies'] as $cookie) {
  if (preg_grep("/$cookie/i", array_keys($_COOKIE))) {
    return false;
  }
}

// Default file name is "index.php"
$file_name = 'index';

// Check if the user is logged in
$is_user_logged_in = preg_grep('/^wordpress_logged_in_/i', array_keys($_COOKIE));
if ($is_user_logged_in && !$config['cache_logged_in']) {
  return false;
}

// Append "-logged-in" to the file name if the user is logged in
$file_name .= $is_user_logged_in ? '-logged-in' : '';

// Add user role to cache file name
$file_name .= isset($_COOKIE['fp_logged_in_roles']) ? '-' . $_COOKIE['fp_logged_in_roles'] : '';

// Include Cookies
$cookies_to_include = $config['cache_include_cookies'] ?? [];

// If any of the include cookies exist append it to the file name
foreach ($cookies_to_include as $cookie_name) {
  if (isset($_COOKIE[$cookie_name])) {
    $file_name .= '-' . $_COOKIE[$cookie_name];
  }
}

// Check if user agent is mobile and append "mobile" to the file name
$is_mobile =
  isset($_SERVER['HTTP_USER_AGENT']) &&
  preg_match(
    '/Mobile|Android|Silk\/|Kindle|BlackBerry|Opera (Mini|Mobi)/i',
    $_SERVER['HTTP_USER_AGENT']
  );
$file_name .= $config['cache_mobile'] && $is_mobile ? '-mobile' : '';

// Remove ignored query string parameters and generate hash of the remaining
$query_strings = array_diff_key($_GET, array_flip($config['cache_ignore_queries']));
$file_name .= !empty($query_strings) ? '-' . md5(serialize($query_strings)) : '';

// File paths for cache files
$host = $_SERVER['HTTP_HOST'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = strtolower(urldecode($path));
$cache_file_path = WP_CONTENT_DIR . "/cache/flying-press/$host/$path/$file_name.html.gz";

// Check if the gzipped cache file exists
if (!file_exists($cache_file_path)) {
  return false;
}

// Set the necessary headers
ini_set('zlib.output_compression', 0);
header('Content-Encoding: gzip');

// CDN cache headers
header("Cache-Tag: $host");
header('CDN-Cache-Control: max-age=2592000');
header('Cache-Control: no-cache, must-revalidate');

// Set cache HIT response header
header('x-flying-press-cache: HIT');

// Add Last modified response header
$cache_last_modified = filemtime($cache_file_path);
header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $cache_last_modified) . ' GMT');

// Get last modified since from request header
$http_modified_since = isset($_SERVER['HTTP_IF_MODIFIED_SINCE'])
  ? strtotime($_SERVER['HTTP_IF_MODIFIED_SINCE'])
  : 0;

// If file is not modified during this time, send 304
if ($http_modified_since >= $cache_last_modified) {
  header($_SERVER['SERVER_PROTOCOL'] . ' 304 Not Modified', true, 304);
  exit();
}

header('Content-Type: text/html; charset=UTF-8');

readfile($cache_file_path);
exit();
