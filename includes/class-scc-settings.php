<?php

/**
 * Settings page functionality
 *
 * @package SimpleCSSSnippets
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * SCC_Settings class
 */
class SCC_Settings
{

    /**
     * Instance of this class
     *
     * @var SCC_Settings
     */
    private static $instance = null;

    /**
     * Get instance
     *
     * @return SCC_Settings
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
        add_action('admin_menu', array($this, 'add_settings_page'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('current_screen', array($this, 'current_screen'));
    }

    function current_screen($current_screen)
    {

        if ($current_screen->post_type != 'simple-custom-code') {
            return false;
        }

        if ($current_screen->base == 'post') {
            add_action('admin_head', array($this, 'current_screen_post'));
        }

        if ($current_screen->base == 'edit') {
            add_action('admin_head', array($this, 'current_screen_edit'));
        }

        wp_deregister_script('autosave');
    }

    function current_screen_edit()
    {
?>
        <style>
            .page-title-action:not(.custom-page-title-action) {
                display: none !important;
            }
        </style>
        <script type="text/javascript">
            /* <![CDATA[ */
            jQuery(window).ready(function($) {
                var h1 = '<?php esc_html_e('Simple CSS Snippets', 'simple-css-snippets'); ?> ';
                h1 += '<a href="post-new.php?post_type=simple-custom-code&language=css" class="page-title-action  custom-page-title-action"><?php esc_html_e('Add CSS Code', 'simple-css-snippets'); ?></a>';
                $("#wpbody-content h1").html(h1);
            });
        </script>
    <?php
    }

    function current_screen_post()
    {

        $strings = array(
            'Add CSS Code'   => esc_html__('Add CSS Code', 'simple-css-snippets'),
            'Edit CSS Code'  => esc_html__('Edit CSS Code', 'simple-css-snippets'),
        );

        if (isset($_GET['post'])) {
            $action  = 'Edit';
            $post_id = sanitize_text_field(wp_unslash($_GET['post']));
        } else {
            $action  = 'Add';
            $post_id = false;
        }
        $language = $this->get_language($post_id);

        $title = $action . ' ' . strtoupper($language) . ' Code';
        $title = (isset($strings[$title])) ? $strings[$title] : $strings['Add CSS Code'];

        if ($action == 'Edit') {
            $title .= ' <a href="post-new.php?post_type=simple-custom-code&language=css" class="page-title-action custom-page-title-action">' . esc_html__('Add CSS Code', 'simple-css-snippets') . '</a> ';
        }

    ?>
        <style type="text/css">
            #post-body-content,
            .edit-form-section {
                position: static !important;
            }

            #ed_toolbar {
                display: none;
            }

            #postdivrich {
                display: none;
            }

            .page-title-action:not(.custom-page-title-action) {
                display: none !important;
            }
        </style>
        <script type="text/javascript">
            /* <![CDATA[ */
            jQuery(window).ready(function($) {
                $("#wpbody-content h1").html('<?php echo wp_kses_post($title); ?>');
                $("#message.updated.notice").html('<p><?php esc_html_e('Code updated', 'simple-css-snippets'); ?></p>');
            });
            /* ]]> */
        </script>
    <?php
    }

    function get_language($post_id = false)
    {

        $language = isset($_GET['language']) ? sanitize_text_field(strtolower(wp_unslash($_GET['language']))) : 'css';
        if (! in_array($language, array('css'))) {
            $language = 'css';
        }

        return $language;
    }

    function add_new_buttons()
    {
        $current_screen = get_current_screen();

        if ((isset($current_screen->action) && $current_screen->action == 'add') || $current_screen->post_type != 'simple-custom-code') {
            return false;
        }
    ?>
        <div class="updated buttons">
            <a href="post-new.php?post_type=simple-custom-code&language=css" class="custom-btn custom-css-btn"><?php esc_html_e('Add CSS code', 'simple-css-snippets'); ?></a>
        </div>
    <?php
    }

    /**
     * Add settings page to admin menu
     */
    public function add_settings_page()
    {
        $current_settings = scc_get_settings();
        $access_role = isset($current_settings['access_role']) ? $current_settings['access_role'] : 'manage_options';

        $menu_slug    = 'edit.php?post_type=simple-custom-code';
        $submenu_slug = 'post-new.php?post_type=simple-custom-code';

        remove_submenu_page($menu_slug, $submenu_slug);

        $title = esc_html__('Add Custom CSS', 'simple-css-snippets');
        add_submenu_page($menu_slug, $title, $title, $access_role, $submenu_slug . '&#038;language=css');

        add_submenu_page(
            'edit.php?post_type=simple-custom-code',
            esc_html__('Simple CSS Snippets Settings', 'simple-css-snippets'),
            esc_html__('Settings', 'simple-css-snippets'),
            'manage_options',
            'scc-settings',
            array($this, 'settings_page_callback')
        );
    }

    /**
     * Register settings
     */
    public function register_settings()
    {
        register_setting(
            'scc_settings_group',
            'scc_settings',
            array($this, 'sanitize_settings')
        );

        // General settings section
        add_settings_section(
            'scc_general_settings',
            esc_html__('General Settings', 'simple-css-snippets'),
            array($this, 'general_settings_callback'),
            'scc-settings'
        );

        add_settings_field(
            'editor_template',
            esc_html__('Editor Template', 'simple-css-snippets'),
            array($this, 'editor_template_callback'),
            'scc-settings',
            'scc_general_settings'
        );

        add_settings_field(
            'access_role',
            esc_html__('Access Role', 'simple-css-snippets'),
            array($this, 'access_role_callback'),
            'scc-settings',
            'scc_general_settings'
        );

        add_settings_field(
            'code_linting',
            esc_html__('Show code warnings and errors', 'simple-css-snippets'),
            array($this, 'code_linting_callback'),
            'scc-settings',
            'scc_general_settings'
        );

        add_settings_field(
            'code_autocomplete',
            esc_html__('Autocomplete in the editor', 'simple-css-snippets'),
            array($this, 'code_autocomplete_callback'),
            'scc-settings',
            'scc_general_settings'
        );

        add_settings_field(
            'file_version',
            esc_html__('External files version', 'simple-css-snippets'),
            array($this, 'file_version_callback'),
            'scc-settings',
            'scc_general_settings'
        );

        add_settings_field(
            'css_customizer',
            esc_html__('CSS Customizer', 'simple-css-snippets'),
            array($this, 'css_customizer_callback'),
            'scc-settings',
            'scc_general_settings'
        );

        add_settings_section(
            'scc_ai_settings',
            esc_html__('AI', 'simple-css-snippets'),
            array($this, 'ai_settings_callback'),
            'scc-settings'
        );

        add_settings_field(
            'ai_key',
            esc_html__('Open AI Key', 'simple-css-snippets'),
            array($this, 'ai_key_callback'),
            'scc-settings',
            'scc_ai_settings'
        );

        add_settings_field(
            'ai_model',
            esc_html__('Open AI Model', 'simple-css-snippets'),
            array($this, 'ai_model_callback'),
            'scc-settings',
            'scc_ai_settings'
        );

    }

    /**
     * Settings page callback
     */
    public function settings_page_callback()
    {
        if (! scc_user_has_access()) {
            wp_die(esc_html__('You do not have sufficient permissions to access this page.', 'simple-css-snippets'));
        }
    ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

            <?php settings_errors(); ?>

            <form method="post" action="options.php">
                <?php
                settings_fields('scc_settings_group');
                do_settings_sections('scc-settings');
                submit_button();
                ?>
            </form>
        </div>
    <?php
    }

    public function ai_settings_callback()
    {
    ?>
        <div class="scc-ai-description">
            <p><?php echo esc_html__('Use the power of OpenAI to improve your productivity. Enter your API key, select an AI model, and start generating code using the power of AI.', 'simple-css-snippets'); ?></p>
            <ol>
                <li>
                    <?php echo esc_html__('Create an account on https://platform.openai.com/account/api-keys', 'simple-css-snippets'); ?>
                </li>
                <li>
                    <?php echo esc_html__('Make a payment of at least $5 on the OpenAI platform.', 'simple-css-snippets'); ?>
                </li>
                <li>
                    <?php echo esc_html__('Generate an OpenAI API key.', 'simple-css-snippets'); ?>
                </li>
                <li>
                    <?php echo esc_html__('Paste it below and Save changes.', 'simple-css-snippets'); ?>
                </li>
            </ol>
        </div>
<?php
    }

    /**
     * General settings section callback
     */
    public function general_settings_callback()
    {
        echo '<p>' . esc_html__('Configure general plugin settings.', 'simple-css-snippets') . '</p>';
    }

    /**
     * Editor template field callback
     */
    public function editor_template_callback()
    {
        $settings = scc_get_settings();
        $templates = array(
            '' => 'Default',
            '3024-day' => '3024-day',
            '3024-night' => '3024-night',
            'abbott' => 'abbott',
            'abcdef' => 'abcdef',
            'ambiance' => 'ambiance',
            'ayu-dark' => 'ayu-dark',
            'ayu-mirage' => 'ayu-mirage',
            'base16-dark' => 'base16-dark',
            'base16-light' => 'base16-light',
            'bespin' => 'bespin',
            'blackboard' => 'blackboard',
            'cobalt' => 'cobalt',
            'colorforth' => 'colorforth',
            'darcula' => 'darcula',
            'dracula' => 'dracula',
            'duotone-dark' => 'duotone-dark',
            'duotone-light' => 'duotone-light',
            'eclipse' => 'eclipse',
            'elegant' => 'elegant',
            'erlang-dark' => 'erlang-dark',
            'gruvbox-dark' => 'gruvbox-dark',
            'hopscotch' => 'hopscotch',
            'icecoder' => 'icecoder',
            'idea' => 'idea',
            'isotope' => 'isotope',
            'juejin' => 'juejin',
            'lesser-dark' => 'lesser-dark',
            'liquibyte' => 'liquibyte',
            'lucario' => 'lucario',
            'material' => 'material',
            'material-darker' => 'material-darker',
            'material-palenight' => 'material-palenight',
            'material-ocean' => 'material-ocean',
            'mbo' => 'mbo',
            'mdn-like' => 'mdn-like',
            'midnight' => 'midnight',
            'monokai' => 'monokai',
            'moxer' => 'moxer',
            'neat' => 'neat',
            'neo' => 'neo',
            'night' => 'night',
            'nord' => 'nord',
            'oceanic-next' => 'oceanic-next',
            'panda-syntax' => 'panda-syntax',
            'paraiso-dark' => 'paraiso-dark',
            'paraiso-light' => 'paraiso-light',
            'pastel-on-dark' => 'pastel-on-dark',
            'railscasts' => 'railscasts',
            'rubyblue' => 'rubyblue',
            'seti' => 'seti',
            'shadowfox' => 'shadowfox',
            'the-matrix' => 'the-matrix',
            'tomorrow-night-bright' => 'tomorrow-night-bright',
            'tomorrow-night-eighties' => 'tomorrow-night-eighties',
            'ttcn' => 'ttcn',
            'twilight' => 'twilight',
            'vibrant-ink' => 'vibrant-ink',
            'xq-dark' => 'xq-dark',
            'xq-light' => 'xq-light',
            'yeti' => 'yeti',
            'yonce' => 'yonce',
            'zenburn' => 'zenburn'
        );

        echo '<select id="editor_template" name="scc_settings[editor_template]">';
        foreach ($templates as $value => $label) {
            echo '<option value="' . esc_attr($value) . '" ' . selected($settings['editor_template'], $value, false) . '>' . esc_html($label) . '</option>';
        }
        echo '</select>';
        echo '<p class="description">' . esc_html__('Select the editor template for code editing.', 'simple-css-snippets') . '</p>';
    }

    /**
     * Access role field callback
     */
    public function access_role_callback()
    {
        $settings = scc_get_settings();
        $roles = array(
            'manage_options' => esc_html__('Administrator', 'simple-css-snippets'),
            'delete_pages' => esc_html__('Editor', 'simple-css-snippets'),
            'publish_posts' => esc_html__('Author', 'simple-css-snippets'),
            'edit_posts' => esc_html__('Contributor', 'simple-css-snippets'),
        );

        echo '<select id="access_role" name="scc_settings[access_role]">';
        foreach ($roles as $role => $name) {
            echo '<option value="' . esc_attr($role) . '" ' . selected($settings['access_role'], $role, false) . '>' . esc_html($name) . '</option>';
        }
        echo '</select>';
        echo '<p class="description">' . esc_html__('Select the minimum role required to access the Simple Custom Code for adding and editing custom code. Access to settings will always require administrative privileges.', 'simple-css-snippets') . '</p>';
    }

    public function ai_key_callback()
    {
        $settings = scc_get_settings();
        echo '<input type="text" name="scc_settings[ai_key]" value="' . esc_attr($settings['ai_key']) .  '" style="min-width: 350px;" />';
    }

    public function ai_model_callback()
    {
        $settings = scc_get_settings();

        $chat_completion_models = array(
            'gpt-5'                => 'GPT-5',
            'gpt-4.1'              => 'GPT-4.1',
            'gpt-4.1-mini'         => 'GPT-4.1 Mini',
            'gpt-4.1-nano'         => 'GPT-4.1 Nano',
            'gpt-4o'               => 'GPT-4o (Omni)',
            'gpt-4o-mini'          => 'GPT-4o Mini',
            'gpt-3.5-turbo'        => 'GPT-3.5 Turbo',
            'gpt-3.5-turbo-instruct' => 'GPT-3.5 Turbo Instruct',
        );


        echo '<select id="ai_model" name="scc_settings[ai_model]">';
        foreach ($chat_completion_models as $value => $label) {
            echo '<option value="' . esc_attr($value) . '" ' . selected($settings['ai_model'], $value, false) . '>' . esc_html($label) . '</option>';
        }
        echo '</select>';
    }

    public function css_customizer_callback()
    {
        $settings = scc_get_settings();

        echo '<label>';
        echo '<input type="checkbox" id="css_customizer" name="scc_settings[css_customizer]" value="1" ' . checked($settings['css_customizer'], true, false) . ' />';
        echo ' ' . esc_html__('Enable quick CSS customizations using the no-code CSS customizer', 'simple-css-snippets');
        echo '</label>';
    }

    public function file_version_callback()
    {
        $settings = scc_get_settings();

        echo '<label>';
        echo '<input type="checkbox" id="file_version" name="scc_settings[file_version]" value="1" ' . checked($settings['file_version'], true, false) . ' />';
        echo ' ' . esc_html__('Add file version to external loaded files', 'simple-css-snippets');
        echo '</label>';
    }

    public function code_autocomplete_callback()
    {
        $settings = scc_get_settings();

        echo '<label>';
        echo '<input type="checkbox" id="code_autocomplete" name="scc_settings[code_autocomplete]" value="1" ' . checked($settings['code_autocomplete'], true, false) . ' />';
        echo ' ' . esc_html__('Enable code autocomplete in the editor', 'simple-css-snippets');
        echo '</label>';
    }

    public function code_linting_callback()
    {
        $settings = scc_get_settings();

        echo '<label>';
        echo '<input type="checkbox" id="code_linting" name="scc_settings[code_linting]" value="1" ' . checked($settings['code_linting'], true, false) . ' />';
        echo ' ' . esc_html__('Enable code warnings in the editor', 'simple-css-snippets');
        echo '</label>';
    }



    /**
     * Sanitize settings
     */
    public function sanitize_settings($input)
    {
        $sanitized = array();

        $sanitized['editor_template'] = sanitize_text_field($input['editor_template']);
        $sanitized['access_role'] = sanitize_text_field($input['access_role']);

        $sanitized['code_linting'] = isset($input['code_linting']) ? true : false;
        $sanitized['code_autocomplete'] = isset($input['code_autocomplete']) ? true : false;

        $sanitized['file_version'] = isset($input['file_version']) ? true : false;
        $sanitized['css_customizer'] = isset($input['css_customizer']) ? true : false;

        $sanitized['ai_key'] = sanitize_text_field($input['ai_key']);
        $sanitized['ai_model'] = sanitize_text_field($input['ai_model']);


        return $sanitized;
    }

    /**
     * Enqueue admin scripts
     */
    public function enqueue_admin_scripts($hook)
    {
        $screen = get_current_screen();

        if (! $screen || ! in_array($screen->id, array('edit-simple-custom-code', 'simple-custom-code_page_scc-settings'))) {
            return;
        }

        wp_enqueue_script(
            'scc-admin-settings',
            SCC_PLUGIN_URL . 'assets/js/admin-settings.js',
            array('jquery'),
            SCC_VERSION,
            true
        );

        wp_localize_script(
            'scc-admin-settings',
            'ccmSettings',
            array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('scc_clear_cache'),
                'strings' => array(
                    'clearing_cache' => esc_html__('Clearing cache...', 'simple-css-snippets'),
                    'cache_cleared' => esc_html__('Cache cleared successfully!', 'simple-css-snippets'),
                    'error' => esc_html__('An error occurred. Please try again.', 'simple-css-snippets')
                )
            )
        );

        wp_enqueue_style(
            'scc-admin-settings',
            SCC_PLUGIN_URL . 'assets/css/admin-settings.css',
            array(),
            SCC_VERSION
        );
    }
}
