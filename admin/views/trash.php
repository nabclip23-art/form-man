<?php
if (!defined('ABSPATH')) exit;
use Form_Man\Includes\Jalali;
?>

<div class="fm-dashboard wrap">
    <div class="fm-page-header">
        <div class="fm-header-left">
            <h1 class="fm-page-title">🗑️ سطل بازیافت</h1>
            <p class="fm-page-subtitle">پیام‌های حذف شده (قابل بازیابی تا ۳۰ روز)</p>
        </div>
        <div class="fm-header-right">
            <?php if (!empty($items)) : ?>
                <button class="fm-btn fm-btn-danger fm-btn-sm" id="fm-empty-trash-btn">
                    🗑️ خالی کردن سطل بازیافت
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Info Banner -->
    <?php if (!empty($items)) : ?>
    <div class="fm-info-banner fm-info-warning">
        <span class="fm-info-icon">⚠️</span>
        <span>پیام‌های این بخش پس از ۳۰ روز به صورت خودکار حذف می‌شوند. برای بازیابی، روی دکمه "↩️ بازیابی" کلیک کنید.</span>
    </div>
    <?php endif; ?>

    <div class="fm-card">
        <div class="fm-card-body fm-card-body-no-padding">
            <?php if (empty($items)) : ?>
                <div class="fm-empty-state">
                    <span class="fm-empty-icon">✅</span>
                    <p>سطل بازیافت خالی است.</p>
                    <a href="<?php echo admin_url('admin.php?page=form-man-submissions'); ?>" class="fm-btn fm-btn-outline fm-btn-sm">بازگشت به پیام‌ها</a>
                </div>
            <?php else : ?>
                <div class="fm-table-wrap">
                    <table class="fm-table">
                        <thead>
                            <tr>
                                <th>فرم</th>
                                <th>تاریخ حذف</th>
                                <th>IP کاربر</th>
                                <th>پیش‌نمایش</th>
                                <th style="width:180px;">عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item) :
                                $fields = json_decode($item->fields_data, true);
                                $preview = '';
                                if (is_array($fields) && !empty($fields)) {
                                    $first_val = reset($fields);
                                    $val = is_array($first_val) ? implode(', ', $first_val) : $first_val;
                                    $preview = esc_html(mb_substr($val, 0, 60));
                                }
                            ?>
                            <tr data-id="<?php echo $item->id; ?>">
                                <td><strong><?php echo esc_html($item->form_name); ?></strong></td>
                                <td>
                                    <span class="fm-time-ago"><?php echo Jalali::time_ago($item->updated_at); ?></span>
                                    <br>
                                    <small class="fm-date-full"><?php echo Jalali::to_jalali($item->updated_at, 'Y/m/d H:i'); ?></small>
                                </td>
                                <td><code class="fm-ip-code"><?php echo esc_html($item->user_ip ?: '-'); ?></code></td>
                                <td><span class="fm-preview-chip"><?php echo $preview ?: '-'; ?></span></td>
                                <td>
                                    <div class="fm-actions">
                                        <button class="fm-btn fm-btn-success fm-btn-xs fm-restore-btn" data-id="<?php echo $item->id; ?>">
                                            ↩️ بازیابی
                                        </button>
                                        <button class="fm-btn fm-btn-danger fm-btn-xs fm-delete-btn" data-id="<?php echo $item->id; ?>">
                                            ✕ حذف دائمی
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="fm-trash-summary">
                    <span>📊 مجموع <?php echo Jalali::to_persian_digits($total); ?> پیام در سطل بازیافت</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
