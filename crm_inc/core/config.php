<?php

session_start();

// define('ENV_DEV', strpos($_SERVER['HTTP_HOST'], 'test') > -1 ? TRUE : FALSE);


if (ENV_DEV) {
    $PATH_BASE = $_SERVER['DOCUMENT_ROOT'] . '/../';
    $PATH_ENGINE = $PATH_BASE . "ledgecrmengine";
} else {
    $PATH_ENGINE = '/var/www/vhost/ledgecrmengine';
}

require_once $PATH_ENGINE . '/main.config.php';
require_once __DIR__ . '/functions.php';

/* * website api config* */
define("CRM_API_TOKEN", "rMVZBvPm9TkigRynyBfsc5jGtC6TXfubkIOKAhUyuKu0aAC1ao5obKKL6aYs");
define("CRM_CAMPAIGN_ID", 2);
define("WEBSITE_ID", 390);

$webData = getWebsiteMeta();


define("CRM_CURRENCY", $webData['website_currency']);
define('COUNTIRES', $webData['countries']);
define("CRM_MERCHANT_ID", $webData['merchantId']);

//  page catagory for pages
define("SEO_CATEGORY", 755);
define("ANIMATION_CATEGORY", 756);
define("LOGO_CATEGORY", 754);
define("PRINT_CATEGORY", 757);
define("INFORMATIVEWEBSITESTAB_CATEGORY", 758);
define("BRANDINGTAB_CATEGORY", 759);
define("WEBPORTALTAB_CATEGORY", 760);
define("SMM_CATEGORY", 762);


/**page promotion id**/
define("WEBSITE_LP_PROMOTION_ID", 440);
define("CUSTOM_WEB_OFFER_PROMOTION_ID", 442);
define("LIMMITED_OFFER_PROMOTION_ID", 447);   // this will copy
define("LIMMITED_OFFER_2_PROMOTION_ID", 444);
define("LOGO_OFFER_PROMOTION_ID", 446);
define("CUSTOM_LOGO_PROMOTION_ID", 443);
define("LOGO_OFFER_2_PROMOTION_ID", 445);
define("LOGO_PROMO_PROMOTION_ID", 441);
define("WEBSITE_DESIGN_PROMOTION_ID", 439);
define("LOGO_LP_PROMOTION_ID", 438);
define("WEB_OFFER_3_PROMOTION_ID", 437);
define("PROMOTION_ID_WEBSITE_DESIGN", 434);
define("CUSTOME_LOGODESIGN_PROMOTION_ID", 436);
define("CUSTOM_WEB_DESIGN_OFFER_PROMOTION_ID", 435);
define("PROMOTION_ID_LOGO_PROMOTION", 448);
define("DESIGN_PRO_PROMOTION_ID", 483);
define("WEB_DESIGN_PRO_PROMOTION_ID", 492);
define("CUSTOM_LOGO_LP_PROMOTION_ID",560);
define("LOGO_LP2_ID",576);
define("CUSTOM_LOGO_PROMO_5_PROMOTION_ID",718);
define("LOGO_LP_3_PROMOTION_ID",720);
define("CUSTOME_LOGOOFFER_PROMOTION_ID",776);
define("NEW_LP_PROMOTION_ID",797);
define("NEW_LOGO_OFFER_PROMOTION_ID",804);
define("CUSTOM_LOGO_35_PROMOTION_ID",805);
define("LOGO_LP2_PROMOTION_ID",809);
define("DISCOUNTED_PRICING_PROMOTION_ID",811);
define("LOGO_OFFER2_PROMOTION_ID",833);
define("WEB_LP_PROMOTION_ID",905);
define("LP_LOGO_PROMOTION_ID",906);

/* * website content vars i.e: Phone, email etc * */
if (ENV_DEV) {
    define('SITE_URL', 'http://webneons.test');
    define('CRM_URL', 'https://ledgecrm.com');
} else {
    define('SITE_URL', $webData['website_url']);
    define('CRM_URL', 'https://ledgecrm.com');
}
define('SITE_NAME', $webData['website_name']);
define('SITE_NAME_TEXT', 'Web Neons');
define('SITE_NAME_TEXT_1', 'Web Neons');
define('SITE_PHONE_NUMBER_TEXT', $webData['number']);
define('SITE_PHONE_NUMBER', $webData['number']);
define('SITE_INFO_EMAIL', $webData['email']);
define('SITE_NO_REPLY_EMAIL', $webData['email']);
define('SITE_DISCUSS_EMAIL', $webData['email']);
define('SITE_CONTACT_EMAIL', $webData['email']);
define('SITE_CUSTOMER_SERVICE_EMAIL', $webData['email']);
define('SITE_SOLUTIONS_EMAIL', $webData['email']);
define('SITE_SUPPORT_EMAIL', $webData['email']);
define('SITE_ADDRESS', $webData['address']);
define('SITE_IS_ACTIVE', $webData['is_active']);
define('CAPTCHA_KEY', $webData['captcha_key']);
define('SITE_CURRENCY_SYMBOLS', '$');
define('SITE_NAME_COUNTRY', 'USA');

?>
