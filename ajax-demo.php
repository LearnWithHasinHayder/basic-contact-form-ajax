<?php
/**
 * Plugin Name: Ajax Demo
 * Description: A simple plugin to demonstrate Ajax in WordPress with shortcode and dashboard widget.
 * Version: 1.0
 * Author: Your Name
 */

// Prevent direct access
defined('ABSPATH') or exit();
define('AJDM_PLUGIN_URL', plugin_dir_url(__FILE__));
define('AJDM_PLUGIN_PATH', plugin_dir_path(__FILE__));

class Ajax_Demo {
    function __construct() {
        $this->include_resources();
        $this->init();
        add_action('wp_enqueue_scripts', [$this, 'load_assets']);
        add_action('admin_enqueue_scripts', [$this, 'load_assets']);
    }

    function include_resources() {
        require_once(AJDM_PLUGIN_PATH . "includes/class-shortcode-button.php");
        require_once(AJDM_PLUGIN_PATH . "includes/class-currency-widget.php");
        require_once(AJDM_PLUGIN_PATH . "includes/class-contact-form.php");
        require_once(AJDM_PLUGIN_PATH . "includes/class-cpt.php");
    }

    function init() {
        new Ajax_Demo_Shortcode_Button();
        new Currency_Widget();
        new AJDM_Contact_Form();
        // new AJDM_Custom_Post_Types();
    }

    function load_assets() {
        wp_enqueue_script('ajdm-main', AJDM_PLUGIN_URL . "assets/js/ajax-demo.js", [], time(), true);
        $admin_ajax_url = admin_url('admin-ajax.php');
        $demoNonce = wp_create_nonce('demo');
        $currencyNonce = wp_create_nonce('currency');
        $contactNonce = wp_create_nonce('contact');
        wp_localize_script('ajdm-main', 'ajdm', [
            'ajax_url' => $admin_ajax_url,
            'demoNonce'=>$demoNonce,
            'currencyNonce'=>$currencyNonce,
            'contactNonce'=>$contactNonce
        ]);
    }
}

new Ajax_Demo();