<?php
if (!defined('ABSPATH')) exit;

if (isset($_POST['fm_save_settings']) && wp_verify_nonce($_POST['_wpnonce'], 'fm_settings_nonce')) {
    $options = [
        'fm_admin_email' => 'sanitize_email',
        'fm_enable_email_notif' => 'intval',
        'fm_telegram_token' => 'sanitize_text_field',
        'fm_telegram_chat_id' => 'sanitize_text_field',
        'fm_bale_token' => 'sanitize_text_field',
        'fm_bale_chat_id' => 'sanitize_text_field',
        'fm_eitaa_token' => 'sanitize_text_field',
        'fm_eitaa_chat_id' => 'sanitize_text_field',
        'fm_discord_webhook' => 'esc_url_raw',
        'fm_slack_webhook' => 'esc_url_raw',
        'fm_google_sheets_url' => 'esc_url_raw',
        'fm_webhook_url' => 'esc_url_raw',
        'fm_zarinpal_merchant_id' => 'sanitize_text_field',
        'fm_zarinpal_sandbox' => 'intval',
    ];

    foreach ($options as $key => $sanitize) {
        if (isset($_POST[$key])) {
            $value = $_POST[$key];
            if ($sanitize === 'intval' && is_array($value)) {
                $value = !empty($value) ? 1 : 0;
            }
            update_option($key, $sanitize($value));
        } else {
            if (strpos($key, 'enable') !== false || strpos($key, 'sandbox') !== false) {
                update_option($key, 0);
            }
        }
    }

    echo '<div class="notice notice-success is-dismissible"><p>✅ تنظیمات ذخیره شد.</p></div>';
}

$opts = [];
$keys = ['fm_admin_email', 'fm_enable_email_notif', 'fm_telegram_token', 'fm_telegram_chat_id',
         'fm_bale_token', 'fm_bale_chat_id', 'fm_eitaa_token', 'fm_eitaa_chat_id',
         'fm_discord_webhook', 'fm_slack_webhook', 'fm_google_sheets_url', 'fm_webhook_url',
         'fm_zarinpal_merchant_id', 'fm_zarinpal_sandbox'];
foreach ($keys as $k) {
    $opts[$k] = get_option($k, '');
}
if (empty($opts['fm_admin_email'])) $opts['fm_admin_email'] = get_option('admin_email');
?>

