<?php
namespace Form_Man\Includes;

if (!defined('ABSPATH')) exit;

class Integrations {

    public static function init() {
        add_action('form_man_after_submit', [__CLASS__, 'process_integrations'], 10, 3);
    }

    public static function process_integrations($submission_id, $form_name, $fields) {
        self::maybe_send_email($submission_id, $form_name, $fields);
        self::maybe_send_telegram($submission_id, $form_name, $fields);
        self::maybe_send_bale($submission_id, $form_name, $fields);
        self::maybe_send_eitaa($submission_id, $form_name, $fields);
        self::maybe_send_discord($submission_id, $form_name, $fields);
        self::maybe_send_slack($submission_id, $form_name, $fields);
        self::maybe_send_google_sheets($submission_id, $form_name, $fields);
        self::maybe_send_webhook($submission_id, $form_name, $fields);
    }

    private static function build_message($form_name, $fields, $format = 'text') {
        $ip = self::get_user_ip();
        $date = current_time('Y-m-d H:i');

        if ($format === 'html') {
            $msg = "<h2>📬 پیام جدید</h2>";
            $msg .= "<p><strong>فرم:</strong> {$form_name}</p>";
            $msg .= "<p><strong>تاریخ:</strong> {$date}</p>";
            $msg .= "<p><strong>IP:</strong> {$ip}</p>";
            $msg .= "<hr><h3>اطلاعات:</h3><ul>";
            $i = 1;
            foreach ($fields as $value) {
                $display = is_array($value) ? implode(', ', $value) : $value;
                $msg .= "<li><strong>فیلد {$i}:</strong> " . esc_html($display) . "</li>";
                $i++;
            }
            $msg .= "</ul>";
            return $msg;
        }

        $msg = "📬 پیام جدید\n\n";
        $msg .= "📋 فرم: {$form_name}\n";
        $msg .= "📅 تاریخ: {$date}\n";
        $msg .= "🌐 IP: {$ip}\n\n";
        $msg .= "📝 اطلاعات:\n";
        $i = 1;
        foreach ($fields as $value) {
            $display = is_array($value) ? implode(', ', $value) : $value;
            $msg .= "• فیلد {$i}: {$display}\n";
            $i++;
        }
        return $msg;
    }

    private static function maybe_send_email($submission_id, $form_name, $fields) {
        if (!get_option('fm_enable_email_notif', 1)) return;

        $admin_email = get_option('fm_admin_email', get_option('admin_email'));
        $subject = "📬 پیام جدید: {$form_name}";
        $body = self::build_message($form_name, $fields, 'html');

        wp_mail($admin_email, $subject, $body, ['Content-Type: text/html; charset=UTF-8']);
    }

    private static function maybe_send_telegram($submission_id, $form_name, $fields) {
        $token = get_option('fm_telegram_token', '');
        $chat_id = get_option('fm_telegram_chat_id', '');

        if (empty($token) || empty($chat_id)) return;

        $message = self::build_message($form_name, $fields);

        wp_remote_post("https://api.telegram.org/bot{$token}/sendMessage", [
            'body' => [
                'chat_id' => $chat_id,
                'text' => $message,
                'parse_mode' => 'HTML',
            ],
            'timeout' => 15,
        ]);
    }

    private static function maybe_send_bale($submission_id, $form_name, $fields) {
        $token = get_option('fm_bale_token', '');
        $chat_id = get_option('fm_bale_chat_id', '');

        if (empty($token) || empty($chat_id)) return;

        $message = self::build_message($form_name, $fields);

        wp_remote_post("https://tapi.bale.ai/bot{$token}/sendMessage", [
            'body' => [
                'chat_id' => $chat_id,
                'text' => $message,
            ],
            'timeout' => 15,
        ]);
    }

    private static function maybe_send_eitaa($submission_id, $form_name, $fields) {
        $token = get_option('fm_eitaa_token', '');
        $chat_id = get_option('fm_eitaa_chat_id', '');

        if (empty($token) || empty($chat_id)) return;

        $message = self::build_message($form_name, $fields);

        wp_remote_post("https://eitaayar.ir/api/{$token}/sendMessage", [
            'body' => [
                'chat_id' => $chat_id,
                'text' => $message,
            ],
            'timeout' => 15,
        ]);
    }

    private static function maybe_send_discord($submission_id, $form_name, $fields) {
        $webhook_url = get_option('fm_discord_webhook', '');
        if (empty($webhook_url)) return;

        $field_text = '';
        $i = 1;
        foreach ($fields as $value) {
            $display = is_array($value) ? implode(', ', $value) : $value;
            $field_text .= "**فیلد {$i}:** {$display}\n";
            $i++;
        }

        wp_remote_post($webhook_url, [
            'body' => wp_json_encode([
                'embeds' => [[
                    'title' => '📬 پیام جدید: ' . $form_name,
                    'description' => $field_text,
                    'color' => 6519025,
                    'footer' => ['text' => 'IP: ' . self::get_user_ip()],
                    'timestamp' => gmdate('c'),
                ]],
            ]),
            'headers' => ['Content-Type' => 'application/json'],
            'timeout' => 15,
        ]);
    }

    private static function maybe_send_slack($submission_id, $form_name, $fields) {
        $webhook_url = get_option('fm_slack_webhook', '');
        if (empty($webhook_url)) return;

        $field_text = '';
        $i = 1;
        foreach ($fields as $value) {
            $display = is_array($value) ? implode(', ', $value) : $value;
            $field_text .= "• *فیلد {$i}:* {$display}\n";
            $i++;
        }

        wp_remote_post($webhook_url, [
            'body' => wp_json_encode([
                'text' => "📬 پیام جدید: {$form_name}\n\n{$field_text}\n🌐 IP: " . self::get_user_ip(),
            ]),
            'headers' => ['Content-Type' => 'application/json'],
            'timeout' => 15,
        ]);
    }

    private static function maybe_send_google_sheets($submission_id, $form_name, $fields) {
        $webhook_url = get_option('fm_google_sheets_url', '');
        if (empty($webhook_url)) return;

        $data = [
            'form_name' => $form_name,
            'date' => current_time('Y-m-d H:i:s'),
            'ip' => self::get_user_ip(),
        ];

        $i = 1;
        foreach ($fields as $value) {
            $data['field_' . $i] = is_array($value) ? implode(', ', $value) : $value;
            $i++;
        }

        wp_remote_post($webhook_url, [
            'body' => wp_json_encode($data),
            'headers' => ['Content-Type' => 'application/json'],
            'timeout' => 15,
        ]);
    }

    private static function maybe_send_webhook($submission_id, $form_name, $fields) {
        $webhook_url = get_option('fm_webhook_url', '');
        if (empty($webhook_url)) return;

        wp_remote_post($webhook_url, [
            'body' => wp_json_encode([
                'event' => 'form_submitted',
                'form_name' => $form_name,
                'submission_id' => $submission_id,
                'fields' => $fields,
                'meta' => [
                    'ip' => self::get_user_ip(),
                    'timestamp' => current_time('mysql'),
                    'site_url' => home_url(),
                ],
            ]),
            'headers' => ['Content-Type' => 'application/json'],
            'timeout' => 15,
        ]);
    }

    private static function get_user_ip() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) return sanitize_text_field($_SERVER['HTTP_CLIENT_IP']);
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return sanitize_text_field($_SERVER['HTTP_X_FORWARDED_FOR']);
        if (!empty($_SERVER['REMOTE_ADDR'])) return sanitize_text_field($_SERVER['REMOTE_ADDR']);
        return '';
    }
}

Integrations::init();
