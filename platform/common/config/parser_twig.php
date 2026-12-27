<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @author Ivan Tcholakov <ivantcholakov@gmail.com>, 2016-2020
 * @license The MIT License, http://opensource.org/licenses/MIT
 *
 * See http://twig.sensiolabs.org/doc/api.html
 */

// Twig's 'debug' option.
$config['debug'] = ENVIRONMENT !== 'production';

// Character set used by the Twig template engine.
// NULL means config_item('charset'), i.e. the character set of the site.
$config['charset'] = null;

// Caching: An absolute path where to store the compiled templates,
// or FALSE to disable caching.
// The constant TWIG_CACHE contains the usual path for Twig cache.
// An alternative example: $config['cache'] = ENVIRONMENT === 'production' ? TWIG_CACHE : FALSE;
$config['cache'] = FALSE;

// The default timezone to be used by Twig.
$config['timezone'] = date_default_timezone_get();

// Extending the Twig parser: Load CodeIgniter helpers
// that serve implemented for Twig functions and filters.
$config['helpers'] = [
    'asset',
    'date',
    'form',
    'gravatar',
    'inflector',
    'language_extra',
    'template',
    'text',
    'html',
    'url',
    'file',
    'countries',
];

// Extending the Twig parser: Choose Twig extensions to be loaded.
$config['extensions'] = [
    ['\Twig\Extension\StringLoaderExtension' => true],
    ['\Twig\Extra\String\StringExtension' => true],
];