<div class="fm-dashboard wrap">
    <div class="fm-page-header">
        <div class="fm-header-left">
            <h1 class="fm-page-title">⚙️ تنظیمات فرم من</h1>
            <p class="fm-page-subtitle">پیکربندی پلاگین و اتصال به سرویس‌های خارجی</p>
        </div>
    </div>

    <form method="post" class="fm-settings-form">
        <?php wp_nonce_field('fm_settings_nonce'); ?>

        <div class="fm-card">
            <div class="fm-card-header"><h2>🔔 اطلاع‌رسانی ایمیلی</h2></div>
            <div class="fm-card-body">
                <div class="fm-settings-row">
                    <div class="fm-setting-label"><strong>ایمیل دریافت نوتیفیکیشن</strong><p>ایمیلی که پیام‌ها به آن ارسال می‌شود</p></div>
                    <div class="fm-setting-input"><input type="email" name="fm_admin_email" class="fm-input" value="<?php echo esc_attr($opts['fm_admin_email']); ?>"></div>
                </div>
                <div class="fm-settings-row">
                    <div class="fm-setting-label"><strong>فعال‌سازی اطلاع‌رسانی</strong><p>ارسال ایمیل با هر پیام جدید</p></div>
                    <div class="fm-setting-input"><label class="fm-switch"><input type="checkbox" name="fm_enable_email_notif" value="1" <?php checked($opts['fm_enable_email_notif']); ?>><span class="fm-switch-slider"></span></label></div>
                </div>
            </div>
        </div>

        <div class="fm-card">
            <div class="fm-card-header"><h2>🇮🇷 پیامرسان‌های ایرانی</h2></div>
            <div class="fm-card-body">
                <div class="fm-settings-section">
                    <h3 class="fm-settings-section-title">🟢 بله (Bale)</h3>
                    <div class="fm-settings-row">
                        <div class="fm-setting-label"><strong>توکن ربات</strong><p>از <a href="https://bale.ai/botfather" target="_blank">BotFather بله</a></p></div>
                        <div class="fm-setting-input"><input type="text" name="fm_bale_token" class="fm-input" value="<?php echo esc_attr($opts['fm_bale_token']); ?>" placeholder="توکن ربات بله" dir="ltr"></div>
                    </div>
                    <div class="fm-settings-row">
                        <div class="fm-setting-label"><strong>Chat ID</strong></div>
                        <div class="fm-setting-input"><input type="text" name="fm_bale_chat_id" class="fm-input" value="<?php echo esc_attr($opts['fm_bale_chat_id']); ?>" dir="ltr"></div>
                    </div>
                </div>
                <div class="fm-settings-section">
                    <h3 class="fm-settings-section-title">🟡 ایتا (Eitaa)</h3>
                    <div class="fm-settings-row">
                        <div class="fm-setting-label"><strong>توکن ربات</strong><p>از <a href="https://eitaayar.ir" target="_blank">ایتا‌یار</a></p></div>
                        <div class="fm-setting-input"><input type="text" name="fm_eitaa_token" class="fm-input" value="<?php echo esc_attr($opts['fm_eitaa_token']); ?>" dir="ltr"></div>
                    </div>
                    <div class="fm-settings-row">
                        <div class="fm-setting-label"><strong>Chat ID</strong></div>
                        <div class="fm-setting-input"><input type="text" name="fm_eitaa_chat_id" class="fm-input" value="<?php echo esc_attr($opts['fm_eitaa_chat_id']); ?>" dir="ltr"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="fm-card">
            <div class="fm-card-header"><h2>🌍 پیامرسان‌های خارجی</h2></div>
            <div class="fm-card-body">
                <div class="fm-settings-section">
                    <h3 class="fm-settings-section-title">🤖 تلگرام</h3>
                    <div class="fm-settings-row">
                        <div class="fm-setting-label"><strong>توکن ربات</strong><p>از <a href="https://t.me/BotFather" target="_blank">@BotFather</a></p></div>
                        <div class="fm-setting-input"><input type="text" name="fm_telegram_token" class="fm-input" value="<?php echo esc_attr($opts['fm_telegram_token']); ?>" dir="ltr"></div>
                    </div>
                    <div class="fm-settings-row">
                        <div class="fm-setting-label"><strong>Chat ID</strong></div>
                        <div class="fm-setting-input"><input type="text" name="fm_telegram_chat_id" class="fm-input" value="<?php echo esc_attr($opts['fm_telegram_chat_id']); ?>" dir="ltr"></div>
                    </div>
                </div>
                <div class="fm-settings-section">
                    <h3 class="fm-settings-section-title">🎮 Discord</h3>
                    <div class="fm-settings-row">
                        <div class="fm-setting-label"><strong>Webhook URL</strong></div>
                        <div class="fm-setting-input"><input type="url" name="fm_discord_webhook" class="fm-input" value="<?php echo esc_attr($opts['fm_discord_webhook']); ?>" dir="ltr"></div>
                    </div>
                </div>
                <div class="fm-settings-section">
                    <h3 class="fm-settings-section-title">💬 Slack</h3>
                    <div class="fm-settings-row">
                        <div class="fm-setting-label"><strong>Webhook URL</strong></div>
                        <div class="fm-setting-input"><input type="url" name="fm_slack_webhook" class="fm-input" value="<?php echo esc_attr($opts['fm_slack_webhook']); ?>" dir="ltr"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="fm-card">
            <div class="fm-card-header"><h2>📊 پلتفرم‌های خارجی و اتوماسیون</h2></div>
            <div class="fm-card-body">
                <div class="fm-settings-section">
                    <h3 class="fm-settings-section-title">📈 Google Sheets</h3>
                    <div class="fm-info-banner fm-info-info">
                        <span class="fm-info-icon">ℹ️</span>
                        <span>از <a href="https://sheet.best" target="_blank">Sheet.best</a> یا Google Apps Script Webhook استفاده کنید.</span>
                    </div>
                    <div class="fm-settings-row">
                        <div class="fm-setting-label"><strong>Webhook URL</strong></div>
                        <div class="fm-setting-input"><input type="url" name="fm_google_sheets_url" class="fm-input" value="<?php echo esc_attr($opts['fm_google_sheets_url']); ?>" dir="ltr"></div>
                    </div>
                </div>
                <div class="fm-settings-section">
                    <h3 class="fm-settings-section-title">⚡ Webhook عمومی (Zapier, Make, n8n)</h3>
                    <div class="fm-settings-row">
                        <div class="fm-setting-label"><strong>Webhook URL</strong><p>ارسال داده‌ها به هر سرویس</p></div>
                        <div class="fm-setting-input"><input type="url" name="fm_webhook_url" class="fm-input" value="<?php echo esc_attr($opts['fm_webhook_url']); ?>" dir="ltr"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="fm-card">
            <div class="fm-card-header"><h2>💳 درگاه‌های پرداخت</h2></div>
            <div class="fm-card-body">
                <div class="fm-settings-section">
                    <h3 class="fm-settings-section-title">🏦 زرین‌پال</h3>
                    <div class="fm-settings-row">
                        <div class="fm-setting-label"><strong>شناسه پذیرنده</strong></div>
                        <div class="fm-setting-input"><input type="text" name="fm_zarinpal_merchant_id" class="fm-input" value="<?php echo esc_attr($opts['fm_zarinpal_merchant_id']); ?>" dir="ltr"></div>
                    </div>
                    <div class="fm-settings-row">
                        <div class="fm-setting-label"><strong>حالت آزمایشی (Sandbox)</strong></div>
                        <div class="fm-setting-input"><label class="fm-switch"><input type="checkbox" name="fm_zarinpal_sandbox" value="1" <?php checked($opts['fm_zarinpal_sandbox']); ?>><span class="fm-switch-slider"></span></label></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="fm-settings-submit">
            <button type="submit" name="fm_save_settings" class="fm-btn fm-btn-primary fm-btn-lg">💾 ذخیره تنظیمات</button>
        </div>
    </form>
</div>

<style>
.fm-info-banner { display: flex; align-items: center; gap: 12px; padding: 14px 18px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }
.fm-info-icon { font-size: 20px; flex-shrink: 0; }
.fm-info-info { background: #dbeafe; border: 1px solid #93c5fd; color: #1e40af; }
.fm-settings-section { padding-bottom: 20px; margin-bottom: 20px; border-bottom: 1px solid var(--fm-border); }
.fm-settings-section:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
.fm-settings-section-title { font-size: 14px; font-weight: 700; margin: 0 0 16px; }
</style>
