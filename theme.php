<?php
/** 自有信息页共用主题；参数只接受固定枚举，不把请求内容拼入脚本。 */
$npTheme = isset($_GET['theme']) && is_string($_GET['theme'])
    && in_array($_GET['theme'], array('dark', 'light'), true) ? $_GET['theme'] : null;
?>
<script>
(function () {
    var explicit = <?php echo json_encode($npTheme); ?>;
    var media = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
    function apply() {
        document.documentElement.setAttribute('data-np-theme', explicit || (media && media.matches ? 'dark' : 'light'));
    }
    apply();
    // 浏览器独立访问跟随系统；应用传入的手动选择优先。
    if (!explicit && media) {
        if (media.addEventListener) media.addEventListener('change', apply);
        else if (media.addListener) media.addListener(apply);
    }
})();
</script>
<style>
/* 不依赖 CSS 变量，兼容 Android 5 的旧版 WebView。 */
html { background: #fff; color: #222; color-scheme: light; }
html[data-np-theme="dark"] { background: #292a2e; color: #e5e5e7; color-scheme: dark; }
html[data-np-theme="dark"] body { background: #292a2e; color: #e5e5e7; }
html[data-np-theme="dark"] h1,
html[data-np-theme="dark"] h2,
html[data-np-theme="dark"] h3,
html[data-np-theme="dark"] .example-text { color: #e5e5e7; }
html[data-np-theme="dark"] p,
html[data-np-theme="dark"] li,
html[data-np-theme="dark"] .main .content,
html[data-np-theme="dark"] .my-ul,
html[data-np-theme="dark"] .tool-desc,
html[data-np-theme="dark"] .intro-lead { color: #c4c5cc; }
html[data-np-theme="dark"] a,
html[data-np-theme="dark"] .main-title,
html[data-np-theme="dark"] .tool-name { color: #b9b0ed; }
html[data-np-theme="dark"] .annotation-name { color: #ffac83; }
html[data-np-theme="dark"] hr { border-color: #51525b; }
html[data-np-theme="dark"] .contact-info,
html[data-np-theme="dark"] .header,
html[data-np-theme="dark"] .card { background: #303136; }
html[data-np-theme="dark"] .card h2,
html[data-np-theme="dark"] .tool-item { border-color: #51525b; }
html[data-np-theme="dark"] .group-nav { background: #303136; border-color: #51525b; }
html[data-np-theme="dark"] .group-nav a,
html[data-np-theme="dark"] .step-content .code { background: #3b3c44; color: #e5e5e7; }
html[data-np-theme="dark"] .group-nav a.active { background: #62599b; color: #fff; }
html[data-np-theme="dark"] .badge,
html[data-np-theme="dark"] .tool-group-title,
html[data-np-theme="dark"] .path,
html[data-np-theme="dark"] .example-label { background: #3c3656; color: #c8c0ff; }
html[data-np-theme="dark"] .example-box { background: #323342; border-color: #756cad; }
html[data-np-theme="dark"] .tool-tag { background: #243d30; color: #8fd7a6; }
html[data-np-theme="dark"] .tool-tag.destructive { background: #502e34; color: #ffadb4; }
html[data-np-theme="dark"] .step-content .highlight { background: #463c25; color: #f3d38c; }
html[data-np-theme="dark"] .footer,
html[data-np-theme="dark"] .tool-birth,
html[data-np-theme="dark"] .tool-group-title small,
html[data-np-theme="dark"] .tool-group-title .chev { color: #b4b5bf; }
/* 旧说明页与译文片段保留内联强调色的语义，仅提高夜间对比度。 */
html[data-np-theme="dark"] [style*="color:red"],
html[data-np-theme="dark"] [style*="color: red"] { color: #ffadb4 !important; }
html[data-np-theme="dark"] [style*="color:blue"],
html[data-np-theme="dark"] [style*="color: blue"] { color: #adbfff !important; }
html[data-np-theme="dark"] [style*="color:orangered"],
html[data-np-theme="dark"] [style*="color: orangered"] { color: #ffac83 !important; }
</style>
