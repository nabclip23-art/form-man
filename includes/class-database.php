<?php
namespace Form_Man\Includes;

if (!defined('ABSPATH')) exit;

class Database {

    private static $table_submissions;
    private static $table_folders;
    private static $table_labels;
    private static $table_meta;
    private static $initialized = false;

    public static function init() {
        if (self::$initialized) return;

        global $wpdb;
        self::$table_submissions = $wpdb->prefix . 'form_man_submissions';
        self::$table_folders = $wpdb->prefix . 'form_man_folders';
        self::$table_labels = $wpdb->prefix . 'form_man_labels';
        self::$table_meta = $wpdb->prefix . 'form_man_meta';

        register_activation_hook(FORM_MAN_BASENAME, [__CLASS__, 'create_all_tables']);
        add_action('admin_init', [__CLASS__, 'ensure_tables_and_folders']);

        self::$initialized = true;
    }

    public static function ensure_tables_and_folders() {
        global $wpdb;

        $table_exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", self::$table_submissions));
        if ($table_exists !== self::$table_submissions) {
            self::create_all_tables();
        }

        $folder_table_exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", self::$table_folders));
        if ($folder_table_exists === self::$table_folders) {
            $count = (int) $wpdb->get_var("SELECT COUNT(*) FROM " . self::$table_folders);
            if ($count < 1) {
                self::create_default_folders();
            }
        }
    }

    public static function create_all_tables() {
        global $wpdb;
        $charset = $wpdb->get_charset_collate();
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $sql1 = "CREATE TABLE IF NOT EXISTS " . self::$table_submissions . " (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            form_name VARCHAR(255) NOT NULL,
            form_id VARCHAR(100) NOT NULL,
            widget_id VARCHAR(100) DEFAULT NULL,
            fields_data LONGTEXT NOT NULL,
            user_ip VARCHAR(100) DEFAULT NULL,
            user_agent TEXT DEFAULT NULL,
            page_url TEXT DEFAULT NULL,
            user_id BIGINT(20) UNSIGNED DEFAULT 0,
            folder_id BIGINT(20) UNSIGNED DEFAULT 0,
            status VARCHAR(20) DEFAULT 'unread',
            is_starred TINYINT(1) DEFAULT 0,
            is_archived TINYINT(1) DEFAULT 0,
            is_trashed TINYINT(1) DEFAULT 0,
            payment_status VARCHAR(20) DEFAULT 'none',
            payment_amount DECIMAL(15,2) DEFAULT 0,
            payment_ref VARCHAR(255) DEFAULT NULL,
            notes TEXT DEFAULT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY form_id (form_id),
            KEY status (status),
            KEY folder_id (folder_id),
            KEY is_trashed (is_trashed),
            KEY created_at (created_at)
        ) $charset;";

        $sql2 = "CREATE TABLE IF NOT EXISTS " . self::$table_folders . " (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            color VARCHAR(20) DEFAULT '#6366f1',
            icon VARCHAR(50) DEFAULT '📁',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset;";

