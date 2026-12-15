<?php
/**
 * 页面多语言支持。
 * 客户端打开网页时携带 ?lang=xx（见 UrlHelper.getLangParam），
 * 这里把参数归一化为 zh/en/ru，并在 langs/{lang}/ 下加载对应内容片段。
 * 未提供翻译的语言（含 fa、ar、in 等）统一回退中文，保持原有页面行为。
 */

if (!function_exists('np_lang')) {
    /**
     * 归一化请求语言。
     */
    function np_lang()
    {
        static $lang = null;
        if ($lang !== null) {
            return $lang;
        }
        $supported = array('zh', 'en', 'ru');
        $raw = isset($_GET['lang']) && is_string($_GET['lang']) ? strtolower(trim($_GET['lang'])) : '';
        $raw = str_replace('_', '-', $raw);
        $parts = explode('-', $raw);
        $primary = $parts[0];
        if ($primary === '') {
            $primary = 'zh';
        }
        $lang = in_array($primary, $supported, true) ? $primary : 'zh';
        return $lang;
    }

    /**
     * 返回指定页面的翻译片段路径；没有对应译文时返回 null，页面使用内置中文内容。
     */
    function np_lang_content($page)
    {
        $lang = np_lang();
        if ($lang === 'zh') {
            return null;
        }
        $page = basename($page);
        $file = __DIR__ . '/langs/' . $lang . '/' . $page . '.php';
        return is_file($file) ? $file : null;
    }

    /**
     * 页面外壳文案翻译：默认中文，$ru 缺省时使用英文。
     */
    function np_t($zh, $en, $ru = null)
    {
        $lang = np_lang();
        if ($lang === 'en') {
            return $en;
        }
        if ($lang === 'ru') {
            return $ru === null ? $en : $ru;
        }
        return $zh;
    }

    /**
     * html 标签使用的语言代码。
     */
    function np_html_lang()
    {
        $lang = np_lang();
        return $lang === 'zh' ? 'zh-CN' : $lang;
    }
}
