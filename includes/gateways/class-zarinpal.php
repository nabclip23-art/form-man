<?php
namespace Form_Man\Includes\Gateways;

if (!defined('ABSPATH')) exit;

/**
 * 💳 درگاه پرداخت زرین‌پال
 */
class ZarinPal {

    private $merchant_id;
    private $sandbox = false;
    private $api_url = 'https://payment.zarinpal.com/pg/v4/payment/';

    public function __construct() {
        $this->merchant_id = get_option('fm_zarinpal_merchant_id', '');
        $this->sandbox = get_option('fm_zarinpal_sandbox', false);

        if ($this->sandbox) {
            $this->api_url = 'https://sandbox.zarinpal.com/pg/v4/payment/';
        }
    }

    public function get_name() {
        return 'زرین‌پال';
    }

    public function get_icon() {
        return '💳';
    }

    /**
     * ارسال درخواست پرداخت
     */
    public function request($args) {
        if (empty($this->merchant_id)) {
            return [
                'success' => false,
                'message' => 'شناسه پذیرنده زرین‌پال تنظیم نشده است.',
            ];
        }

        $data = [
            'merchant_id' => $this->merchant_id,
            'amount' => (int) $args['amount'],
            'description' => $args['description'],
            'callback_url' => $args['callback_url'],
            'metadata' => [
                'mobile' => $args['mobile'] ?? '',
                'email' => $args['email'] ?? '',
            ],
        ];

        $response = wp_remote_post($this->api_url . 'request.json', [
            'headers' => ['Content-Type' => 'application/json'],
            'body' => wp_json_encode($data),
            'timeout' => 30,
        ]);

        if (is_wp_error($response)) {
            return [
                'success' => false,
                'message' => 'خطا در ارتباط با زرین‌پال: ' . $response->get_error_message(),
            ];
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);

        if (isset($body['data']) && $body['data']['code'] == 100) {
            $authority = $body['data']['authority'];
            $redirect_url = 'https://payment.zarinpal.com/pg/StartPay/' . $authority;

            if ($this->sandbox) {
                $redirect_url = 'https://sandbox.zarinpal.com/pg/StartPay/' . $authority;
            }

            return [
                'success' => true,
                'authority' => $authority,
                'redirect_url' => $redirect_url,
            ];
        }

        $error_message = 'خطای ناشناخته از زرین‌پال';
        if (isset($body['errors'])) {
            $error_message = $body['errors']['message'] ?? $error_message;
        }

        return [
            'success' => false,
            'message' => $error_message,
        ];
    }

    /**
     * تایید پرداخت
     */
    public function verify($params, $submission_id) {
        $authority = sanitize_text_field($params['Authority'] ?? '');
        $status = sanitize_text_field($params['Status'] ?? '');

        if ($status !== 'OK') {
            return [
                'success' => false,
                'message' => 'پرداخت توسط کاربر لغو شد.',
            ];
        }

        // گرفتن مبلغ از دیتابیس
        $submission = \Form_Man\Includes\Database::get_submission($submission_id);
        if (!$submission) {
            return [
                'success' => false,
                'message' => 'تراکنش یافت نشد.',
            ];
        }

        $data = [
            'merchant_id' => $this->merchant_id,
            'authority' => $authority,
            'amount' => (int) $submission->payment_amount,
        ];

        $response = wp_remote_post($this->api_url . 'verify.json', [
            'headers' => ['Content-Type' => 'application/json'],
            'body' => wp_json_encode($data),
            'timeout' => 30,
        ]);

        if (is_wp_error($response)) {
            return [
                'success' => false,
                'message' => 'خطا در تایید پرداخت: ' . $response->get_error_message(),
            ];
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);

        if (isset($body['data']) && in_array($body['data']['code'], [100, 101])) {
            return [
                'success' => true,
                'ref_id' => $body['data']['ref_id'] ?? '',
                'message' => 'پرداخت با موفقیت انجام شد.',
            ];
        }

        return [
            'success' => false,
            'message' => $body['errors']['message'] ?? 'خطا در تایید پرداخت',
        ];
    }
}
