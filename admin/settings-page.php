<?php
/**
 * Dark Mood Settings Admin Page
 */

defined( 'ABSPATH' ) or die( 'Direct access not allowed' );

// Check user capabilities
if ( ! current_user_can( 'manage_options' ) ) {
    return;
}

// Get current settings
$toggle_class = get_option( 'dark_mood_toggle_class', 'modeui-toggle' );
$attribute = get_option( 'dark_mood_attribute', 'modeui-status' );
$storage_key = get_option( 'dark_mood_storage_key', 'modeui-theme' );
$default_mood = get_option( 'dark_mood_default_mood', 'auto' );

// Check if form is submitted
if ( isset( $_POST['dark_mood_submit'] ) && wp_verify_nonce( $_POST['dark_mood_nonce'], 'dark_mood_nonce' ) ) {
    update_option( 'dark_mood_toggle_class', sanitize_text_field( $_POST['dark_mood_toggle_class'] ) );
    update_option( 'dark_mood_attribute', sanitize_text_field( $_POST['dark_mood_attribute'] ) );
    update_option( 'dark_mood_storage_key', sanitize_text_field( $_POST['dark_mood_storage_key'] ) );
    update_option( 'dark_mood_default_mood', sanitize_text_field( $_POST['dark_mood_default_mood'] ) );
    
    // Refresh the values
    $toggle_class = get_option( 'dark_mood_toggle_class', 'modeui-toggle' );
    $attribute = get_option( 'dark_mood_attribute', 'modeui-status' );
    $storage_key = get_option( 'dark_mood_storage_key', 'modeui-theme' );
    $default_mood = get_option( 'dark_mood_default_mood', 'auto' );
    
    echo '<div class="notice notice-success is-dismissible"><p>Settings updated successfully!</p></div>';
}
?>

