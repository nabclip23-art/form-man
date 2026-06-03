<?php
namespace Form_Man\Includes;

if (!defined('ABSPATH')) exit;

class Ajax_Handler {

    public function __construct() {
        add_action('wp_ajax_form_man_submit', [$this, 'handle_submit']);
        add_action('wp_ajax_nopriv_form_man_submit', [$this, 'handle_submit']);

        add_action('wp_ajax_fm_toggle_star', [$this, 'toggle_star']);
        add_action('wp_ajax_fm_toggle_archive', [$this, 'toggle_archive']);
        add_action('wp_ajax_fm_move_to_folder', [$this, 'move_to_folder']);
        add_action('wp_ajax_fm_bulk_action', [$this, 'bulk_action']);
        add_action('wp_ajax_fm_add_label', [$this, 'add_label']);
        add_action('wp_ajax_fm_delete_label', [$this, 'delete_label']);
        add_action('wp_ajax_fm_add_folder', [$this, 'add_folder']);
        add_action('wp_ajax_fm_delete_folder', [$this, 'delete_folder']);
        add_action('wp_ajax_fm_empty_trash', [$this, 'empty_trash']);
        add_action('wp_ajax_fm_get_submission', [$this, 'get_submission']);
        add_action('wp_ajax_fm_export_csv', [$this, 'export_csv']);
    }

    public function handle_submit() {
        try {
            if (!isset($_POST['form_man_nonce']) || !wp_verify_nonce($_POST['form_man_nonce'], 'form_man_nonce_action')) {
                wp_send_json_error(['message' => '⚠️ درخواست نامعتبر است.']);
            }

            if (!empty($_POST['fm_website_url'])) {
                wp_send_json_success(['message' => '✅ پیام ارسال شد!']);
            }

            $form_id = isset($_POST['form_id']) ? sanitize_text_field($_POST['form_id']) : '';
            $form_name = isset($_POST['form_name']) ? sanitize_text_field($_POST['form_name']) : 'فرم بدون نام';
            $widget_id = isset($_POST['form_widget_id']) ? sanitize_text_field($_POST['form_widget_id']) : '';
            $fields_raw = isset($_POST['fields']) ? $_POST['fields'] : [];

            if (empty($fields_raw) || !is_array($fields_raw)) {
                wp_send_json_error(['message' => '⚠️ فرم خالی است.']);
            }

            $clean_fields = [];
            foreach ($fields_raw as $key => $value) {
                if (is_array($value)) {
                    $clean_fields[$key] = array_map('sanitize_text_field', $value);
                } else {
                    $clean_fields[$key] = sanitize_textarea_field($value);
                }
            }

            $submission_id = Database::insert_submission([
                'form_name' => $form_name,
                'form_id' => $form_id,
                'widget_id' => $widget_id,
                'fields_data' => wp_json_encode($clean_fields, JSON_UNESCAPED_UNICODE),
                'user_ip' => $this->get_user_ip(),
                'user_agent' => isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field($_SERVER['HTTP_USER_AGENT']) : '',
                'page_url' => isset($_SERVER['HTTP_REFERER']) ? esc_url_raw($_SERVER['HTTP_REFERER']) : '',
                'user_id' => get_current_user_id(),
                'status' => 'unread',
            ]);

            if (!$submission_id) {
                wp_send_json_error(['message' => '❌ خطا در ذخیره پیام.']);
            }

            do_action('form_man_after_submit', $submission_id, $form_name, $clean_fields);

            wp_send_json_success([
                'message' => '🎉 پیام شما با موفقیت ارسال شد!',
                'submission_id' => $submission_id,
            ]);

        } catch (\Exception $e) {
            wp_send_json_error(['message' => '❌ خطا: ' . $e->getMessage()]);
        }
    }

    public function toggle_star() {
        check_ajax_referer('fm_admin_nonce', 'nonce');
        $id = (int) $_POST['id'];
        $item = Database::get_submission($id);
        if ($item) {
            Database::update_submission($id, ['is_starred' => $item->is_starred ? 0 : 1]);
            wp_send_json_success(['starred' => !$item->is_starred]);
        }
        wp_send_json_error();
    }

    public function toggle_archive() {
        check_ajax_referer('fm_admin_nonce', 'nonce');
        $id = (int) $_POST['id'];
        $item = Database::get_submission($id);
        if ($item) {
            Database::update_submission($id, ['is_archived' => $item->is_archived ? 0 : 1]);
            wp_send_json_success(['archived' => !$item->is_archived]);
        }
        wp_send_json_error();
    }

    public function move_to_folder() {
        check_ajax_referer('fm_admin_nonce', 'nonce');
        $ids = isset($_POST['ids']) ? array_map('intval', (array) $_POST['ids']) : [];
        $folder_id = (int) $_POST['folder_id'];

        foreach ($ids as $id) {
            Database::update_submission($id, ['folder_id' => $folder_id]);
        }
        wp_send_json_success();
    }

