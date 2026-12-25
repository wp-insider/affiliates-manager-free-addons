<?php
/**
 * Plugin Name: Affiliates Manager Google reCAPTCHA Integration
 * Plugin URI: https://wpaffiliatemanager.com/affiliates-manager-google-recaptcha-integration/
 * Description: This Addon allows you to add Google reCAPTCHA to your affiliate registration form
 * Version: 1.0.8
 * Author: wp.insider, affmngr
 * Author URI: https://wpaffiliatemanager.com
 * Requires at least: 3.0
 */

if (!defined('ABSPATH')){
    exit;
}

if (!class_exists('AFFMGR_GOOGLE_RECAPTCHA_ADDON')) {

    class AFFMGR_GOOGLE_RECAPTCHA_ADDON {

        var $version = '1.0.8';
        var $db_version = '1.0';
        var $plugin_url;
        var $plugin_path;

        function __construct() {
            $this->define_constants();
            $this->includes();
            $this->loader_operations();
            //Handle any db install and upgrade task
            add_action('init', array($this, 'plugin_init'), 0);
            add_action('admin_notices', array($this, 'admin_notice'));
            add_action('wpam_after_main_admin_menu', array($this, 'google_recaptcha_do_admin_menu'));
            if(empty(wpam_recaptcha_error())){
                add_filter('wpam_before_registration_submit_button', array($this, 'add_google_recaptcha_code'));
                add_filter('wpam_validate_registration_form_submission', array($this, 'validate_google_recaptcha_code'), 10, 2);
            }
        }

        function define_constants() {
            define('AFFMGR_GOOGLE_RECAPTCHA_ADDON_VERSION', $this->version);
            define('AFFMGR_GOOGLE_RECAPTCHA_ADDON_URL', $this->plugin_url());
            define('AFFMGR_GOOGLE_RECAPTCHA_ADDON_PATH', $this->plugin_path());
        }

        function includes() {
            include_once('affmgr-recaptcha-settings.php');
        }

        function loader_operations() {
            //add_action('plugins_loaded', array(&$this, 'plugins_loaded_handler')); //plugins loaded hook		
        }

        function plugin_init() {//Gets run with WP Init is fired
        }
        
        function admin_notice(){
            $recaptcha_error = wpam_recaptcha_error();
            if(!empty($recaptcha_error)){
                echo $recaptcha_error;
            }
        }        

        function google_recaptcha_do_admin_menu($menu_parent_slug) {
            add_submenu_page($menu_parent_slug, __("Google reCAPTCHA", 'wpam'), __("Google reCAPTCHA", 'wpam'), 'manage_options', 'wpam-google-recaptcha', 'wpam_google_recaptcha_admin_interface');
        }

        function plugin_url() {
            if ($this->plugin_url)
                return $this->plugin_url;
            return $this->plugin_url = plugins_url(basename(plugin_dir_path(__FILE__)), basename(__FILE__));
        }

        function plugin_path() {
            if ($this->plugin_path)
                return $this->plugin_path;
            return $this->plugin_path = untrailingslashit(plugin_dir_path(__FILE__));
        }
        
        function add_google_recaptcha_code($output){
            require_once('lib/autoload.php');
            $siteKey = get_option('wpam_google_recaptcha_site_key');
            //$output = recaptcha_get_html($publickey);
            $output .= '<script src="https://www.google.com/recaptcha/api.js" async defer></script>';
            $output .= '<div class="wpam_g_captcha">';
            $output .= '<div class="g-recaptcha" data-sitekey="'.esc_attr($siteKey).'"></div>';
            $output .= '</div>';
            return $output;
        }
        
        function validate_google_recaptcha_code($output, $request){
            if(!empty($output)){
                return $output; //Another validation already failed.
            }
            // Was there a reCAPTCHA response?
            if(!isset($request["g-recaptcha-response"]) || empty($request["g-recaptcha-response"])) {
                return __('Please complete the reCAPTCHA verification.', 'affiliates-manager');
            }
            require_once('lib/autoload.php');
            $secret = get_option('wpam_google_recaptcha_secret_key');
            //Use the WordPress HTTP API so verification works when allow_url_fopen is disabled.
            $recaptcha = new \ReCaptcha\ReCaptcha($secret, new \ReCaptcha\RequestMethod\WPHttpPost());
            $remote_ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : null;
            $resp = $recaptcha->verify($request['g-recaptcha-response'], $remote_ip);
            if ($resp->isSuccess()) {  //valid reCAPTCHA response
                return '';
            }
            $error_codes = $resp->getErrorCodes();
            if (in_array(\ReCaptcha\ReCaptcha::E_CONNECTION_FAILED, $error_codes)) {
                return __('The reCAPTCHA could not be verified because the server could not reach Google. Please try again later or contact the site administrator.', 'affiliates-manager');
            }
            return __('The reCAPTCHA verification failed. Please try again.', 'affiliates-manager');
        }

    }

    //End of plugin class
}//End of class not exists check

function wpam_recaptcha_error(){
    $recaptcha_error = '';
    if(version_compare(PHP_VERSION, '5.3.2', '<')) {
        $recaptcha_error .= '<div class="error">Warning! PHP version of your server is too old. You need to upgrade PHP version to PHP 5.3.2+ to be able to use Google reCAPTCHA.</div>';
    }
    $siteKey = get_option('wpam_google_recaptcha_site_key');
    if(!isset($siteKey) || empty($siteKey)){
        $recaptcha_error .= '<div class="error">You need to configure your Google reCAPTCHA site key in the settings</div>';
    }
    $secretKey = get_option('wpam_google_recaptcha_secret_key');
    if(!isset($secretKey) || empty($secretKey)){
        $recaptcha_error .= '<div class="error">You need to configure your Google reCAPTCHA secret key in the settings</div>';
    }
    return $recaptcha_error;
}

$GLOBALS['AFFMGR_GOOGLE_RECAPTCHA_ADDON'] = new AFFMGR_GOOGLE_RECAPTCHA_ADDON();