// Extending the Twig parser: Extra-functions.
$config['functions'] = [
    // Static Class Methods and Properties
    ['call_static', ['Parser_Twig_Extension_Static', 'call_static']],
    ['get_static', ['Parser_Twig_Extension_Static', 'get_static']],
    // PHP
    ['mt_rand', 'mt_rand', ['is_safe' => ['html']]],
    ['rand', 'mt_rand', ['is_safe' => ['html']]],
    'file_exists',
    // CodeIgniter's Helpers
    ['is_https', 'is_https', ['is_safe' => ['html']]],
    ['is_php', 'is_php', ['is_safe' => ['html']]],
    // Session
    ['session', ['Parser_Twig_Extension_Session', 'session']],
    ['session_flash', ['Parser_Twig_Extension_Session', 'session_flash']],
    ['session_temp', ['Parser_Twig_Extension_Session', 'session_temp']],
    // Configuration, Settings
    ['config', ['Parser_Twig_Extension_Setting', 'config']],
    ['setting', ['Parser_Twig_Extension_Setting', 'setting']],
    // Platform Routines
    ['captcha', ['Parser_Twig_Extension_Platform', 'captcha']],
    ['current_user', ['Parser_Twig_Extension_Platform', 'current_user']],
    ['gravatar', 'gravatar', ['is_safe' => ['html']]],
    ['html_attr', 'html_attr', ['is_safe' => ['html']]],
    ['html_attr_*', ['Parser_Twig_Extension_Html', 'html_attr_functions'], ['is_safe' => ['html']]],
    ['registry', ['Parser_Twig_Extension_Platform', 'registry']],
    ['thumbnail', 'thumbnail', ['is_safe' => ['html']]],
    'url',
    'url_add_data_language',
    ['view', ['Parser_Twig_Extension_Platform', 'view'], ['is_safe' => ['html']]],
    ['file_type_icon_fa', 'file_type_icon_fa', ['is_safe' => ['html', 'html_attr', 'js']]],
    ['file_type_icon', 'file_type_icon', ['is_safe' => ['html', 'html_attr', 'js']]],
    'country_flag',
    // Web Assets
    ['css', ['Parser_Twig_Extension_Asset', 'css'], ['is_safe' => ['html']]],
    'css_path',
    'css_url',
    ['image', ['Parser_Twig_Extension_Asset', 'image'], ['is_safe' => ['html']]],
    'image_path',
    'image_url',
    ['js', ['Parser_Twig_Extension_Asset', 'js'], ['is_safe' => ['html']]],
    'js_path',
    'js_url',
    // Template
    ['body', ['Parser_Twig_Extension_Template', 'body'], ['is_safe' => ['html']]],
    ['file_partial', ['Parser_Twig_Extension_Template', 'file_partial'], ['is_safe' => ['html']]],
    ['partial', ['Parser_Twig_Extension_Template', 'partial'], ['is_safe' => ['html']]],
    ['has_partial', ['Parser_Twig_Extension_Template', 'has_partial'], ['is_safe' => ['html']]],
    ['html_title', ['Parser_Twig_Extension_Template', 'html_title'], ['is_safe' => ['html']]],
    ['metadata', ['Parser_Twig_Extension_Template', 'metadata'], ['is_safe' => ['html']]],
    ['html_begin', 'html_begin', ['is_safe' => ['html']]],
    ['html_end', 'html_end', ['is_safe' => ['html']]],
    ['head_begin', 'head_begin', ['is_safe' => ['html']]],
    ['head_end', 'head_end', ['is_safe' => ['html']]],
    ['body_begin', 'body_begin', ['is_safe' => ['html']]],
    ['body_end', 'body_end', ['is_safe' => ['html']]],
    ['meta_charset', 'meta_charset', ['is_safe' => ['html']]],
    ['base_href', 'base_href', ['is_safe' => ['html']]],
    ['ie_edge', 'ie_edge', ['is_safe' => ['html']]],
    ['viewport', 'viewport', ['is_safe' => ['html']]],
    ['favicon', 'favicon', ['is_safe' => ['html']]],
    ['apple_touch_icon', 'apple_touch_icon', ['is_safe' => ['html']]],
    ['apple_touch_icon_precomposed', 'apple_touch_icon_precomposed', ['is_safe' => ['html']]],
    ['css_normalize', 'css_normalize', ['is_safe' => ['html']]],
    ['js_platform', 'js_platform', ['is_safe' => ['html']]],
    ['js_modernizr', 'js_modernizr', ['is_safe' => ['html']]],
    ['js_jquery', 'js_jquery', ['is_safe' => ['html']]],
    ['noscript', 'noscript', ['is_safe' => ['html']]],
    ['unsupported_browser', 'unsupported_browser', ['is_safe' => ['html']]],
    ['js_bp_plugins', 'js_bp_plugins', ['is_safe' => ['html']]],
    ['js_mbp_helper', 'js_mbp_helper', ['is_safe' => ['html']]],
    ['js_scale_fix_ios', 'js_scale_fix_ios', ['is_safe' => ['html']]],
    ['enable_oldie', 'template_enable_oldie', ['is_safe' => ['html']]],
    // Visual Themes
    ['theme_name', ['Parser_Twig_Extension_Theme', 'theme_name']],
    ['theme_css', 'theme_css', ['is_safe' => ['html']]],
    'theme_css_path',
    'theme_css_url',
    ['theme_image', 'theme_image', ['is_safe' => ['html']]],
    'theme_image_path',
    'theme_image_url',
    ['theme_js', 'theme_js', ['is_safe' => ['html']]],
    'theme_js_path',
    'theme_js_url',
    // URL/URI Handling
    ['current_url', ['Parser_Twig_Extension_Url', 'current_url']],
    ['current_uri', ['Parser_Twig_Extension_Url', 'current_uri']],
    ['uri_string', ['Parser_Twig_Extension_Url', 'uri_string']],
    ['query_string', ['Parser_Twig_Extension_Url', 'query_string']],
    ['url_get', ['Parser_Twig_Extension_Url', 'url_get']],
    'site_url',
    'site_uri',
    'base_url',
    'base_uri',
    'default_base_url',
    ['segment', ['Parser_Twig_Extension_Url', 'segment']],
    ['segments', ['Parser_Twig_Extension_Url', 'segments']],
    ['total_segments', ['Parser_Twig_Extension_Url', 'total_segments']],
    ['rsegment', ['Parser_Twig_Extension_Url', 'rsegment']],
    ['rsegments', ['Parser_Twig_Extension_Url', 'rsegments']],
    ['total_rsegments', ['Parser_Twig_Extension_Url', 'total_rsegments']],
    ['anchor', 'anchor', ['is_safe' => ['html']]],
    'redirect',
    'http_build_url',
    'http_build_query',
    // Language
    ['lang', ['Parser_Twig_Extension_Language', 'lang']],
    ['lang_get', ['Parser_Twig_Extension_Language', 'lang_get']],
    ['lang_current', ['Parser_Twig_Extension_Language', 'lang_current']],
    ['lang_code', ['Parser_Twig_Extension_Language', 'lang_code']],
    ['lang_direction', ['Parser_Twig_Extension_Language', 'lang_direction']],
    ['lang_uri_segment', ['Parser_Twig_Extension_Language', 'lang_uri_segment']],
    ['lang_current_uri_segment', ['Parser_Twig_Extension_Language', 'lang_current_uri_segment']],
    ['lang_name', ['Parser_Twig_Extension_Language', 'lang_name']],
    ['lang_name_en', ['Parser_Twig_Extension_Language', 'lang_name_en']],
    ['lang_flag', ['Parser_Twig_Extension_Language', 'lang_flag']],
    ['lang_enabled', ['Parser_Twig_Extension_Language', 'lang_enabled']],
    ['is_multilingual', ['Parser_Twig_Extension_Language', 'is_multilingual']],
    ['language_*', ['Parser_Twig_Extension_Language', 'language_extra_helpers'], ['is_safe' => ['html']]],
    // Widgets
    ['widget', ['Parser_Twig_Extension_Widget', 'widget'], ['is_safe' => ['html']]],
    ['run', ['Parser_Twig_Extension_Widget', 'run'], ['is_safe' => ['html']]],
    // Forms
    ['form_*', ['Parser_Twig_Extension_Form', 'form_functions'], ['is_safe' => ['html']]],
    ['has_validation_error', 'has_validation_error', ['is_safe' => ['html']]],
    ['build_validation_message', 'build_validation_message', ['is_safe' => ['html']]],
    ['validation_errors', 'validation_errors', ['is_safe' => ['html']]],
    ['validation_errors_array', 'validation_errors_array', ['is_safe' => ['html']]],
    ['set_value', 'set_value', ['is_safe' => ['html']]],
    ['set_select', 'set_select', ['is_safe' => ['html']]],
    ['set_checkbox', 'set_checkbox', ['is_safe' => ['html']]],
    ['set_radio', 'set_radio', ['is_safe' => ['html']]],
];

