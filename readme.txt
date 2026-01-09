=== Simple CSS Snippets ===
Contributors: appscreo
Tags: css, customizer, code snippets, ai, chatgpt, styles, frontend, developer tools
Requires at least: 5.0
Tested up to: 6.9
Requires PHP: 7.0
Stable tag: 1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

AI-powered CSS management with ChatGPT integration. Generate, manage unlimited CSS snippets with visual customizer, file-based storage, advanced loading conditions & flexible loading options.

== Description ==

Tired of bloating your database with CSS code or struggling to write perfect styles? **Simple CSS Snippets** is the ultimate solution for developers, designers, and site owners. It combines a powerful AI code assistant, a live front-end visual customizer, and intelligent file-based management to give you complete, professional control over your site's appearance without compromising performance.

This isn't just a CSS editor. It's a complete CSS workflow toolkit designed to save you time, reduce errors, and make complex styling tasks simple—even if you're not a coding expert.

### 🎥 See It In Action
[Watch our demonstration video](https://www.youtube.com/watch?v=EXAMPLE_VIDEO) to see how quickly you can customize any element on your site.

### 🤖 AI-Powered CSS Generation
*   **Vibe Coding with ChatGPT**: Simply describe what you want to achieve in plain English, and our ChatGPT integration will generate clean, production-ready CSS code for you. Whether you need a complex hover animation, a responsive grid layout, or specific styling for WordPress elements, just ask and the AI will provide the code. You use your own OpenAI API key, giving you complete control over costs and usage—no locked-in service or hidden fees.
*   **Beginner-Friendly Interface**: Perfect for those learning CSS—describe the effect you want and study the generated code to understand how it works.

### 👁️ Live Visual CSS Customizer
*   **One-Click Activation**: Start customizing any page by clicking the "CSS Customize" entry in the top admin bar when viewing your site's frontend.
*   **Point, Click, Style**: Click any element on your page to instantly select it for styling—no code inspection needed.
*   **Real-Time Visual Controls**: Adjust fonts, colors, backgrounds, borders, shadows, transitions, and hover states with an intuitive control panel. See changes as you make them.
*   **Automatic Code Generation**: Every visual change generates clean, optimized CSS code that's saved directly to a snippet. No guessing, no copying and pasting.
*   **Risk-Free Experimentation**: Preview changes in real-time without affecting your live site. Only when you're satisfied and click "Save" do changes become permanent.

### ⚡ Advanced Snippet Management
*   **Unlimited CSS Snippets**: Add as many CSS snippets as you need for different site sections, components, or functions.
*   **File-Based Storage**: All CSS is saved as external `.css` files in `/wp-content/uploads/simple-custom-code/`, preventing database bloat and improving site performance through browser caching.
*   **Granular Control Per Snippet**:
    *   **Active/Inactive Toggle**: Enable or disable snippets with one click from the main snippets list.
    *   **Loading Method**: Choose **External File** (better for caching and performance) or **Internal Inline** code (faster rendering for critical styles).
    *   **Code Position**: Load in the site's `<head>` section or before the closing `</body>` tag based on your performance needs.
    *   **Load Locations**: Precisely target where snippets run: Frontend, Admin Backend, Login Page, or Block Editor (Gutenberg).
    *   **Execution Priority**: Set load order (1-999) for conflict-free styling when using multiple snippets.
    *   **Advanced URL Conditions**: Load snippets on the entire site, specific pages, posts, or use powerful regex patterns for complex URL matching.
    *   **Custom File Names**: Rename external CSS files for better organization and debugging.

### 💻 Developer-Friendly Code Editor
*   **Syntax Highlighting**: Write code in a clean, color-coded editor that makes CSS structure intuitive.
*   **Intelligent Autocomplete**: Speed up your workflow with context-aware CSS property and value suggestions.
*   **Real-Time Error Checking**: Get instant feedback on potential CSS errors, warnings, and compatibility issues as you type.
*   **Automatic Code Formatting**: Keep your code clean, readable, and consistently formatted with one click.
*   **Multiple Editor Themes**: Choose from light, dark, or high-contrast editor themes to suit your working environment.

### 🔧 Smart Plugin Settings & Configuration
*   **Role-Based Access Control**: Restrict plugin access to specific user roles (Administrator, Editor, etc.).
*   **Feature Toggles**: Enable/disable code warnings, autocomplete, or the front-end visual customizer as needed.
*   **Cache-Busting File Versions**: Append version numbers to CSS files to ensure browsers load the latest version when snippets change.
*   **Clean Interface**: Simple, intuitive settings organized for quick configuration.

### 🚀 Upgrade to Simple Custom Code Pro
**[Simple Custom Code Pro](https://simplecustomcode.com)** extends the free version into a complete custom code management suite. When you upgrade, all your existing CSS snippets will automatically be available in the Pro version—no migration needed.

*   **Unlimited JS & HTML Snippets**: Manage JavaScript and HTML code alongside CSS in one unified dashboard.
*   **Expanded Loading Options**: For HTML snippets, place code immediately after the opening `<body>` tag for optimal placement.
*   **Flexible Loading Methods**: Choose **Automatic** loading or **Manual** control via WordPress actions/filters or simple **Shortcodes**.
*   **Professional Performance Features**:
    *   **Code Minification**: Automatically minify CSS and JS files to reduce file size by up to 60%.
    *   **CSS Preprocessors**: Write modern, maintainable code using **SCSS or Less**; the plugin compiles it to standard CSS.
    *   **Advanced Script Loading**: Use `async` loading for CSS and `defer` loading for JS external files.
    *   **Smart Cache Mode**: Merge all CSS/JS snippets loaded on a page into single, minimized files to dramatically reduce HTTP requests and boost page speed.

### 🎯 Perfect For:
*   **Web Developers** who need precise control over site styling without touching theme files
*   **Site Owners** who want to make visual tweaks without hiring a developer
*   **Designers** who prefer visual tools over writing code
*   **Agency Developers** managing multiple client sites with custom styling needs
*   **WordPress Beginners** learning CSS through AI assistance and visual feedback

== Installation ==

### Method 1: WordPress Dashboard (Recommended)
1. Navigate to **Plugins → Add New** in your WordPress admin
2. Click the **Upload Plugin** button at the top of the page
3. Choose the `simple-css-snippets.zip` file from your computer
4. Click **Install Now** and wait for the installation to complete
5. Click **Activate Plugin**

### Method 2: Manual FTP Upload
1. Unzip the `simple-css-snippets.zip` file to your computer
2. Upload the `simple-css-snippets` folder to `/wp-content/plugins/` on your server
3. Navigate to **Plugins** in your WordPress admin dashboard
4. Find "Simple CSS Snippets" in the plugin list and click **Activate**

### First-Time Setup
1. After activation, you'll see a **Custom Codes** menu item in your WordPress admin
2. Click **Custom Codes → Add New** to create your first snippet
3. Configure your OpenAI API key in **Custom Codes → Settings** to enable AI features
4. Visit any page on your site's frontend and click the **CSS Customize** button in the admin toolbar to launch the visual customizer

== Frequently Asked Questions ==

### Do I need a ChatGPT API key to use the AI feature?
Yes. The AI code generation feature requires you to add your own OpenAI API key in the plugin's settings. This ensures you control your usage and costs directly with OpenAI. The plugin itself does not charge for AI usage. You can get an API key from [OpenAI's platform](https://platform.openai.com/api-keys). You're not locked into any service—you bring your own API key and pay OpenAI directly based on your usage.

### How does file-based storage work and is it safe?
Instead of saving CSS code in your WordPress database, the plugin creates and manages physical `.css` files in your `/wp-content/uploads/simple-custom-code/` directory. This is actually **better for performance** because:
1. CSS files can be cached by browsers and CDNs
2. It prevents database table bloat that can slow down your site
3. Files are served statically, which is faster than dynamic database queries
All files are properly secured with .htaccess rules to prevent direct access.

### Can I use the Visual Customizer on any theme?
The customizer works on most modern, well-coded themes. It may have limited functionality on themes that:
- Heavily rely on JavaScript for rendering their layout
- Use excessive iframes or shadow DOM elements
- Have complex, non-standard DOM structures
For best results, we recommend using it with block themes (WordPress 5.9+) or classic themes with standard HTML structure.

### Is it safe to use on a live site?
Absolutely! You have full control:
1. Create and test snippets while they are set to **"Inactive"**
2. The visual customizer shows a live preview, but changes are only saved when you explicitly click **"Save Snippet"**
3. Even after saving, snippets won't affect your live site until you change their status to **"Active"**
4. You can use URL conditions to test snippets on specific pages before applying site-wide

### Does this work with caching plugins?
Yes! The plugin is fully compatible with all major caching plugins (WP Rocket, W3 Total Cache, etc.). For external CSS files, we recommend enabling **"Add file version"** in settings to force cache updates when snippets change.

### Can I use this alongside other CSS plugins?
Yes, but be mindful of potential conflicts. Simple CSS Snippets loads after most theme styles but before other plugins. Use the **Priority** setting to adjust load order if needed.

### What happens when I upgrade to the Pro version?
All your existing CSS snippets, settings, and configurations will automatically be available in **Simple Custom Code Pro**. The upgrade is seamless—you won't lose any work or need to migrate data. The Pro version simply adds new capabilities (JavaScript, HTML, and advanced features) alongside your existing CSS snippets.


== Changelog ==

### 1.0 (Current Release)
* Initial public release of Simple CSS Snippets
* AI-powered CSS generation with ChatGPT integration (using your own API key)
* Live visual front-end customizer with "CSS Customize" admin bar entry
* File-based CSS storage system to prevent database bloat
* Advanced snippet controls: loading positions, URL conditions, priorities
* Professional code editor with syntax highlighting and autocomplete
* Complete settings panel with role-based access control

== Upgrade Notice ==

The free version provides a complete, powerful CSS management system suitable for most websites. **[Simple Custom Code Pro](https://simplecustomcode.com)** extends this foundation with:
- **JavaScript and HTML snippet support** - Manage all custom code types
- **Professional performance tools** - Minification, SCSS/Less, file merging
- **Advanced loading methods** - Shortcodes, action hooks, conditional loading
- **Seamless upgrade path** - All your existing CSS snippets remain and work in Pro
- **Priority support and updates** - Direct developer support and early access to new features

Consider upgrading if you need to manage JavaScript modifications, HTML injections, or require maximum performance optimization for your code snippets.