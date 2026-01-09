<?php

/**
 * Frontend functionality
 *
 * @package CustomCodeManager
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * SCC_Frontend class
 */
class SCC_Frontend
{

    /**
     * Instance of this class
     *
     * @var SCC_Frontend
     */
    private static $instance = null;

    /**
     * Get instance
     *
     * @return SCC_Frontend
     */
    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct()
    {
        // Frontend hooks
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_codes'), 30);
        add_action('wp_footer', array($this, 'enqueue_frontend_footer_codes'), 1); // Early priority
        
        // Admin hooks
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_codes'), 30);
        add_action('admin_footer', array($this, 'enqueue_admin_footer_codes'), 1);
        
        // Login hooks
        add_action('login_enqueue_scripts', array($this, 'enqueue_login_codes'), 30);
        add_action('login_footer', array($this, 'enqueue_login_footer_codes'), 1);
        
        // Block editor hooks - only head position
        add_action('enqueue_block_editor_assets', array($this, 'enqueue_block_editor_codes'), 30);        
    }
    

    /**
     * Enqueue frontend codes (head position)
     */
    public function enqueue_frontend_codes()
    {
        $this->enqueue_codes('frontend', 'head');
    }

    /**
     * Enqueue frontend codes (footer position)
     */
    public function enqueue_frontend_footer_codes()
    {
        $this->enqueue_codes('frontend', 'footer');
    }

    /**
     * Enqueue admin codes (head position)
     */
    public function enqueue_admin_codes()
    {
        $this->enqueue_codes('backend', 'head');
    }

    /**
     * Enqueue admin codes (footer position)
     */
    public function enqueue_admin_footer_codes()
    {
        $this->enqueue_codes('backend', 'footer');
    }

    /**
     * Enqueue login codes (head position)
     */
    public function enqueue_login_codes()
    {
        $this->enqueue_codes('login', 'head');
    }

    /**
     * Enqueue login codes (footer position)
     */
    public function enqueue_login_footer_codes()
    {
        $this->enqueue_codes('login', 'footer');
    }

    /**
     * Enqueue block editor codes (only head position supported)
     */
    public function enqueue_block_editor_codes()
    {
        $this->enqueue_codes('block_editor', 'head');
    }


    /**
     * Main function to enqueue codes
     *
     * @param string $location Loading location (frontend, backend, login, block_editor).
     * @param string $position Code position (head, footer).
     */
    private function enqueue_codes($location, $position)
    {
        $codes = $this->get_codes_for_location($location, $position);

        if (empty($codes)) {
            return;
        }

        $this->enqueue_codes_properly($codes, $location, $position);
    }

    /**
     * Get codes for specific location and position
     *
     * @param string $location Loading location.
     * @param string $position Code position.
     * @return array
     */
    private function get_codes_for_location($location, $position)
    {
        $args = array(
            'post_type' => 'simple-custom-code',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'meta_query' => array(
                'relation' => 'AND',
                array(
                    'key' => '_scc_active',
                    'value' => '1',
                    'compare' => '='
                ),
                array(
                    'key' => '_scc_loading_method',
                    'value' => 'automatic',
                    'compare' => '='
                ),
                array(
                    'key' => '_scc_code_position',
                    'value' => $position,
                    'compare' => '='
                ),
                array(
                    'key' => '_scc_loading_locations',
                    'value' => $location,
                    'compare' => 'LIKE'
                )
            ),
            'meta_key' => '_scc_priority',
            'orderby' => 'meta_value_num',
            'order' => 'ASC'
        );

        $posts = get_posts($args);
        $codes = array();

        foreach ($posts as $post) {
			 // Check loading conditions
            if (! $this->check_loading_conditions($post->ID)) {
                continue;
            }
			
            $codes[] = array(
                'id' => $post->ID,
                'title' => $post->post_title,
                'type' => get_post_meta($post->ID, '_scc_code_type', true),
                'linking_type' => get_post_meta($post->ID, '_scc_linking_type', true),
                'css_optimize' => get_post_meta($post->ID, '_scc_css_optimize_enabled', true),
                'js_optimize' => get_post_meta($post->ID, '_scc_js_optimize_enabled', true),
                'priority' => (int) get_post_meta($post->ID, '_scc_priority', true)
            );
        }

        return $codes;
    }
	
