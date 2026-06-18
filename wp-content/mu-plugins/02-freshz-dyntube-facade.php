<?php
// freshz DynTube facade - animated brand poster; video crossfades in on click.
if (!defined('ABSPATH')) exit;
add_action('template_redirect', function () {
    if (is_admin() || is_feed() || is_embed()) return;
    ob_start(function ($html) {
        if (!$html || stripos($html, 'data-dyntube-key') === false) return $html;
        $n = 0;
        $html = preg_replace_callback(
            '#<div\b[^>]*\bdata-dyntube-key=(["\'])([^"\']+)\1[^>]*>\s*</div>#i',
            function ($m) use (&$n) {
                $n++; $key = htmlspecialchars($m[2], ENT_QUOTES);
                return '<div class="fz-vf" data-key="'.$key.'" role="button" tabindex="0" aria-label="Play video">'
                     . '<span class="fz-vf-play"><svg viewBox="0 0 24 24"><path d="M7 5v14l12-7z"></path></svg></span></div>';
            }, $html);
        if (!$n) return $html;
        // SCRIPT-BOUNDED strip: only the dyntube script itself, never crossing </script>.
        $html = preg_replace('#<script\b[^>]*>(?:(?!</script>)[\s\S])*?(?:embed\.dyntube\.com|dyntube\.js)(?:(?!</script>)[\s\S])*?</script>#i', '', $html);
        $html = preg_replace('#<script\b[^>]*\bsrc=["\'][^"\']*dyntube[^"\']*["\'][^>]*>\s*</script>#i', '', $html);
        $css = '<style id="fz-vf-css">'
          . '.fz-vf{position:relative;width:100%;aspect-ratio:16/9;border-radius:14px;overflow:hidden;cursor:pointer;background:linear-gradient(120deg,#011f5b,#0036b0,#0a7be0,#34cdde,#0036b0);background-size:300% 300%;animation:fzflow 10s ease infinite}'
          . '.fz-vf::after{content:"";position:absolute;inset:0;background:radial-gradient(circle at 65% 35%,rgba(52,205,222,.25),transparent 60%);transition:opacity .6s ease}'
          . '.fz-vf-play{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:78px;height:78px;border-radius:50%;background:rgba(255,255,255,.96);display:flex;align-items:center;justify-content:center;z-index:2;box-shadow:0 10px 30px rgba(0,0,0,.35);animation:fzpulse 2.4s ease-in-out infinite;transition:opacity .45s ease,transform .2s ease}'
          . '.fz-vf-play::before{content:"";position:absolute;inset:-6px;border-radius:50%;border:2px solid rgba(255,255,255,.55);animation:fzring 2.4s ease-out infinite}'
          . '.fz-vf-play svg{width:32px;height:32px;margin-left:5px;fill:#012a6b}'
          . '.fz-vf:hover .fz-vf-play{transform:translate(-50%,-50%) scale(1.12);background:#fff}'
          . '.fz-vf.fz-loading .fz-vf-play::before{border-color:rgba(1,42,107,.25);border-top-color:#012a6b;animation:fzspin .8s linear infinite}'
          . '.fz-vf iframe{position:absolute;inset:0;width:100%;height:100%;border:0;z-index:3;opacity:0;transition:opacity .6s ease}'
          . '.fz-vf.fz-played iframe{opacity:1}'
          . '.fz-vf.fz-played .fz-vf-play,.fz-vf.fz-played::after{opacity:0}'
          . '@keyframes fzflow{0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}'
          . '@keyframes fzpulse{0%,100%{transform:translate(-50%,-50%) scale(1)}50%{transform:translate(-50%,-50%) scale(1.06)}}'
          . '@keyframes fzring{0%{transform:scale(.85);opacity:.7}100%{transform:scale(1.7);opacity:0}}'
          . '@keyframes fzspin{to{transform:translate(-50%,-50%) rotate(360deg)}}'
          . '@media(prefers-reduced-motion:reduce){.fz-vf,.fz-vf-play,.fz-vf-play::before{animation:none}.fz-vf iframe{transition:none}}'
          . '</style>';
        $js = '<script id="fz-vf-js">(function(){function L(f){if(f.dataset.loaded)return;f.dataset.loaded="1";f.classList.add("fz-loading");'
          . 'var i=document.createElement("iframe");i.src="https://videos.dyntube.com/iframe/"+f.getAttribute("data-key")+"?autoplay=true";'
          . 'i.allow="autoplay;fullscreen;encrypted-media;picture-in-picture";i.allowFullscreen=true;'
          . 'function reveal(){f.classList.remove("fz-loading");f.classList.add("fz-played");}'
          . 'i.addEventListener("load",function(){requestAnimationFrame(reveal);});setTimeout(reveal,1100);'
          . 'f.appendChild(i);}'
          . 'document.addEventListener("click",function(e){var f=e.target.closest(".fz-vf");if(f)L(f);},{passive:true});})();</script>';
        return preg_replace('#</body>#i', $css.$js.'</body>', $html, 1);
    });
}, 1);
