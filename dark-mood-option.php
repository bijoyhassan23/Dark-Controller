<?php
/**
 * plugin name: Dark Mood Option
 * description: A simple plugin to add a dark mood option to your WordPress site.
 * version: 1.2.0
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
        add_action( 'admin_menu', [$this, 'add_admin_menu'] );
        add_action( 'admin_init', [$this, 'register_settings'] );
        add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), [$this, 'add_settings_link'] );
    }

    private function define_constants() {
        if( !defined( 'DARK_MOOD_OPTION_VERSION' ) ) {
            define( 'DARK_MOOD_OPTION_VERSION', '1.2.0' );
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
        
        // Get settings from WordPress options
        $settings = $this->get_settings();
        wp_localize_script( 'dark-mood-option-script', 'darkMoodSettings', $settings );
    }

    public function add_admin_menu() {
        add_options_page(
            'Dark Mood Settings',
            'Dark Mood',
            'manage_options',
            'dark-mood-settings',
            [$this, 'render_admin_page']
        );
    }

    public function register_settings() {
        register_setting( 'dark-mood-settings-group', 'dark_mood_toggle_class' );
        register_setting( 'dark-mood-settings-group', 'dark_mood_attribute' );
        register_setting( 'dark-mood-settings-group', 'dark_mood_storage_key' );
        register_setting( 'dark-mood-settings-group', 'dark_mood_default_mood' );
    }

    public function get_settings() {
        return [
            'toggleClass' => get_option( 'dark_mood_toggle_class', 'modeui-toggle' ),
            'darkMoodAttribute' => get_option( 'dark_mood_attribute', 'modeui-status' ),
            'storageKey' => get_option( 'dark_mood_storage_key', 'modeui-theme' ),
            'defaultMood' => get_option( 'dark_mood_default_mood', 'auto' ),
            'moodValues' => [
                'dark' => 'dark',
                'light' => 'light',
                'auto' => 'auto'
            ]
        ];
    }

    public function render_admin_page() {
        include DARK_MOOD_OPTION_PLUGIN_DIR . '/admin/settings-page.php';
    }

    public function add_settings_link( $links ) {
        $settings_url = admin_url( 'options-general.php?page=dark-mood-settings' );
        $settings_link = '<a href="' . esc_url( $settings_url ) . '">Settings</a>';
        array_unshift( $links, $settings_link );
        return $links;
    }
}

add_action( 'plugin_loaded', ['DarkMoodOption', 'get_instance'] );