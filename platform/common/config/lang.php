<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @author Ivan Tcholakov <ivantcholakov@gmail.com>, 2014-2016
 * @license The MIT License, http://opensource.org/licenses/MIT
 */

// Hides language segment for default language.
$config['hide_default_uri_segment'] = true;

// Declare the default language within config.php.
// It should be one of the enabled languages.

// A list of the enabled languages.
// Example: $config['enabled_languages'] = array('english', 'bulgarian');
// The default language is enabled by default.
$config['enabled_languages'] = [];

$config['languages'] = [

    'bulgarian' => [
        'code' => 'bg',             // CLDR language code.
        'direction' => 'ltr',       // This is the value by default, you may omit it.
        'uri_segment' => 'bg',      // If this value == value[code], you may omit it.
        'name' => 'Български',      // Native name.
        'name_en' => 'Bulgarian',   // Name in English.
        'flag' => 'BG',             // Flag (country code).
    ],

    'english' => [
        'code' => 'en',
        'direction' => 'ltr',
        'uri_segment' => 'en',
        'name' => 'English',
        'name_en' => 'English',
        'flag' => 'GB',
    ],

    'german' => [
        'code' => 'de',
        'direction' => 'ltr',
        'uri_segment' => 'de',
        'name' => 'Deutsch',
        'name_en' => 'German',
        'flag' => 'DE',
    ],

    'spanish' => [
        'code' => 'es',
        'direction' => 'ltr',
        'uri_segment' => 'es',
        'name' => 'Español',
        'name_en' => 'Spanish',
        'flag' => 'ES',
    ],

    'spanish-latin' => [
        'code' => 'es-419',
        'direction' => 'ltr',
        'uri_segment' => 'es-419',
        'name' => 'Español latinoamericano',
        'name_en' => 'Latin American Spanish',
        'flag' => 'MX',
        'phpmailer' => 'es',
    ],

    'french' => [
        'code' => 'fr',
        'direction' => 'ltr',
        'uri_segment' => 'fr',
        'name' => 'Français',
        'name_en' => 'French',
        'flag' => 'FR',
    ],

    'italian' => [
        'code' => 'it',
        'direction' => 'ltr',
        'uri_segment' => 'it',
        'name' => 'Italiano',
        'name_en' => 'Italian',
        'flag' => 'IT',
    ],

    'portuguese' => [
        'code' => 'pt',
        'direction' => 'ltr',
        'uri_segment' => 'pt',
        'name' => 'Português',
        'name_en' => 'Portuguese',
        'flag' => 'PT',
    ],

    'portuguese-brazilian' => [
        'code' => 'pt-BR',
        'direction' => 'ltr',
        'uri_segment' => 'pt-br',
        'name' => 'Português do Brasil',
        'name_en' => 'Brazilian Portuguese',
        'flag' => 'BR',
        'phpmailer' => 'pt_br',
    ],

    'russian' => [
        'code' => 'ru',
        'direction' => 'ltr',
        'uri_segment' => 'ru',
        'name' => 'Русский',
        'name_en' => 'Russian',
        'flag' => 'RU',
    ],

    'dutch' => [
        'code' => 'nl',
        'direction' => 'ltr',
        'uri_segment' => 'nl',
        'name' => 'Nederlands',
        'name_en' => 'Dutch',
        'flag' => 'NL',
    ],

    'turkish' => [
        'code' => 'tr',
        'direction' => 'ltr',
        'uri_segment' => 'tr',
        'name' => 'Türkçe',
        'name_en' => 'Turkish',
        'flag' => 'TR',
    ],

    'albanian' => [
        'code' => 'sq',
        'direction' => 'ltr',
        'uri_segment' => 'sq',
        'name' => 'Shqip',
        'name_en' => 'Albanian',
        'flag' => 'AL',
    ],

    'arabic' => [
        'code' => 'ar',
        'direction' => 'rtl',
        'uri_segment' => 'ar',
        'name' => 'العربية',
        'name_en' => 'Arabic',
        'flag' => 'EG',
    ],

    'bosnian' => [
        'code' => 'bs',
        'direction' => 'ltr',
        'uri_segment' => 'bs',
        'name' => 'Bosanski',
        'name_en' => 'Bosnian',
        'flag' => 'BA',
    ],

    'greek' => [
        'code' => 'el',
        'direction' => 'ltr',
        'uri_segment' => 'el',
        'name' => 'Ελληνικά',
        'name_en' => 'Greek',
        'flag' => 'GR',
    ],

    'danish' => [
        'code' => 'da',
        'direction' => 'ltr',
        'uri_segment' => 'da',
        'name' => 'Dansk',
        'name_en' => 'Danish',
        'flag' => 'DK',
    ],

    'estonian' => [
        'code' => 'et',
        'direction' => 'ltr',
        'uri_segment' => 'et',
        'name' => 'Eesti',
        'name_en' => 'Estonian',
        'flag' => 'EE',
    ],

    'irish' => [
        'code' => 'ga',
        'direction' => 'ltr',
        'uri_segment' => 'ga',
        'name' => 'Gaeilge',
        'name_en' => 'Irish',
        'flag' => 'IE',
    ],

    'icelandic' => [
        'code' => 'is',
        'direction' => 'ltr',
        'uri_segment' => 'is',
        'name' => 'Íslenska',
        'name_en' => 'Icelandic',
        'flag' => 'IS',
    ],

    'latvian' => [
        'code' => 'lv',
        'direction' => 'ltr',
        'uri_segment' => 'lv',
        'name' => 'Latviešu',
        'name_en' => 'Latvian',
        'flag' => 'LV',
    ],

    'lithuanian' => [
        'code' => 'lt',
        'direction' => 'ltr',
        'uri_segment' => 'lt',
        'name' => 'Lietuvių',
        'name_en' => 'Lithuanian',
        'flag' => 'LT',
    ],

    'macedonian' => [
        'code' => 'mk',
        'direction' => 'ltr',
        'uri_segment' => 'mk',
        'name' => 'Македонски',
        'name_en' => 'Macedonian',
        'flag' => 'MK',
    ],

    'norwegian' => [
        'code' => 'no',
        'direction' => 'ltr',
        'uri_segment' => 'no',
        'name' => 'Norsk',
        'name_en' => 'Norwegian',
        'flag' => 'NO',
        'phpmailer' => 'nb',
    ],

    'polish' => [
        'code' => 'pl',
        'direction' => 'ltr',
        'uri_segment' => 'pl',
        'name' => 'Polski',
        'name_en' => 'Polish',
        'flag' => 'PL',
    ],

    'romanian' => [
        'code' => 'ro',
        'direction' => 'ltr',
        'uri_segment' => 'ro',
        'name' => 'Română',
        'name_en' => 'Romanian',
        'flag' => 'RO',
    ],

    'slovak' => [
        'code' => 'sk',
        'direction' => 'ltr',
        'uri_segment' => 'sk',
        'name' => 'Română',
        'name_en' => 'Slovak',
        'flag' => 'SK',
    ],

    'slovenian' => [
        'code' => 'sl',
        'direction' => 'ltr',
        'uri_segment' => 'sl',
        'name' => 'Slovenščina',
        'name_en' => 'Slovenian',
        'flag' => 'SI',
    ],

    'serbian' => [
        'code' => 'sr',
        'direction' => 'ltr',
        'uri_segment' => 'sr',
        'name' => 'Српски',
        'name_en' => 'Serbian',
        'flag' => 'RS',
    ],

    'ukrainian' => [
        'code' => 'uk',
        'direction' => 'ltr',
        'uri_segment' => 'uk',
        'name' => 'Українська',
        'name_en' => 'Ukrainian',
        'flag' => 'UA',
    ],

    'hungarian' => [
        'code' => 'hu',
        'direction' => 'ltr',
        'uri_segment' => 'hu',
        'name' => 'Magyar',
        'name_en' => 'Hungarian',
        'flag' => 'HU',
    ],

    'finnish' => [
        'code' => 'fi',
        'direction' => 'ltr',
        'uri_segment' => 'fi',
        'name' => 'Suomi',
        'name_en' => 'Finnish',
        'flag' => 'FI',
    ],

    'croatian' => [
        'code' => 'hr',
        'direction' => 'ltr',
        'uri_segment' => 'hr',
        'name' => 'Hrvatski',
        'name_en' => 'Croatian',
        'flag' => 'HR',
    ],

    'czech' => [
        'code' => 'cs',
        'direction' => 'ltr',
        'uri_segment' => 'cs',
        'name' => 'Čeština',
        'name_en' => 'Czech',
        'flag' => 'CZ',
    ],

    'swedish' => [
        'code' => 'sv',
        'direction' => 'ltr',
        'uri_segment' => 'sv',
        'name' => 'Svenska',
        'name_en' => 'Swedish',
        'flag' => 'SE',
    ],

    'indonesian' => [
        'code' => 'id',
        'direction' => 'ltr',
        'uri_segment' => 'id',
        'name' => 'Bahasa Indonesia',
        'name_en' => 'Indonesian',
        'flag' => 'ID',
    ],

    'japanese' => [
        'code' => 'ja',
        'direction' => 'ltr',
        'uri_segment' => 'ja',
        'name' => '日本語',
        'name_en' => 'Japanese',
        'flag' => 'JP',
    ],

    'korean' => [
        'code' => 'ko',
        'direction' => 'ltr',
        'uri_segment' => 'ko',
        'name' => '한국어',
        'name_en' => 'Korean',
        'flag' => 'KR',
    ],

    'persian' => [
        'code' => 'fa',
        'direction' => 'rtl',
        'uri_segment' => 'fa',
        'name' => 'فارسی',
        'name_en' => 'Persian',
        'flag' => 'IR',
    ],

    'simplified-chinese' => [
        'code' => 'zh-Hans',
        'direction' => 'ltr',
        'uri_segment' => 'zh-cn',
        'name' => '简体中文',
        'name_en' => 'Simplified Chinese',
        'flag' => 'CN',
        'phpmailer' => 'zh_cn',
    ],

    'thai' => [
        'code' => 'th',
        'direction' => 'ltr',
        'uri_segment' => 'th',
        'name' => 'ไทย',
        'name_en' => 'Thai',
        'flag' => 'TH',
    ],

    'traditional-chinese' => [
        'code' => 'zh-Hant',
        'direction' => 'ltr',
        'uri_segment' => 'zh-tw',
        'name' => '繁體中文',
        'name_en' => 'Traditional Chinese',
        'flag' => 'TW',
        'phpmailer' => 'zh',
    ],

    'catalan' => [
        'code' => 'ca',
        'direction' => 'ltr',
        'uri_segment' => 'ca',
        'name' => 'Català',
        'name_en' => 'Catalan',
        'flag' => 'ES',
    ],

    'filipino' => [
        'code' => 'fil',
        'direction' => 'ltr',
        'uri_segment' => 'fil',
        'name' => 'Filipino',
        'name_en' => 'Filipino',
        'flag' => 'PH',
    ],

    'gujarati' => [
        'code' => 'gu',
        'direction' => 'ltr',
        'uri_segment' => 'gu',
        'name' => 'ગુજરાતી',
        'name_en' => 'Gujarati',
        'flag' => 'IN',
    ],

    'khmer' => [
        'code' => 'km',
        'direction' => 'ltr',
        'uri_segment' => 'km',
        'name' => 'ខ្មែរ',
        'name_en' => 'Khmer',
        'flag' => 'KH',
    ],

    'tamil' => [
        'code' => 'ta',
        'direction' => 'ltr',
        'uri_segment' => 'ta',
        'name' => 'தமிழ்',
        'name_en' => 'Tamil',
        'flag' => 'LK',
    ],

    'urdu' => [
        'code' => 'ur',
        'direction' => 'rtl',
        'uri_segment' => 'ur',
        'name' => 'اردو',
        'name_en' => 'Urdu',
        'flag' => 'PK',
    ],

    'hindi' => [
        'code' => 'hi',
        'direction' => 'ltr',
        'uri_segment' => 'hi',
        'name' => 'हिंदी',
        'name_en' => 'Hindi',
        'flag' => 'IN',
    ],

    'azerbaijani' => [
        'code' => 'az',
        'direction' => 'ltr',
        'uri_segment' => 'az',
        'name' => 'Azərbaycan',
        'name_en' => 'Azerbaijani',
        'flag' => 'AZ',
    ],

];