    public function bulk_action() {
        check_ajax_referer('fm_admin_nonce', 'nonce');
        $action = sanitize_text_field($_POST['bulk_action']);
        $ids = isset($_POST['ids']) ? array_map('intval', (array) $_POST['ids']) : [];

        foreach ($ids as $id) {
            switch ($action) {
                case 'trash': Database::trash_submission($id); break;
                case 'restore': Database::restore_submission($id); break;
                case 'delete': Database::delete_submission($id); break;
                case 'read': Database::update_submission($id, ['status' => 'read']); break;
                case 'unread': Database::update_submission($id, ['status' => 'unread']); break;
            }
        }
        wp_send_json_success();
    }

    public function add_label() {
        check_ajax_referer('fm_admin_nonce', 'nonce');
        Database::add_label((int) $_POST['id'], sanitize_text_field($_POST['name']), sanitize_hex_color($_POST['color']) ?: '#6366f1');
        wp_send_json_success();
    }

    public function delete_label() {
        check_ajax_referer('fm_admin_nonce', 'nonce');
        Database::remove_label((int) $_POST['label_id']);
        wp_send_json_success();
    }

    public function add_folder() {
        check_ajax_referer('fm_admin_nonce', 'nonce');

        $name = sanitize_text_field($_POST['name'] ?? '');
        $icon = sanitize_text_field($_POST['icon'] ?? '📁');
        $color = sanitize_hex_color($_POST['color'] ?? '') ?: '#6366f1';

        if (empty($name)) {
            wp_send_json_error(['message' => 'نام پوشه الزامی است']);
        }

        $id = Database::add_folder([
            'name' => $name,
            'icon' => $icon,
            'color' => $color,
        ]);

        if ($id) {
            wp_send_json_success(['id' => $id, 'name' => $name, 'icon' => $icon, 'color' => $color]);
        }
        wp_send_json_error(['message' => 'خطا در ایجاد پوشه']);
    }

    public function delete_folder() {
        check_ajax_referer('fm_admin_nonce', 'nonce');
        Database::delete_folder((int) $_POST['id']);
        wp_send_json_success();
    }

    public function empty_trash() {
        check_ajax_referer('fm_admin_nonce', 'nonce');
        Database::empty_trash();
        wp_send_json_success();
    }

    public function get_submission() {
        check_ajax_referer('fm_admin_nonce', 'nonce');
        $id = (int) $_POST['id'];
        $item = Database::get_submission($id);

        if ($item) {
            if ($item->status === 'unread') {
                Database::update_submission($id, ['status' => 'read']);
            }
            $item->labels = Database::get_labels($id);
            $item->fields = json_decode($item->fields_data, true);
            wp_send_json_success($item);
        }
        wp_send_json_error();
    }

    public function export_csv() {
        check_ajax_referer('fm_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'دسترسی ندارید']);
        }

        $folder_id = isset($_POST['folder_id']) ? (int) $_POST['folder_id'] : 0;
        $date_from = sanitize_text_field($_POST['date_from'] ?? '');
        $date_to = sanitize_text_field($_POST['date_to'] ?? '');

        $items = Database::get_all_for_export([
            'folder_id' => $folder_id,
            'date_from' => $date_from,
            'date_to' => $date_to,
        ]);

        if (empty($items)) {
            wp_send_json_error(['message' => 'داده‌ای برای خروجی وجود ندارد']);
        }

        $csv_data = [];
        $csv_data[] = ['ID', 'نام فرم', 'IP', 'تاریخ', 'وضعیت', 'ستاره‌دار', 'بایگانی', 'فیلدها'];

        foreach ($items as $item) {
            $fields = json_decode($item->fields_data, true);
            $fields_str = '';
            if (is_array($fields)) {
                $parts = [];
                foreach ($fields as $k => $v) {
                    $val = is_array($v) ? implode(', ', $v) : $v;
                    $parts[] = "فیلد " . ($k + 1) . ": " . $val;
                }
                $fields_str = implode(' | ', $parts);
            }

            $csv_data[] = [
                $item->id,
                $item->form_name,
                $item->user_ip,
                $item->created_at,
                $item->status,
                $item->is_starred ? 'بله' : 'خیر',
                $item->is_archived ? 'بله' : 'خیر',
                $fields_str,
            ];
        }

        wp_send_json_success(['csv' => $csv_data, 'filename' => 'form-man-export-' . date('Y-m-d') . '.csv']);
    }

    private function get_user_ip() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) return sanitize_text_field($_SERVER['HTTP_CLIENT_IP']);
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return sanitize_text_field($_SERVER['HTTP_X_FORWARDED_FOR']);
        if (!empty($_SERVER['REMOTE_ADDR'])) return sanitize_text_field($_SERVER['REMOTE_ADDR']);
        return '';
    }
}

new Ajax_Handler();
