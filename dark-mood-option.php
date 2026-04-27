<?php
/**
 * plugin name: Dark Mood Option
 * description: A simple plugin to add a dark mood option to your WordPress site.
 * version: 1.0
 */

defined( 'ABSPATH' ) or die( 'Direct access not allowed' );

class DarkMoodOption {
    private static $instance = null;
    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct() {
        $this->init(  );
    }

    public function init() {
        $this->define_constants();
        add_action( 'wp_enqueue_scripts', [$this, 'enqueue_scripts'] );
    }

    private function define_constants() {
        if( !defined( 'DARK_MOOD_OPTION_VERSION' ) ) { 
            define( 'DARK_MOOD_OPTION_VERSION', time() );
        }
        if( !defined( 'DARK_MOOD_OPTION_PLUGIN_DIR' ) ) {
            define( 'DARK_MOOD_OPTION_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
        }
        if( !defined( 'DARK_MOOD_OPTION_PLUGIN_URL' ) ) {
            define( 'DARK_MOOD_OPTION_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
        }
    }

    public function enqueue_scripts() {
        wp_enqueue_script( 'dark-mood-option-script', DARK_MOOD_OPTION_PLUGIN_URL . '/assets/js/main.js', [], DARK_MOOD_OPTION_VERSION, true );
    }
}

add_action( 'plugin_loaded', ['DarkMoodOption', 'get_instance'] );