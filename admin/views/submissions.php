<?php
if (!defined('ABSPATH')) exit;
use Form_Man\Includes\Jalali;

$page_title = isset($page_title) ? $page_title : '📥 پیام‌ها';
$current_folder = isset($_GET['folder']) ? (int) $_GET['folder'] : 0;
$current_status = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : 'all';
$current_search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
$current_page = isset($_GET['paged']) ? max(1, (int) $_GET['paged']) : 1;
$per_page = 20;
$total_pages = $per_page > 0 ? ceil($total / $per_page) : 1;
?>

<div class="fm-dashboard wrap">
    <div class="fm-page-header">
        <div class="fm-header-left">
            <h1 class="fm-page-title"><?php echo esc_html($page_title); ?></h1>
            <p class="fm-page-subtitle">مدیریت و مشاهده پیام‌های دریافتی</p>
        </div>
        <div class="fm-header-right">
            <span class="fm-badge fm-badge-lg"><?php echo Jalali::to_persian_digits($total); ?> پیام</span>
        </div>
    </div>

    <div class="fm-submissions-layout">
        <!-- Sidebar: Folders -->
        <div class="fm-sidebar">
            <div class="fm-sidebar-card">
                <h3 class="fm-sidebar-title">📁 پوشه‌ها</h3>
                <ul class="fm-folder-list">
                    <li class="<?php echo $current_folder === 0 && empty($current_status) ? 'fm-active' : ''; ?>">
                        <a href="<?php echo admin_url('admin.php?page=form-man-submissions'); ?>">
                            <span class="fm-folder-icon">📥</span>
                            <span class="fm-folder-name">همه پیام‌ها</span>
                            <span class="fm-folder-count"><?php echo Jalali::to_persian_digits($total); ?></span>
                        </a>
                    </li>
                    <?php if (!empty($folders)) : foreach ($folders as $folder) : ?>
                    <li class="<?php echo $current_folder === (int)$folder->id ? 'fm-active' : ''; ?>">
                        <a href="<?php echo admin_url('admin.php?page=form-man-submissions&folder=' . $folder->id); ?>">
                            <span class="fm-folder-icon"><?php echo esc_html($folder->icon); ?></span>
                            <span class="fm-folder-name"><?php echo esc_html($folder->name); ?></span>
                            <span class="fm-folder-count"><?php echo Jalali::to_persian_digits($folder->count); ?></span>
                        </a>
                    </li>
                    <?php endforeach; endif; ?>
                </ul>
                <button class="fm-btn fm-btn-outline fm-btn-sm fm-btn-block" id="fm-add-folder-btn">
                    ➕ پوشه جدید
                </button>

                <hr class="fm-sidebar-divider">

                <ul class="fm-folder-list">
                    <li>
                        <a href="<?php echo admin_url('admin.php?page=form-man-starred'); ?>">
                            <span class="fm-folder-icon">⭐</span>
                            <span class="fm-folder-name">ستاره‌دار</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo admin_url('admin.php?page=form-man-archive'); ?>">
                            <span class="fm-folder-icon">📦</span>
                            <span class="fm-folder-name">بایگانی</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo admin_url('admin.php?page=form-man-trash'); ?>">
                            <span class="fm-folder-icon">🗑️</span>
                            <span class="fm-folder-name">سطل بازیافت</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="fm-main-content">
            <!-- Search & Filters -->
            <div class="fm-filters-bar">
                <form method="get" class="fm-search-form">
                    <input type="hidden" name="page" value="form-man-submissions">
                    <?php if ($current_folder > 0) : ?>
                        <input type="hidden" name="folder" value="<?php echo $current_folder; ?>">
                    <?php endif; ?>
                    <div class="fm-search-input-wrap">
                        <input type="text" name="s" class="fm-search-input" placeholder="جستجو در پیام‌ها..." value="<?php echo esc_attr($current_search); ?>">
                        <button type="submit" class="fm-search-submit">🔍</button>
                    </div>
                </form>

                <div class="fm-filter-tabs">
                    <a href="?page=form-man-submissions&status=all&folder=<?php echo $current_folder; ?>" class="fm-filter-tab <?php echo $current_status === 'all' || empty($current_status) ? 'fm-active' : ''; ?>">همه</a>
                    <a href="?page=form-man-submissions&status=unread&folder=<?php echo $current_folder; ?>" class="fm-filter-tab <?php echo $current_status === 'unread' ? 'fm-active' : ''; ?>">🆕 جدید</a>
                    <a href="?page=form-man-submissions&status=read&folder=<?php echo $current_folder; ?>" class="fm-filter-tab <?php echo $current_status === 'read' ? 'fm-active' : ''; ?>">✓ خوانده شده</a>
                </div>
            </div>

            <!-- Bulk Actions -->
            <div class="fm-bulk-bar" id="fm-bulk-bar" style="display:none;">
                <span class="fm-bulk-count">📌 <span id="fm-selected-count">۰</span> آیتم انتخاب شده</span>
                <select id="fm-bulk-action" class="fm-select-sm">
                    <option value="">انتخاب عملیات...</option>
                    <option value="read">✓ خوانده شده</option>
                    <option value="unread">🆕 خوانده نشده</option>
                    <option value="trash">🗑️ انتقال به سطل بازیافت</option>
                </select>
                <button class="fm-btn fm-btn-primary fm-btn-sm" id="fm-bulk-apply">اعمال</button>
                <button class="fm-btn fm-btn-outline fm-btn-sm" id="fm-bulk-cancel">انصراف</button>
            </div>

            <!-- Table -->
            <div class="fm-card">
                <div class="fm-card-body fm-card-body-no-padding">
                    <?php if (empty($items)) : ?>
                        <div class="fm-empty-state">
                            <span class="fm-empty-icon">📭</span>
                            <p>پیامی یافت نشد.</p>
                            <?php if (!empty($current_search)) : ?>
                                <a href="?page=form-man-submissions" class="fm-btn fm-btn-outline fm-btn-sm">پاک کردن جستجو</a>
                            <?php endif; ?>
                        </div>
                    <?php else : ?>
                        <div class="fm-table-wrap">
                            <table class="fm-table fm-table-submissions">
                                <thead>
                                    <tr>
                                        <th class="fm-th-check"><input type="checkbox" id="fm-select-all"></th>
                                        <th style="width:40px;">⭐</th>
                                        <th>فرم</th>
                                        <th>اطلاعات</th>
                                        <th>IP</th>
                                        <th>تاریخ</th>
                                        <th style="width:120px;">عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item) :
                                        $fields = json_decode($item->fields_data, true);
                                        $preview_html = '';
                                        if (is_array($fields)) {
                                            $count = 0;
                                            foreach ($fields as $v) {
                                                if ($count >= 3) break;
                                                $val = is_array($v) ? implode(', ', $v) : $v;
                                                $preview_html .= '<div class="fm-field-preview">• ' . esc_html(mb_substr($val, 0, 50)) . '</div>';
                                                $count++;
                                            }
                                        }
                                    ?>
                                    <tr class="fm-submission-row <?php echo $item->status === 'unread' ? 'fm-unread' : ''; ?>" data-id="<?php echo $item->id; ?>">
                                        <td class="fm-td-check"><input type="checkbox" class="fm-row-check" value="<?php echo $item->id; ?>"></td>
                                        <td>
                                            <button class="fm-star-btn <?php echo $item->is_starred ? 'fm-starred' : ''; ?>" data-id="<?php echo $item->id; ?>">
                                                <?php echo $item->is_starred ? '⭐' : '☆'; ?>
                                            </button>
                                        </td>
                                        <td>
                                            <strong class="fm-form-label"><?php echo esc_html($item->form_name); ?></strong>
                                            <?php if ($item->payment_status === 'paid') : ?>
                                                <br><span class="fm-badge fm-badge-success fm-badge-xs">💳 پرداخت شده</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="fm-preview-wrap">
                                                <?php echo $preview_html ?: '<span class="fm-no-data">-</span>'; ?>
                                            </div>
                                        </td>
                                        <td><code class="fm-ip-code"><?php echo esc_html($item->user_ip ?: '-'); ?></code></td>
                                        <td>
                                            <span class="fm-time-ago"><?php echo Jalali::time_ago($item->created_at); ?></span>
                                            <br>
                                            <small class="fm-date-full"><?php echo Jalali::to_jalali($item->created_at, 'Y/m/d H:i'); ?></small>
                                        </td>
                                        <td>
                                            <div class="fm-actions">
                                                <button class="fm-btn-icon fm-view-btn" data-id="<?php echo $item->id; ?>" title="مشاهده">👁️</button>
                                                <button class="fm-btn-icon fm-archive-btn" data-id="<?php echo $item->id; ?>" title="<?php echo $item->is_archived ? 'خروج از بایگانی' : 'بایگانی'; ?>">
                                                    <?php echo $item->is_archived ? '📤' : '📦'; ?>
                                                </button>
                                                <button class="fm-btn-icon fm-trash-btn" data-id="<?php echo $item->id; ?>" title="حذف">🗑️</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1) : ?>
            <div class="fm-pagination">
                <?php
                $start_page = max(1, $current_page - 2);
                $end_page = min($total_pages, $current_page + 2);

                if ($start_page > 1) : ?>
                    <a href="<?php echo esc_url(add_query_arg('paged', 1)); ?>" class="fm-page-num">«</a>
                <?php endif;

                for ($i = $start_page; $i <= $end_page; $i++) :
                    $url = add_query_arg([
                        'page' => 'form-man-submissions',
                        'folder' => $current_folder,
                        'status' => $current_status,
                        's' => $current_search,
                        'paged' => $i,
                    ], admin_url('admin.php'));
                ?>
                    <a href="<?php echo esc_url($url); ?>" class="fm-page-num <?php echo $i === $current_page ? 'fm-current' : ''; ?>">
                        <?php echo Jalali::to_persian_digits($i); ?>
                    </a>
                <?php endfor;

                if ($end_page < $total_pages) : ?>
                    <a href="<?php echo esc_url(add_query_arg('paged', $total_pages)); ?>" class="fm-page-num">»</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- View Submission Modal -->