        $sql3 = "CREATE TABLE IF NOT EXISTS " . self::$table_labels . " (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            submission_id BIGINT(20) UNSIGNED NOT NULL,
            label_name VARCHAR(100) NOT NULL,
            label_color VARCHAR(20) DEFAULT '#6366f1',
            PRIMARY KEY (id),
            KEY submission_id (submission_id)
        ) $charset;";

        $sql4 = "CREATE TABLE IF NOT EXISTS " . self::$table_meta . " (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            submission_id BIGINT(20) UNSIGNED NOT NULL,
            meta_key VARCHAR(255) NOT NULL,
            meta_value LONGTEXT DEFAULT NULL,
            PRIMARY KEY (id),
            KEY submission_id (submission_id),
            KEY meta_key (meta_key)
        ) $charset;";

        dbDelta($sql1);
        dbDelta($sql2);
        dbDelta($sql3);
        dbDelta($sql4);

        self::create_default_folders();
    }

    private static function create_default_folders() {
        global $wpdb;

        $defaults = [
            ['name' => 'مهم', 'color' => '#ef4444', 'icon' => '⭐'],
            ['name' => 'پرداخت‌ها', 'color' => '#10b981', 'icon' => '💳'],
            ['name' => 'پشتیبانی', 'color' => '#f59e0b', 'icon' => '🎧'],
            ['name' => 'فروش', 'color' => '#8b5cf6', 'icon' => '🛒'],
        ];

        foreach ($defaults as $folder) {
            $exists = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM " . self::$table_folders . " WHERE name = %s",
                $folder['name']
            ));

            if (!$exists) {
                $wpdb->insert(self::$table_folders, $folder);
            }
        }
    }

    public static function insert_submission($data) {
        global $wpdb;
        $result = $wpdb->insert(self::$table_submissions, $data);
        return $result ? $wpdb->insert_id : false;
    }

    public static function get_submission($id) {
        global $wpdb;
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM " . self::$table_submissions . " WHERE id = %d",
            $id
        ));
    }

    public static function get_submissions($args = []) {
        global $wpdb;

        $defaults = [
            'per_page' => 20,
            'page' => 1,
            'status' => 'all',
            'folder_id' => 0,
            'search' => '',
            'orderby' => 'created_at',
            'order' => 'DESC',
            'trashed' => 0,
            'archived' => null,
            'starred' => null,
        ];

        $args = wp_parse_args($args, $defaults);
        $where = ['1=1'];
        $values = [];

        $where[] = "is_trashed = %d";
        $values[] = $args['trashed'];

        if ($args['archived'] !== null) {
            $where[] = "is_archived = %d";
            $values[] = $args['archived'];
        }

        if ($args['status'] !== 'all') {
            $where[] = "status = %s";
            $values[] = $args['status'];
        }

        if ($args['folder_id'] > 0) {
            $where[] = "folder_id = %d";
            $values[] = $args['folder_id'];
        }

        if ($args['starred'] !== null) {
            $where[] = "is_starred = %d";
            $values[] = $args['starred'];
        }

        if (!empty($args['search'])) {
            $where[] = "(form_name LIKE %s OR fields_data LIKE %s OR user_ip LIKE %s)";
            $search = '%' . $wpdb->esc_like($args['search']) . '%';
            $values[] = $search;
            $values[] = $search;
            $values[] = $search;
        }

        $where_sql = implode(' AND ', $where);
        $offset = ($args['page'] - 1) * $args['per_page'];

        $query = "SELECT * FROM " . self::$table_submissions . " WHERE {$where_sql} ORDER BY {$args['orderby']} {$args['order']} LIMIT %d OFFSET %d";
        $values[] = $args['per_page'];
        $values[] = $offset;

        return $wpdb->get_results($wpdb->prepare($query, $values));
    }

    public static function count_submissions($args = []) {
        global $wpdb;

        $where = ['is_trashed = %d'];
        $values = [isset($args['trashed']) ? $args['trashed'] : 0];

        if (isset($args['status']) && $args['status'] !== 'all') {
            $where[] = "status = %s";
            $values[] = $args['status'];
        }

        if (isset($args['folder_id']) && $args['folder_id'] > 0) {
            $where[] = "folder_id = %d";
            $values[] = $args['folder_id'];
        }

        if (isset($args['archived'])) {
            $where[] = "is_archived = %d";
            $values[] = $args['archived'];
        }

        if (isset($args['starred'])) {
            $where[] = "is_starred = %d";
            $values[] = $args['starred'];
        }

        $where_sql = implode(' AND ', $where);
        return (int) $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM " . self::$table_submissions . " WHERE {$where_sql}",
            $values
        ));
    }

    public static function update_submission($id, $data) {
        global $wpdb;
        return $wpdb->update(self::$table_submissions, $data, ['id' => $id]);
    }

    public static function trash_submission($id) {
        return self::update_submission($id, ['is_trashed' => 1]);
    }

    public static function restore_submission($id) {
        return self::update_submission($id, ['is_trashed' => 0]);
    }

    public static function delete_submission($id) {
        global $wpdb;
        $wpdb->delete(self::$table_submissions, ['id' => $id]);
        $wpdb->delete(self::$table_labels, ['submission_id' => $id]);
        $wpdb->delete(self::$table_meta, ['submission_id' => $id]);
    }

    public static function empty_trash() {
        global $wpdb;
        $trashed = $wpdb->get_results("SELECT id FROM " . self::$table_submissions . " WHERE is_trashed = 1");
        foreach ($trashed as $item) {
            self::delete_submission($item->id);
        }
    }

    public static function get_stats() {
        global $wpdb;

        $total = self::count_submissions();
        $unread = self::count_submissions(['status' => 'unread']);
        $trashed = self::count_submissions(['trashed' => 1]);
        $starred = self::count_submissions(['starred' => 1]);

        $today = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM " . self::$table_submissions . " WHERE DATE(created_at) = %s AND is_trashed = 0",
            current_time('Y-m-d')
        ));

        $week_start = date('Y-m-d', strtotime('monday this week'));
        $week = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM " . self::$table_submissions . " WHERE created_at >= %s AND is_trashed = 0",
            $week_start
        ));

        $month_start = date('Y-m-01');
        $month = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM " . self::$table_submissions . " WHERE created_at >= %s AND is_trashed = 0",
            $month_start
        ));

        $chart_data = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $count = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM " . self::$table_submissions . " WHERE DATE(created_at) = %s AND is_trashed = 0",
                $date
            ));
            $chart_data[] = ['date' => $date, 'count' => (int)$count];
        }

        $top_forms = $wpdb->get_results(
            "SELECT form_name, COUNT(*) as count FROM " . self::$table_submissions . " WHERE is_trashed = 0 GROUP BY form_name ORDER BY count DESC LIMIT 5"
        );

        return [
            'total' => $total,
            'unread' => $unread,
            'trashed' => $trashed,
            'starred' => $starred,
            'today' => $today,
            'week' => $week,
            'month' => $month,
            'chart_data' => $chart_data,
            'top_forms' => $top_forms,
        ];
    }

    public static function get_folders() {
        global $wpdb;
        $folders = $wpdb->get_results("SELECT * FROM " . self::$table_folders . " ORDER BY id ASC");

        foreach ($folders as &$folder) {
            $folder->count = self::count_submissions(['folder_id' => $folder->id]);
        }

        return $folders;
    }

    public static function add_folder($data) {
        global $wpdb;
        $result = $wpdb->insert(self::$table_folders, [
            'name' => sanitize_text_field($data['name']),
            'color' => sanitize_hex_color($data['color']) ?: '#6366f1',
            'icon' => sanitize_text_field($data['icon'] ?? '📁'),
        ]);
        return $result ? $wpdb->insert_id : false;
    }

    public static function delete_folder($id) {
        global $wpdb;
        $wpdb->update(self::$table_submissions, ['folder_id' => 0], ['folder_id' => $id]);
        $wpdb->delete(self::$table_folders, ['id' => $id]);
    }

    public static function get_labels($submission_id) {
        global $wpdb;
        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM " . self::$table_labels . " WHERE submission_id = %d",
            $submission_id
        ));
    }

    public static function add_label($submission_id, $name, $color = '#6366f1') {
        global $wpdb;
        $wpdb->insert(self::$table_labels, [
            'submission_id' => $submission_id,
            'label_name' => $name,
            'label_color' => $color,
        ]);
    }

    public static function remove_label($id) {
        global $wpdb;
        $wpdb->delete(self::$table_labels, ['id' => $id]);
    }

    public static function get_all_for_export($args = []) {
        global $wpdb;
        $where = ['is_trashed = 0'];
        $values = [];

        if (!empty($args['folder_id'])) {
            $where[] = "folder_id = %d";
            $values[] = $args['folder_id'];
        }

        if (!empty($args['date_from'])) {
            $where[] = "created_at >= %s";
            $values[] = $args['date_from'] . ' 00:00:00';
        }

        if (!empty($args['date_to'])) {
            $where[] = "created_at <= %s";
            $values[] = $args['date_to'] . ' 23:59:59';
        }

        $where_sql = implode(' AND ', $where);
        $query = "SELECT * FROM " . self::$table_submissions . " WHERE {$where_sql} ORDER BY created_at DESC";

        if (!empty($values)) {
            return $wpdb->get_results($wpdb->prepare($query, $values));
        }
        return $wpdb->get_results($query);
    }
}

Database::init();
