<?php
namespace Form_Man\Includes;

if (!defined('ABSPATH')) exit;

/**
 * 💳 سیستم مدیریت درگاه‌های پرداخت
 */
class Payments {

    private static $gateways = [];

    public static function init() {
        // ثبت درگاه‌ها
        self::register_gateways();

        // AJAX برای پرداخت
        add_action('wp_ajax_fm_init_payment', [__CLASS__, 'init_payment']);
        add_action('wp_ajax_nopriv_fm_init_payment', [__CLASS__, 'init_payment']);

        // Callback درگاه‌ها
        add_action('wp_ajax_fm_payment_callback', [__CLASS__, 'payment_callback']);
        add_action('wp_ajax_nopriv_fm_payment_callback', [__CLASS__, 'payment_callback']);
        add_action('template_redirect', [__CLASS__, 'handle_callback_url']);
    }

    private static function register_gateways() {
        require_once FORM_MAN_PATH . 'includes/gateways/class-zarinpal.php';

        self::$gateways = [
            'zarinpal' => new Gateways\ZarinPal(),
            // درگاه‌های دیگر در آینده اضافه می‌شوند
        ];
    }

    public static function get_gateways() {
        return self::$gateways;
    }

    /**
     * شروع فرآیند پرداخت
     */
    public static function init_payment() {
        check_ajax_referer('fm_payment_nonce', 'nonce');

        $gateway_id = sanitize_text_field($_POST['gateway']);
        $amount = (float) $_POST['amount'];
        $submission_id = (int) $_POST['submission_id'];
        $description = sanitize_text_field($_POST['description'] ?? 'پرداخت فرم');

        if (!isset(self::$gateways[$gateway_id])) {
            wp_send_json_error(['message' => '❌ درگاه پرداخت نامعتبر است.']);
        }

        if ($amount <= 0) {
            wp_send_json_error(['message' => '❌ مبلغ پرداخت نامعتبر است.']);
        }

        $gateway = self::$gateways[$gateway_id];

        // ذخیره اطلاعات پرداخت
        Database::update_submission($submission_id, [
            'payment_status' => 'pending',
            'payment_amount' => $amount,
        ]);

        // ارسال درخواست به درگاه
        $result = $gateway->request([
            'amount' => $amount,
            'description' => $description,
            'callback_url' => add_query_arg([
                'fm_callback' => '1',
                'gateway' => $gateway_id,
                'submission_id' => $submission_id,
            ], home_url('/')),
            'submission_id' => $submission_id,
            'mobile' => sanitize_text_field($_POST['mobile'] ?? ''),
            'email' => sanitize_email($_POST['email'] ?? ''),
        ]);

        if ($result['success']) {
            wp_send_json_success([
                'redirect_url' => $result['redirect_url'],
                'message' => '✅ در حال انتقال به درگاه پرداخت...',
            ]);
        } else {
            wp_send_json_error(['message' => $result['message']]);
        }
    }

    /**
     * مدیریت Callback از درگاه
     */
    public static function handle_callback_url() {
        if (!isset($_GET['fm_callback'])) return;

        $gateway_id = sanitize_text_field($_GET['gateway'] ?? '');
        $submission_id = (int) ($_GET['submission_id'] ?? 0);

        if (!isset(self::$gateways[$gateway_id]) || !$submission_id) {
            wp_die('درگاه پرداخت نامعتبر است.');
        }

        $gateway = self::$gateways[$gateway_id];
        $result = $gateway->verify($_GET, $submission_id);

        if ($result['success']) {
            Database::update_submission($submission_id, [
                'payment_status' => 'paid',
                'payment_ref' => $result['ref_id'],
            ]);

            // ریدایرکت به صفحه موفقیت
            $success_url = apply_filters('fm_payment_success_url', home_url('/?fm_payment=success'), $submission_id);
            wp_redirect($success_url);
            exit;
        } else {
            Database::update_submission($submission_id, [
                'payment_status' => 'failed',
            ]);

            $failed_url = apply_filters('fm_payment_failed_url', home_url('/?fm_payment=failed'), $submission_id);
            wp_redirect($failed_url);
            exit;
        }
    }
}

Payments::init();
