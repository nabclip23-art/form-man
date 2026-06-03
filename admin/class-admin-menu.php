<?php
namespace Form_Man\Admin;

use Form_Man\Includes\Database;
use Form_Man\Includes\Jalali;

if (!defined('ABSPATH')) exit;

class Admin_Menu {

    public function __construct() {
        add_action('admin_menu', [$this, 'register_menu']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('admin_bar_menu', [$this, 'admin_bar_notification'], 100);
    }

    public function register_menu() {
        $unread = Database::count_submissions(['status' => 'unread']);
        $badge = $unread > 0 ? ' <span class="awaiting-mod">' . Jalali::to_persian_digits($unread) . '</span>' : '';

        // منوی اصلی
        add_menu_page(
            'فرم من',
            '📬 فرم من' . $badge,
            'manage_options',
            'form-man',
            [$this, 'render_dashboard'],
            'dashicons-email-alt',
            30
        );

        // زیرمنوها
        add_submenu_page('form-man', 'داشبورد', '📊 داشبورد', 'manage_options', 'form-man', [$this, 'render_dashboard']);
        add_submenu_page('form-man', 'پیام‌ها', '📥 پیام‌ها', 'manage_options', 'form-man-submissions', [$this, 'render_submissions']);
        add_submenu_page('form-man', 'ستاره‌دار', '⭐ ستاره‌دار', 'manage_options', 'form-man-starred', [$this, 'render_starred']);
        add_submenu_page('form-man', 'بایگانی', '📦 بایگانی', 'manage_options', 'form-man-archive', [$this, 'render_archive']);
        add_submenu_page('form-man', 'سطل بازیافت', '🗑️ سطل بازیافت', 'manage_options', 'form-man-trash', [$this, 'render_trash']);
        add_submenu_page('form-man', 'پوشه‌ها', '📁 پوشه‌ها', 'manage_options', 'form-man-folders', [$this, 'render_folders']);
        add_submenu_page('form-man', 'تنظیمات', '⚙️ تنظیمات', 'manage_options', 'form-man-settings', [$this, 'render_settings']);
    }

    public function enqueue_assets($hook) {
        if (strpos($hook, 'form-man') === false) return;

        // Chart.js
        wp_enqueue_script('fm-chart', 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js', [], '4.4.0');

        // Admin CSS
        wp_enqueue_style('fm-admin', FORM_MAN_URL . 'assets/admin/admin.css', [], FORM_MAN_VERSION);

        // Admin JS
        wp_enqueue_script('fm-admin', FORM_MAN_URL . 'assets/admin/admin.js', ['jquery'], FORM_MAN_VERSION, true);
        wp_localize_script('fm-admin', 'fm_admin', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('fm_admin_nonce'),
            'strings' => [
                'confirm_delete' => 'آیا از حذف این آیتم مطمئن هستید؟',
                'confirm_trash' => 'آیا از انتقال به سطل بازیافت مطمئن هستید؟',
                'success' => '✅ عملیات با موفقیت انجام شد',
                'error' => '❌ خطایی رخ داد',
            ],
        ]);
    }

    public function admin_bar_notification($admin_bar) {
        $unread = Database::count_submissions(['status' => 'unread']);
        if ($unread > 0) {
            $admin_bar->add_node([
                'id' => 'form-man-notif',
                'title' => '📬 ' . Jalali::to_persian_digits($unread) . ' پیام جدید',
                'href' => admin_url('admin.php?page=form-man'),
                'meta' => ['class' => 'fm-admin-bar-notif'],
            ]);
        }
    }

    // ═══════════════════════════════════════
    // 📊 Dashboard
    // ═══════════════════════════════════════

    public function render_dashboard() {
        $stats = Database::get_stats();
        $recent = Database::get_submissions(['per_page' => 10]);
        $folders = Database::get_folders();

        include FORM_MAN_PATH . 'admin/views/dashboard.php';
    }

    // ═══════════════════════════════════════
    // 📥 Submissions
    // ═══════════════════════════════════════

    public function render_submissions() {
        $page = isset($_GET['paged']) ? max(1, (int) $_GET['paged']) : 1;
        $folder_id = isset($_GET['folder']) ? (int) $_GET['folder'] : 0;
        $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
        $status = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : 'all';

        $items = Database::get_submissions([
            'per_page' => 20,
            'page' => $page,
            'folder_id' => $folder_id,
            'search' => $search,
            'status' => $status,
        ]);

        $total = Database::count_submissions([
            'folder_id' => $folder_id,
            'status' => $status,
        ]);

        $folders = Database::get_folders();

        include FORM_MAN_PATH . 'admin/views/submissions.php';
    }

    public function render_starred() {
        $items = Database::get_submissions(['starred' => 1]);
        $total = Database::count_submissions(['starred' => 1]);
        $page_title = '⭐ پیام‌های ستاره‌دار';
        $folders = Database::get_folders();
        include FORM_MAN_PATH . 'admin/views/submissions.php';
    }

    public function render_archive() {
        $items = Database::get_submissions(['archived' => 1]);
        $total = Database::count_submissions(['archived' => 1]);
        $page_title = '📦 بایگانی';
        $folders = Database::get_folders();
        include FORM_MAN_PATH . 'admin/views/submissions.php';
    }

    public function render_trash() {
        $items = Database::get_submissions(['trashed' => 1]);
        $total = Database::count_submissions(['trashed' => 1]);
        $page_title = '🗑️ سطل بازیافت';
        include FORM_MAN_PATH . 'admin/views/trash.php';
    }

    public function render_folders() {
        include FORM_MAN_PATH . 'admin/views/folders.php';
    }

    public function render_settings() {
        include FORM_MAN_PATH . 'admin/views/settings.php';
    }
}

new Admin_Menu();