<div class="fm-modal" id="fm-view-modal" style="display:none;">
    <div class="fm-modal-backdrop"></div>
    <div class="fm-modal-content">
        <div class="fm-modal-header">
            <h3>📋 جزئیات پیام</h3>
            <button class="fm-modal-close" id="fm-modal-close">✕</button>
        </div>
        <div class="fm-modal-body" id="fm-modal-body">
            <div class="fm-loading">⏳ در حال بارگذاری...</div>
        </div>
        <div class="fm-modal-footer">
            <button class="fm-btn fm-btn-outline" id="fm-modal-close-btn">بستن</button>
            <button class="fm-btn fm-btn-danger fm-btn-sm" id="fm-modal-delete">🗑️ حذف</button>
        </div>
    </div>
</div>

<!-- Add Folder Modal (Shared) -->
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

<!-- View Submission Modal -->
<div class="fm-modal" id="fm-view-modal" style="display:none;">
    <div class="fm-modal-backdrop"></div>
    <div class="fm-modal-content">
        <div class="fm-modal-header">
            <h3>📋 جزئیات پیام</h3>
            <button class="fm-modal-close" id="fm-modal-close">✕</button>
        </div>
        <div class="fm-modal-body" id="fm-modal-body">
            <div class="fm-loading">⏳ در حال بارگذاری...</div>
        </div>
        <div class="fm-modal-footer">
            <button class="fm-btn fm-btn-outline" id="fm-modal-close-btn">بستن</button>
            <button class="fm-btn fm-btn-danger fm-btn-sm" id="fm-modal-delete">🗑️ حذف</button>
        </div>
    </div>
</div>

<!-- Add Folder Modal -->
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

<!-- Export Button (add to filters bar) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add export button to filters bar
    const filtersBar = document.querySelector('.fm-filters-bar');
    if (filtersBar) {
        const exportBtn = document.createElement('button');
        exportBtn.className = 'fm-btn fm-btn-outline fm-btn-sm';
        exportBtn.id = 'fm-export-csv-btn';
        exportBtn.innerHTML = '📥 خروجی CSV';
        filtersBar.appendChild(exportBtn);
    }
});
</script>
