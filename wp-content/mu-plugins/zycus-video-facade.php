<?php
/**
 * Zycus Video Facade - lightweight click-to-play for dyntube videos (replaces EmbedPress).
 * Usage:  [zycus_video key="VIDEOKEY" poster="https://.../thumb.webp" title="..."]
 * Loads ZERO video JS until the user clicks play. CSS/JS printed once per page, only when used.
 * Revert: delete this file.
 */
if (!defined('ABSPATH')) exit;

add_shortcode('zycus_video', function ($atts) {
    $a = shortcode_atts(['key' => '', 'poster' => '', 'title' => ''], $atts, 'zycus_video');
    if (empty($a['key'])) return '';

    static $printed = false;
    $assets = '';
    if (!$printed) {
        $printed = true;
        $assets = '<style id="zy-vf-css">'
          . '.zy-vfacade{position:relative;width:100%;aspect-ratio:16/9;border-radius:14px;overflow:hidden;cursor:pointer;'
          . 'background:linear-gradient(135deg,#012065,#0036B0);box-shadow:0 10px 30px rgba(2,12,45,.16);display:flex;align-items:flex-end}'
          . '.zy-vfacade::after{content:"";position:absolute;inset:0;background:radial-gradient(circle at 60% 40%,rgba(52,205,222,.18),transparent 60%)}'
          . '.zy-vplay{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:70px;height:70px;border-radius:50%;'
          . 'background:rgba(255,255,255,.95);border:0;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.2s;z-index:2;box-shadow:0 6px 20px rgba(0,0,0,.25)}'
          . '.zy-vfacade:hover .zy-vplay{transform:translate(-50%,-50%) scale(1.1);background:#fff}'
          . '.zy-vplay svg{width:28px;height:28px;margin-left:4px;fill:#012a6b}'
          . '.zy-vtitle{position:relative;z-index:2;color:#fff;font-weight:600;font-size:16px;padding:16px 18px;line-height:1.35;text-shadow:0 1px 6px rgba(0,0,0,.4)}'
          . '.zy-vfacade iframe{position:absolute;inset:0;width:100%;height:100%;border:0;z-index:3}</style>'
          . '<script id="zy-vf-js">document.addEventListener("click",function(e){var f=e.target.closest(".zy-vfacade");'
          . 'if(!f||f.dataset.loaded)return;f.dataset.loaded="1";var i=document.createElement("iframe");'
          . 'i.src="https://videos.dyntube.com/iframe/"+f.getAttribute("data-key")+"?autoplay=true";'
          . 'i.allow="autoplay; fullscreen; encrypted-media; picture-in-picture";i.allowFullscreen=true;'
          . 'f.innerHTML="";f.appendChild(i);});</script>';
    }
    $key = esc_attr($a['key']);
    $poster = $a['poster'] ? ' style="background-image:url(\'' . esc_url($a['poster']) . '\');background-size:cover;background-position:center"' : '';
    $title = $a['title'] ? '<span class="zy-vtitle">' . esc_html($a['title']) . '</span>' : '';
    return $assets . '<div class="zy-vfacade" data-key="' . $key . '"' . $poster . '>'
        . '<button class="zy-vplay" aria-label="Play video"><svg viewBox="0 0 24 24"><path d="M7 5v14l12-7z"/></svg></button>'
        . $title . '</div>';
});