<?php
if (!defined('ABSPATH')) exit;
use Form_Man\Includes\Jalali;
?>

<div class="fm-dashboard wrap">
    <div class="fm-page-header">
        <div class="fm-header-left">
            <h1 class="fm-page-title">📊 داشبورد فرم من</h1>
            <p class="fm-page-subtitle">نمای کلی از وضعیت فرم‌ها و پیام‌های شما</p>
        </div>
        <div class="fm-header-right">
            <span class="fm-title-date">📅 <?php echo Jalali::to_jalali(current_time('mysql'), 'l d F Y'); ?></span>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="fm-stats-grid">
        <div class="fm-stat-card fm-stat-total">
            <div class="fm-stat-icon-wrap">
                <span class="fm-stat-icon">📬</span>
            </div>
            <div class="fm-stat-info">
                <span class="fm-stat-label">کل پیام‌ها</span>
                <span class="fm-stat-value"><?php echo Jalali::to_persian_digits($stats['total']); ?></span>
            </div>
        </div>

        <div class="fm-stat-card fm-stat-unread">
            <div class="fm-stat-icon-wrap">
                <span class="fm-stat-icon">🆕</span>
            </div>
            <div class="fm-stat-info">
                <span class="fm-stat-label">خوانده نشده</span>
                <span class="fm-stat-value"><?php echo Jalali::to_persian_digits($stats['unread']); ?></span>
            </div>
        </div>

        <div class="fm-stat-card fm-stat-today">
            <div class="fm-stat-icon-wrap">
                <span class="fm-stat-icon">📅</span>
            </div>
            <div class="fm-stat-info">
                <span class="fm-stat-label">امروز</span>
                <span class="fm-stat-value"><?php echo Jalali::to_persian_digits($stats['today']); ?></span>
            </div>
        </div>

        <div class="fm-stat-card fm-stat-week">
            <div class="fm-stat-icon-wrap">
                <span class="fm-stat-icon">📆</span>
            </div>
            <div class="fm-stat-info">
                <span class="fm-stat-label">این هفته</span>
                <span class="fm-stat-value"><?php echo Jalali::to_persian_digits($stats['week']); ?></span>
            </div>
        </div>

        <div class="fm-stat-card fm-stat-month">
            <div class="fm-stat-icon-wrap">
                <span class="fm-stat-icon">🗓️</span>
            </div>
            <div class="fm-stat-info">
                <span class="fm-stat-label">این ماه</span>
                <span class="fm-stat-value"><?php echo Jalali::to_persian_digits($stats['month']); ?></span>
            </div>
        </div>

        <div class="fm-stat-card fm-stat-starred">
            <div class="fm-stat-icon-wrap">
                <span class="fm-stat-icon">⭐</span>
            </div>
            <div class="fm-stat-info">
                <span class="fm-stat-label">ستاره‌دار</span>
                <span class="fm-stat-value"><?php echo Jalali::to_persian_digits($stats['starred']); ?></span>
            </div>
        </div>
    </div>

    <div class="fm-dashboard-grid">
        <!-- Chart -->
        <div class="fm-card fm-chart-card">
            <div class="fm-card-header">
                <h2>📈 روند ۳۰ روز اخیر</h2>
                <div class="fm-card-actions">
                    <span class="fm-badge fm-badge-info">آمار زنده</span>
                </div>
            </div>
            <div class="fm-card-body">
                <canvas id="fm-chart" height="120"></canvas>
            </div>
        </div>

        <!-- Top Forms -->
        <div class="fm-card fm-top-forms-card">
            <div class="fm-card-header">
                <h2>🏆 فرم‌های برتر</h2>
            </div>
            <div class="fm-card-body">
                <?php if (empty($stats['top_forms'])) : ?>
                    <div class="fm-empty-state">
                        <span class="fm-empty-icon">📭</span>
                        <p>هنوز فرمی ثبت نشده است.</p>
                    </div>
                <?php else : ?>
                    <div class="fm-top-forms-list">
                        <?php foreach ($stats['top_forms'] as $i => $form) : ?>
                            <div class="fm-top-form-item">
                                <span class="fm-rank"><?php echo Jalali::to_persian_digits($i + 1); ?></span>
                                <div class="fm-form-info">
                                    <span class="fm-form-name"><?php echo esc_html($form->form_name); ?></span>
                                    <div class="fm-form-bar">
                                        <div class="fm-form-bar-fill" style="width: <?php echo min(100, ($form->count / max(1, $stats['total'])) * 100); ?>%;"></div>
                                    </div>
                                </div>
                                <span class="fm-form-count"><?php echo Jalali::to_persian_digits($form->count); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Submissions -->
    <div class="fm-card fm-recent-card">
        <div class="fm-card-header">
            <h2>📥 آخرین پیام‌ها</h2>
            <a href="<?php echo admin_url('admin.php?page=form-man-submissions'); ?>" class="fm-btn fm-btn-primary fm-btn-sm">مشاهده همه ←</a>
        </div>
        <div class="fm-card-body fm-card-body-no-padding">
            <?php if (empty($recent)) : ?>
                <div class="fm-empty-state">
                    <span class="fm-empty-icon">📭</span>
                    <p>هنوز پیامی دریافت نشده است.</p>
                    <a href="<?php echo admin_url('admin.php?page=form-man-settings'); ?>" class="fm-btn fm-btn-outline fm-btn-sm">تنظیمات فرم‌ها</a>
                </div>
            <?php else : ?>
                <div class="fm-table-wrap">
                    <table class="fm-table">
                        <thead>
                            <tr>
                                <th>فرم</th>
                                <th>پیش‌نمایش</th>
                                <th>IP کاربر</th>
                                <th>زمان دریافت</th>
                                <th>وضعیت</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent as $item) :
                                $fields = json_decode($item->fields_data, true);
                                $preview = '';
                                if (is_array($fields)) {
                                    foreach (array_slice($fields, 0, 2) as $v) {
                                        $val = is_array($v) ? implode(', ', $v) : $v;
                                        $preview .= '<span class="fm-preview-chip">' . esc_html(mb_substr($val, 0, 40)) . '</span>';
                                    }
                                }
                            ?>
                            <tr class="<?php echo $item->status === 'unread' ? 'fm-unread' : ''; ?>">
                                <td><strong class="fm-form-label"><?php echo esc_html($item->form_name); ?></strong></td>
                                <td><?php echo $preview; ?></td>
                                <td><code class="fm-ip-code"><?php echo esc_html($item->user_ip); ?></code></td>
                                <td><span class="fm-time-ago"><?php echo Jalali::time_ago($item->created_at); ?></span></td>
                                <td>
                                    <?php if ($item->status === 'unread') : ?>
                                        <span class="fm-badge fm-badge-new">🆕 جدید</span>
                                    <?php else : ?>
                                        <span class="fm-badge fm-badge-read">✓ خوانده شده</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chartData = <?php echo wp_json_encode($stats['chart_data']); ?>;
    const ctx = document.getElementById('fm-chart');

    if (ctx && chartData.length) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.map(d => {
                    const parts = d.date.split('-');
                    return parts[2] + '/' + parts[1];
                }),
                datasets: [{
                    label: 'تعداد پیام‌ها',
                    data: chartData.map(d => d.count),
                    borderColor: '#6366f1',
                    backgroundColor: function(context) {
                        const chart = context.chart;
                        const {ctx: c, chartArea} = chart;
                        if (!chartArea) return 'rgba(99,102,241,0.1)';
                        const gradient = c.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                        gradient.addColorStop(0, 'rgba(99,102,241,0)');
                        gradient.addColorStop(1, 'rgba(99,102,241,0.2)');
                        return gradient;
                    },
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#6366f1',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1f2937',
                        titleFont: { size: 13, weight: '600' },
                        bodyFont: { size: 12 },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, font: { size: 11 } },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        ticks: { font: { size: 10 }, maxRotation: 0, autoSkip: true, maxTicksLimit: 10 },
                        grid: { display: false }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    }
});
</script>
