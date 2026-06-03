<?php
if (!defined('ABSPATH')) exit;
use Form_Man\Includes\Jalali;
use Form_Man\Includes\Database;

$folders = Database::get_folders();
?>

<div class="fm-dashboard wrap">
    <div class="fm-page-header">
        <div class="fm-header-left">
            <h1 class="fm-page-title">📁 مدیریت پوشه‌ها</h1>
            <p class="fm-page-subtitle">سازماندهی پیام‌ها در پوشه‌های مختلف</p>
        </div>
        <div class="fm-header-right">
            <button class="fm-btn fm-btn-primary" id="fm-new-folder-btn">➕ پوشه جدید</button>
        </div>
    </div>

    <div class="fm-folders-grid">
        <div class="fm-folder-card fm-folder-default">
            <div class="fm-folder-card-icon" style="background: #eef2ff;"><span>📥</span></div>
            <div class="fm-folder-card-info">
                <h3>همه پیام‌ها</h3>
                <span class="fm-folder-card-count">پوشه پیش‌فرض</span>
            </div>
            <div class="fm-folder-card-actions"><span class="fm-badge fm-badge-info fm-badge-xs">پیش‌فرض</span></div>
        </div>

        <?php if (!empty($folders)) : foreach ($folders as $folder) : ?>
            <div class="fm-folder-card" data-id="<?php echo $folder->id; ?>">
                <div class="fm-folder-card-icon" style="background: <?php echo esc_attr($folder->color); ?>20;">
                    <span><?php echo esc_html($folder->icon ?: '📁'); ?></span>
                </div>
                <div class="fm-folder-card-info">
                    <h3><?php echo esc_html($folder->name); ?></h3>
                    <span class="fm-folder-card-count"><?php echo Jalali::to_persian_digits($folder->count ?? 0); ?> پیام</span>
                </div>
                <div class="fm-folder-card-actions">
                    <a href="<?php echo admin_url('admin.php?page=form-man-submissions&folder=' . $folder->id); ?>" class="fm-btn-icon" title="مشاهده">👁️</a>
                    <button class="fm-btn-icon fm-delete-folder-btn" data-id="<?php echo $folder->id; ?>" title="حذف">🗑️</button>
                </div>
            </div>
        <?php endforeach; endif; ?>

        <div class="fm-folder-card fm-folder-add-card" id="fm-add-folder-card">
            <div class="fm-folder-card-icon" style="background: #f3f4f6;"><span>➕</span></div>
            <div class="fm-folder-card-info">
                <h3 style="color: var(--fm-text-light);">افزودن پوشه جدید</h3>
                <span class="fm-folder-card-count">کلیک کنید</span>
            </div>
        </div>
    </div>
</div>

<div class="fm-modal" id="fm-folder-modal" style="display:none;">
    <div class="fm-modal-backdrop"></div>
    <div class="fm-modal-content fm-modal-sm">
        <div class="fm-modal-header">
            <h3>➕ پوشه جدید</h3>
            <button class="fm-modal-close fm-close-folder-modal">✕</button>
        </div>
        <div class="fm-modal-body">
            <div class="fm-form-group">
                <label>نام پوشه</label>
                <input type="text" id="fm-folder-name" class="fm-input" placeholder="مثلاً: مشتریان VIP">
            </div>
            <div class="fm-form-group">
                <label>آیکون (ایموجی)</label>
                <input type="text" id="fm-folder-icon" class="fm-input" placeholder="📁" value="📁" maxlength="4">
            </div>
            <div class="fm-form-group">
                <label>رنگ</label>
                <input type="color" id="fm-folder-color" class="fm-color-input" value="#6366f1">
            </div>
        </div>
        <div class="fm-modal-footer">
            <button class="fm-btn fm-btn-outline fm-close-folder-modal">انصراف</button>
            <button class="fm-btn fm-btn-primary" id="fm-save-folder">💾 ذخیره</button>
        </div>
    </div>
</div>