<div class="wrap">
    <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
    
    <!-- Instructions Section -->
    <details style="background: #f0f4f8; border-left: 4px solid #0073aa; padding: 15px; margin-bottom: 25px; border-radius: 4px;">
        <summary style="cursor: pointer; font-size: 16px; font-weight: 600; color: #0073aa; user-select: none;">
            📖 Instructions
        </summary>
        <div style="margin-top: 15px;">
        <p><strong>Welcome to Dark Mood Settings!</strong> This plugin allows you to add a dark mode toggle to your website with customizable options.</p>
        
        <h3>How to use:</h3>
        <ol>
            <li><strong>Add a Toggle Button:</strong> Add an HTML element with the class specified in "Toggle Button Class" (default: <code>modeui-toggle</code>) to create a dark mode toggle button.
                <div style="background: #fff; padding: 10px; margin: 8px 0; border-radius: 3px; font-family: monospace; border: 1px solid #ddd;">
                    &lt;button class="modeui-toggle"&gt;Toggle Dark Mode&lt;/button&gt;
                </div>
            </li>
            <li><strong>Add Mood Elements:</strong> Add elements with the attribute specified in "Dark Mood Attribute" (default: <code>modeui-status</code>) to apply theme-specific styling.
                <div style="background: #fff; padding: 10px; margin: 8px 0; border-radius: 3px; font-family: monospace; border: 1px solid #ddd;">
                    &lt;div modeui-status="dark"&gt;Dark Mode Content&lt;/div&gt;<br>
                    &lt;div modeui-status="light"&gt;Light Mode Content&lt;/div&gt;
                </div>
            </li>
            <li><strong>CSS Integration:</strong> Use the <code>[<?php echo esc_html( $attribute ); ?>="dark"]</code> attribute selector to style any element for dark mode:
                <div style="background: #fff; padding: 10px; margin: 8px 0; border-radius: 3px; font-family: monospace; border: 1px solid #ddd; overflow-x: auto;">
                    /* Dark mode styles */<br>
                    [<?php echo esc_html( $attribute ); ?>="dark"] { background: #333; color: #fff; }<br><br>
                    /* Light mode styles */<br>
                    [<?php echo esc_html( $attribute ); ?>="light"] { background: #fff; color: #333; }<br><br>
                    /* Specific element styling */<br>
                    .header[<?php echo esc_html( $attribute ); ?>="dark"] { border-color: #555; }<br>
                    .footer[<?php echo esc_html( $attribute ); ?>="light"] { border-color: #ddd; }
                </div>
            </li>
            <li><strong>JavaScript Events:</strong> Listen to custom events for theme changes:
                <div style="background: #fff; padding: 10px; margin: 8px 0; border-radius: 3px; font-family: monospace; border: 1px solid #ddd;">
                    window.addEventListener('modeui:themeChanged', (e) =&gt; { console.log('Theme:', e.detail); });
                </div>
            </li>
        </ol>
        
        <h3>Features:</h3>
        <ul>
            <li>✅ Auto-detects user's system preference (prefers-color-scheme)</li>
            <li>✅ Remembers user's choice in browser localStorage</li>
            <li>✅ Fully customizable class and attribute names</li>
            <li>✅ Singleton pattern to prevent multiple instances</li>
            <li>✅ Custom events for integration with other scripts</li>
        </ul>
        </div>
    </details>

    <!-- CSS Examples Section -->
    <details style="background: #f9f9f9; border-left: 4px solid #28a745; padding: 15px; margin-bottom: 25px; border-radius: 4px;">
        <summary style="cursor: pointer; font-size: 16px; font-weight: 600; color: #28a745; user-select: none;">
            🎨 CSS Styling Examples
        </summary>
        <div style="margin-top: 15px;">
        <p><strong>Use the attribute selector <code>[<?php echo esc_html( $attribute ); ?>]</code> to style any HTML element for different themes.</strong></p>
        
        <h3>Basic Button Styling:</h3>
        <div style="background: #fff; padding: 12px; margin: 8px 0; border-radius: 3px; border: 1px solid #ddd; overflow-x: auto; font-family: monospace; font-size: 12px;">
            <code>
/* Light mode button */<br>
button[<?php echo esc_html( $attribute ); ?>="light"] {<br>
&nbsp;&nbsp;background: #007cba;<br>
&nbsp;&nbsp;color: white;<br>
&nbsp;&nbsp;border: 1px solid #005a87;<br>
}<br><br>
/* Dark mode button */<br>
button[<?php echo esc_html( $attribute ); ?>="dark"] {<br>
&nbsp;&nbsp;background: #0073aa;<br>
&nbsp;&nbsp;color: #f0f0f0;<br>
&nbsp;&nbsp;border: 1px solid #005a87;<br>
}
            </code>
        </div>

        <h3>Card/Container Styling:</h3>
        <div style="background: #fff; padding: 12px; margin: 8px 0; border-radius: 3px; border: 1px solid #ddd; overflow-x: auto; font-family: monospace; font-size: 12px;">
            <code>
.card[<?php echo esc_html( $attribute ); ?>="light"] {<br>
&nbsp;&nbsp;background: #ffffff;<br>
&nbsp;&nbsp;color: #333333;<br>
&nbsp;&nbsp;box-shadow: 0 2px 8px rgba(0,0,0,0.1);<br>
&nbsp;&nbsp;border: 1px solid #e0e0e0;<br>
}<br><br>
.card[<?php echo esc_html( $attribute ); ?>="dark"] {<br>
&nbsp;&nbsp;background: #2d2d2d;<br>
&nbsp;&nbsp;color: #e0e0e0;<br>
&nbsp;&nbsp;box-shadow: 0 2px 8px rgba(0,0,0,0.5);<br>
&nbsp;&nbsp;border: 1px solid #444444;<br>
}
            </code>
        </div>

        <h3>Text/Typography Styling:</h3>
        <div style="background: #fff; padding: 12px; margin: 8px 0; border-radius: 3px; border: 1px solid #ddd; overflow-x: auto; font-family: monospace; font-size: 12px;">
            <code>
p[<?php echo esc_html( $attribute ); ?>="light"] {<br>
&nbsp;&nbsp;color: #333;<br>
&nbsp;&nbsp;background: transparent;<br>
}<br><br>
p[<?php echo esc_html( $attribute ); ?>="dark"] {<br>
&nbsp;&nbsp;color: #e0e0e0;<br>
&nbsp;&nbsp;background: transparent;<br>
}
            </code>
        </div>

        <h3>Header/Navigation Styling:</h3>
        <div style="background: #fff; padding: 12px; margin: 8px 0; border-radius: 3px; border: 1px solid #ddd; overflow-x: auto; font-family: monospace; font-size: 12px;">
            <code>
header[<?php echo esc_html( $attribute ); ?>="light"] {<br>
&nbsp;&nbsp;background: #f5f5f5;<br>
&nbsp;&nbsp;border-bottom: 1px solid #ddd;<br>
}<br><br>
header[<?php echo esc_html( $attribute ); ?>="dark"] {<br>
&nbsp;&nbsp;background: #1a1a1a;<br>
&nbsp;&nbsp;border-bottom: 1px solid #444;<br>
}
            </code>
        </div>

        <h3>Input/Form Elements:</h3>
        <div style="background: #fff; padding: 12px; margin: 8px 0; border-radius: 3px; border: 1px solid #ddd; overflow-x: auto; font-family: monospace; font-size: 12px;">
            <code>
input[<?php echo esc_html( $attribute ); ?>="light"],<br>
textarea[<?php echo esc_html( $attribute ); ?>="light"],<br>
select[<?php echo esc_html( $attribute ); ?>="light"] {<br>
&nbsp;&nbsp;background: #ffffff;<br>
&nbsp;&nbsp;color: #333;<br>
&nbsp;&nbsp;border: 1px solid #ccc;<br>
}<br><br>
input[<?php echo esc_html( $attribute ); ?>="dark"],<br>
textarea[<?php echo esc_html( $attribute ); ?>="dark"],<br>
select[<?php echo esc_html( $attribute ); ?>="dark"] {<br>
&nbsp;&nbsp;background: #3a3a3a;<br>
&nbsp;&nbsp;color: #e0e0e0;<br>
&nbsp;&nbsp;border: 1px solid #555;<br>
}
            </code>
        </div>

        <h3>💡 Pro Tips:</h3>
        <ul>
            <li>You can use <code>[<?php echo esc_html( $attribute ); ?>]</code> on <strong>any HTML element</strong></li>
            <li>Combine with other CSS selectors: <code>.sidebar[<?php echo esc_html( $attribute ); ?>="dark"] .menu-item { ... }</code></li>
            <li>The attribute value will be: <strong>dark</strong>, <strong>light</strong>, or <strong>auto</strong></li>
            <li>Update the attribute value in your CSS if you change the "Dark Mood Attribute" setting above</li>
        </ul>
        </div>
    </details>

    <!-- Settings Form -->
    <form method="post" action="">
        <?php wp_nonce_field( 'dark_mood_nonce', 'dark_mood_nonce' ); ?>
        
        <table class="form-table" role="presentation">
            <tbody>
                <!-- Toggle Button Class Setting -->
                <tr>
                    <th scope="row">
                        <label for="dark_mood_toggle_class">Toggle Button Class</label>
                    </th>
                    <td>
                        <input type="text" 
                               id="dark_mood_toggle_class" 
                               name="dark_mood_toggle_class" 
                               value="<?php echo esc_attr( $toggle_class ); ?>" 
                               class="regular-text"
                               placeholder="modeui-toggle">
                        <p class="description">
                            CSS class name for the toggle button element. Use this class in your HTML to make clickable dark mode toggles.
                        </p>
                    </td>
                </tr>

                <!-- Dark Mood Attribute Setting -->
                <tr>
                    <th scope="row">
                        <label for="dark_mood_attribute">Dark Mood Attribute</label>
                    </th>
                    <td>
                        <input type="text" 
                               id="dark_mood_attribute" 
                               name="dark_mood_attribute" 
                               value="<?php echo esc_attr( $attribute ); ?>" 
                               class="regular-text"
                               placeholder="modeui-status">
                        <p class="description">
                            Attribute name to identify elements with theme-specific content. Elements with this attribute will receive the current theme value.
                        </p>
                    </td>
                </tr>

                <!-- Storage Key Setting -->
                <tr>
                    <th scope="row">
                        <label for="dark_mood_storage_key">LocalStorage Key</label>
                    </th>
                    <td>
                        <input type="text" 
                               id="dark_mood_storage_key" 
                               name="dark_mood_storage_key" 
                               value="<?php echo esc_attr( $storage_key ); ?>" 
                               class="regular-text"
                               placeholder="modeui-theme">
                        <p class="description">
                            The key name used to store the user's theme preference in browser localStorage.
                        </p>
                    </td>
                </tr>

                <!-- Default Mood Setting -->
                <tr>
                    <th scope="row">
                        <label for="dark_mood_default_mood">Default Theme</label>
                    </th>
                    <td>
                        <select id="dark_mood_default_mood" name="dark_mood_default_mood" class="regular-text">
                            <option value="auto" <?php selected( $default_mood, 'auto' ); ?>>Auto (System Preference)</option>
                            <option value="light" <?php selected( $default_mood, 'light' ); ?>>Light</option>
                            <option value="dark" <?php selected( $default_mood, 'dark' ); ?>>Dark</option>
                        </select>
                        <p class="description">
                            The default theme to use. "Auto" will use the user's system preference (prefers-color-scheme).
                        </p>
                    </td>
                </tr>
            </tbody>
        </table>

        <?php submit_button( 'Save Settings', 'primary', 'dark_mood_submit' ); ?>
    </form>

    <!-- Quick Reference Section -->
    <div style="margin-top: 30px; background: #f9f9f9; padding: 15px; border: 1px solid #ddd; border-radius: 4px;">
        <h3>📋 Current Settings Summary</h3>
        <ul style="columns: 2; gap: 20px;">
            <li><strong>Toggle Class:</strong> <code><?php echo esc_html( $toggle_class ); ?></code></li>
            <li><strong>Attribute Name:</strong> <code><?php echo esc_html( $attribute ); ?></code></li>
            <li><strong>Storage Key:</strong> <code><?php echo esc_html( $storage_key ); ?></code></li>
            <li><strong>Default Theme:</strong> <code><?php echo esc_html( $default_mood ); ?></code></li>
        </ul>
    </div>
</div>

<style>
    .wrap h2 {
        color: #0073aa;
        margin-top: 20px;
    }
    
    .wrap h3 {
        color: #23282d;
        margin-top: 15px;
    }
    
    .wrap code {
        background: #f5f5f5;
        padding: 2px 6px;
        border-radius: 3px;
        font-family: 'Courier New', monospace;
    }
    
    .wrap ol, .wrap ul {
        line-height: 1.8;
    }

    /* Collapsible sections styling */
    details {
        transition: all 0.3s ease;
    }

    details > summary {
        outline: none;
        padding: 10px 0;
        display: flex;
        align-items: center;
        font-size: 16px !important;
    }

    details > summary:hover {
        opacity: 0.8;
    }

    details > summary::before {
        content: '▶ ';
        display: inline-block;
        margin-right: 8px;
        transition: transform 0.3s ease;
        font-size: 12px;
    }

    details[open] > summary::before {
        transform: rotate(90deg);
    }

    details > div {
        animation: slideDown 0.3s ease;
        padding-left: 0;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            max-height: 0;
            overflow: hidden;
        }
        to {
            opacity: 1;
            max-height: 10000px;
        }
    }
</style>