    private function check_loading_conditions($post_id)
    {
        $conditions = get_post_meta($post_id, '_scc_loading_conditions', true);

        if (! is_array($conditions) || empty($conditions)) {
            return true; // No conditions = load everywhere
        }

        $current_url = $this->get_current_url();

        foreach ($conditions as $condition) {
            if ($this->evaluate_condition($current_url, $condition)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Evaluate a single condition
     *
     * @param string $url Current URL.
     * @param array $condition Condition array.
     * @return bool
     */
    private function evaluate_condition($url, $condition)
    {
        $operator = $condition['operator'];
        $pattern = $condition['url'];

        switch ($operator) {
            case 'contains':
                return strpos($url, $pattern) !== false;

            case 'not_contains':
                return strpos($url, $pattern) === false;

            case 'equals':
                return $url === $pattern;

            case 'not_equals':
                return $url !== $pattern;

            case 'starts_with':
                return strpos($url, $pattern) === 0;

            case 'ends_with':
                return substr($url, -strlen($pattern)) === $pattern;

            case 'regex':
                return preg_match('/' . $pattern . '/', $url);

            default:
                return false;
        }
    }	

    /**
     * Enqueue codes using proper WordPress methods
     *
     * @param array $codes Array of code data.
     * @param string $location Loading location.
     * @param string $position Code position (head or footer).
     */
    private function enqueue_codes_properly($codes, $location, $position)
    {
        $file_manager = SCC_File_Manager::get_instance();
        $settings = scc_get_settings();

        foreach ($codes as $code) {
            // Skip HTML codes as they are handled separately
            if ($code['type'] === 'html') {
                continue;
            }

            $file_info = $file_manager->get_loading_file_info($code['id']);

            // Generate unique handle based on code ID, location, and position
            $handle = 'scc-code-' . $code['id'] . '-' . $location . '-' . $position;

            if (!$settings['code_disable_debug_comments']) {
                // Add debug comment as inline script/style comment
                $debug_comment = "/* Simple Custom Code ID: " . $code['id'] . " - " . $code['title'] . " */\n";
            } else {
                $debug_comment = '';
            }

            if ($file_info['linking_type'] === 'external') {
                // Load as external file
                $this->enqueue_external_code($code, $file_info, $handle, $location, $position);
            } else {
                // Load as inline code
                $this->enqueue_inline_code($code, $file_info, $handle, $debug_comment, $location, $position);
            }
        }
    }

    /**
     * Enqueue external code (as file link)
     *
     * @param array $code Code data.
     * @param array $file_info File information.
     * @param string $handle Script/style handle.
     * @param string $location Loading location.
     * @param string $position Code position (head or footer).
     */
    private function enqueue_external_code($code, $file_info, $handle, $location, $position)
    {
        $settings = scc_get_settings();
        
        if (! $file_info['exists']) {
            if (!$settings['code_disable_debug_comments']) {
            }
            return;
        }

        $file_url = $file_info['url'];

        if ($settings['file_version'] && isset($file_info['modified'])) {
            $file_url .= '?ver=' . $file_info['modified'];
        }

        switch ($code['type']) {
            case 'css':
                // CSS always loads in head
                wp_enqueue_style(
                    $handle,
                    $file_url,
                    array(),
                    ($settings['file_version'] && isset($file_info['modified'])) ? $file_info['modified'] : SCC_VERSION
                );
                
                if (isset($code['css_optimize']) && $code['css_optimize'] == 'yes') {
                    // Add preload for CSS optimization
                    $this->add_css_preload($handle, $file_url);
                }
                break;
        }
    }


    /**
     * Enqueue inline code
     *
     * @param array $code Code data.
     * @param array $file_info File information.
     * @param string $handle Script/style handle.
     * @param string $debug_comment Debug comment.
     * @param string $location Loading location.
     * @param string $position Code position (head or footer).
     */
    private function enqueue_inline_code($code, $file_info, $handle, $debug_comment, $location, $position)
    {
        $file_manager = SCC_File_Manager::get_instance();
        $content = $file_manager->get_code_for_output($code['id']);
        $settings = scc_get_settings();

        if (empty($content)) {
            if (!$settings['code_disable_debug_comments']) {
            }
            return;
        }

        $full_content = $debug_comment . $content;

        switch ($code['type']) {
            case 'css':
                // CSS always loads in head
                wp_register_style($handle, false);
                wp_enqueue_style($handle);
                wp_add_inline_style($handle, $full_content);
                break;

        }
    }

    /**
     * Get current URL
     *
     * @return string
     */
    private function get_current_url()
    {
        if (is_admin()) {
            return admin_url(basename($_SERVER['REQUEST_URI']));
        }

        if (function_exists('wp_login_url') && strpos($_SERVER['REQUEST_URI'], 'wp-login') !== false) {
            return wp_login_url();
        }

        $protocol = is_ssl() ? 'https://' : 'http://';
        return $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    }

    /**
     * Check if current page is in block editor
     *
     * @return bool
     */
    private function is_block_editor()
    {
        if (function_exists('get_current_screen')) {
            $screen = get_current_screen();
            return $screen && $screen->is_block_editor();
        }

        return false;
    }
}