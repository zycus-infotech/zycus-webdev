<?php
# freshz: prefix root-relative internal links/srcs with /freshz (subdirectory install).
# Bounded per-attribute replace at output. Reversible: delete at production cutover.
if (!defined('ABSPATH')) exit;
add_action('template_redirect', function () {
    if (is_admin() || is_feed() || is_embed()) return;
    ob_start(function ($html) {
        if (!$html) return $html;
        return preg_replace('#(href|src)=(["\x27])/(?![/]|freshz)#i', '$1=$2/freshz/', $html);
    });
}, 2);