// Extending the Twig parser: Extra-filters.
$config['filters'] = [
    // Type Casting
    ['boolean', ['Parser_Twig_Extension_TypeCasting', 'boolean'], ['is_safe' => ['html']]],
    ['bool', ['Parser_Twig_Extension_TypeCasting', 'boolean'], ['is_safe' => ['html']]],
    ['integer', ['Parser_Twig_Extension_TypeCasting', 'integer'], ['is_safe' => ['html']]],
    ['int', ['Parser_Twig_Extension_TypeCasting', 'integer'], ['is_safe' => ['html']]],
    ['float', ['Parser_Twig_Extension_TypeCasting', 'float'], ['is_safe' => ['html']]],
    ['double', ['Parser_Twig_Extension_TypeCasting', 'float'], ['is_safe' => ['html']]],
    ['real', ['Parser_Twig_Extension_TypeCasting', 'float'], ['is_safe' => ['html']]],
    ['string', ['Parser_Twig_Extension_TypeCasting', 'string']],
    ['array', ['Parser_Twig_Extension_TypeCasting', 'twig_array']],
    ['object', ['Parser_Twig_Extension_TypeCasting', 'object']],
    ['null', ['Parser_Twig_Extension_TypeCasting', 'null'], ['is_safe' => ['html']]],
    // PHP Functions
    'base64_decode',
    ['base64_encode', 'base64_encode', ['is_safe' => ['html', 'html_attr', 'js']]],
    ['count', 'count', ['is_safe' => ['html']]],
    ['gettype', 'gettype', ['is_safe' => ['html']]],
    ['ltrim', ['Parser_Twig_Extension_Php', 'ltrim']],
    ['rtrim', ['Parser_Twig_Extension_Php', 'rtrim']],
    'sprintf',
    'str_repeat',
    ['stripos', 'stripos', ['is_safe' => ['html']]],
    ['strpos', 'strpos', ['is_safe' => ['html']]],
    ['wordwrap', ['Parser_Twig_Extension_Php', 'wordwrap']],
    ['array_plus', ['Parser_Twig_Extension_Php', 'array_plus']],
    ['array_replace', ['Parser_Twig_Extension_Php', 'array_replace']],
    ['ord', 'ord', ['is_safe' => ['html', 'html_attr', 'js', 'css']]],
    'chr',
    // CodeIgniter's Helpers
    'character_limiter',
    'ellipsize',
    ['highlight_phrase', 'highlight_phrase', ['is_safe' => ['html']]],
    'humanize',
    ['mailto', 'mailto', ['is_safe' => ['html']]],
    ['safe_mailto', 'safe_mailto', ['is_safe' => ['html']]],
    ['auto_link', 'auto_link', ['is_safe' => ['html']]],
    ['timespan', ['Parser_Twig_Extension_DateTime', 'timespan']],
    'url_title',
    'word_limiter',
    'word_wrap',
    // Platform Routines
    'slugify',
    ['trim_html', 'trim_html', ['is_safe' => ['html']]],
    // HTML
    ['html_code', 'html_code', ['is_safe' => ['html']]],
    ['xss_clean', ['Parser_Twig_Extension_Html', 'xss_clean'], ['is_safe' => ['html']]],
    // Formatters, Parsers
    ['markdown', ['Parser_Twig_Extension_Format', 'markdown'], ['is_safe' => ['html']]],
    ['textile', ['Parser_Twig_Extension_Format', 'textile'], ['is_safe' => ['html']]],
    ['i18n', ['Parser_Twig_Extension_Format', 'i18n'], ['is_safe' => ['html']]],
];

// Extending the Twig parser: Extra-tests (is * operators).
$config['tests'] = [
    ['array', 'is_array'],
    ['bool', 'is_bool'],
    ['boolean', 'is_bool'],
    ['float', 'is_float'],
    ['int', 'is_int'],
    ['integer', 'is_integer'],
    ['numeric', 'is_numeric'],
    ['object', 'is_object'],
    ['scalar', 'is_scalar'],
    ['string', 'is_string'],
    ['zero', ['Parser_Twig_Extension_Php', 'php_empty']],
];

// Sandbox Whitelists
// See http://twig.sensiolabs.org/doc/api.html#sandbox-extension

$config['sandbox_tags'] = [];

$config['sandbox_filters'] = [];

$config['sandbox_methods'] = [];

$config['sandbox_properties'] = [];

$config['sandbox_functions'] = [];
