(function($) {
    'use strict';

    const FM = {
        currentModalId: null,

        init() {
            this.bindEvents();
            console.log('Form Man Admin JS Loaded');
        },

        bindEvents() {
            // Select All
            $(document).on('change', '#fm-select-all', this.toggleSelectAll);
            $(document).on('change', '.fm-row-check', this.updateBulkBar);

            // Star Toggle
            $(document).on('click', '.fm-star-btn', this.toggleStar);

            // View Submission
            $(document).on('click', '.fm-view-btn', this.viewSubmission);
            $(document).on('click', '.fm-submission-row', function(e) {
                if ($(e.target).is('input, button, .fm-btn-icon, .fm-star-btn')) return;
                $(this).find('.fm-view-btn').trigger('click');
            });

            // Trash / Restore / Delete / Archive
            $(document).on('click', '.fm-trash-btn', this.trashItem);
            $(document).on('click', '.fm-restore-btn', this.restoreItem);
            $(document).on('click', '.fm-delete-btn', this.deleteItem);
            $(document).on('click', '.fm-archive-btn', this.archiveItem);

            // Bulk Actions
            $(document).on('click', '#fm-bulk-apply', this.applyBulkAction);
            $(document).on('click', '#fm-bulk-cancel', function() {
                $('.fm-row-check').prop('checked', false);
                $('#fm-select-all').prop('checked', false);
                $('#fm-bulk-bar').slideUp(200);
            });

            // Empty Trash
            $(document).on('click', '#fm-empty-trash-btn', this.emptyTrash);

            // ═══════ Folder Modal (FIXED) ═══════
            $(document).on('click', '#fm-new-folder-btn, #fm-add-folder-btn, #fm-add-folder-card', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Open folder modal clicked');
                FM.openFolderModal();
            });

            $(document).on('click', '.fm-close-folder-modal, .fm-modal-backdrop', function() {
                FM.closeFolderModal();
            });

            $(document).on('click', '#fm-save-folder', function(e) {
                e.preventDefault();
                console.log('Save folder clicked');
                FM.saveFolder();
            });

            $(document).on('click', '.fm-delete-folder-btn', this.deleteFolder);

            // View Modal
            $(document).on('click', '#fm-modal-close, #fm-modal-close-btn', this.closeViewModal);
            $(document).on('click', '#fm-modal-delete', this.deleteFromModal);

            // Export CSV
            $(document).on('click', '#fm-export-csv-btn', this.exportCSV);
        },

        ajax(action, data, callback) {
            data = data || {};
            data.action = action;
            data.nonce = fm_admin.nonce;

            console.log('AJAX Request:', action, data);

            $.post(fm_admin.ajax_url, data, function(res) {
                console.log('AJAX Response:', res);
                if (callback) callback(res);
            }).fail(function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                FM.showToast('❌ خطا در ارتباط با سرور', 'error');
            });
        },

        showToast(msg, type) {
            type = type || 'success';
            $('.fm-toast').remove();
            const $toast = $('<div class="fm-toast fm-toast-' + type + '">' + msg + '</div>');
            $('body').append($toast);
            setTimeout(function() { $toast.addClass('fm-show'); }, 50);
            setTimeout(function() {
                $toast.removeClass('fm-show');
                setTimeout(function() { $toast.remove(); }, 300);
            }, 3000);
        },

        toggleSelectAll() {
            $('.fm-row-check').prop('checked', $(this).prop('checked'));
            FM.updateBulkBar();
        },

        updateBulkBar() {
            const count = $('.fm-row-check:checked').length;
            if (count > 0) {
                $('#fm-bulk-bar').slideDown(200);
                $('#fm-selected-count').text(count);
            } else {
                $('#fm-bulk-bar').slideUp(200);
            }
        },

        toggleStar(e) {
            e.stopPropagation();
            const $btn = $(this);
            FM.ajax('fm_toggle_star', { id: $btn.data('id') }, function(res) {
                if (res.success) {
                    $btn.toggleClass('fm-starred');
                    $btn.html(res.data.starred ? '⭐' : '☆');
                    FM.showToast(res.data.starred ? '⭐ ستاره‌دار شد' : '☆ برداشته شد');
                }
            });
        },

        viewSubmission(e) {
            e.stopPropagation();
            const id = $(this).data('id');
            FM.currentModalId = id;
            $('#fm-modal-body').html('<div class="fm-loading">⏳ در حال بارگذاری...</div>');
            $('#fm-view-modal').fadeIn(200);

            FM.ajax('fm_get_submission', { id: id }, function(res) {
                if (res.success) {
                    const item = res.data;
                    let html = '<div class="fm-detail-grid">';
                    html += '<div class="fm-detail-item"><span class="fm-detail-label">📋 فرم</span><strong>' + item.form_name + '</strong></div>';
                    html += '<div class="fm-detail-item"><span class="fm-detail-label">🌐 IP</span><code>' + (item.user_ip || '-') + '</code></div>';
                    html += '<div class="fm-detail-item"><span class="fm-detail-label">📅 تاریخ</span><span>' + item.created_at + '</span></div>';
                    html += '<div class="fm-detail-item"><span class="fm-detail-label">👤 کاربر</span><span>' + (item.user_id > 0 ? 'کاربر #' + item.user_id : 'مهمان') + '</span></div>';
                    html += '</div><hr class="fm-divider"><h4>📝 اطلاعات</h4><div class="fm-detail-fields">';

                    if (item.fields && typeof item.fields === 'object') {
                        let i = 1;
                        for (let key in item.fields) {
                            const val = Array.isArray(item.fields[key]) ? item.fields[key].join(', ') : item.fields[key];
                            html += '<div class="fm-detail-field"><span class="fm-field-num">' + i + '</span><span class="fm-field-val">' + $('<div>').text(val || '(خالی)').html() + '</span></div>';
                            i++;
                        }
                    }
                    html += '</div>';
                    $('#fm-modal-body').html(html);
                } else {
                    $('#fm-modal-body').html('<p class="fm-error">❌ خطا در بارگذاری.</p>');
                }
            });
        },

        closeViewModal() {
            $('#fm-view-modal').fadeOut(200);
            FM.currentModalId = null;
        },

        deleteFromModal() {
            if (!FM.currentModalId || !confirm('حذف شود؟')) return;
            FM.ajax('fm_bulk_action', { bulk_action: 'trash', ids: [FM.currentModalId] }, function(res) {
                if (res.success) {
                    FM.closeViewModal();
                    $('tr[data-id="' + FM.currentModalId + '"]').fadeOut(300, function() { $(this).remove(); });
                    FM.showToast('🗑️ حذف شد');
                }
            });
        },

        trashItem(e) {
            e.stopPropagation();
            if (!confirm('به سطل بازیافت منتقل شود؟')) return;
            const id = $(this).data('id');
            FM.ajax('fm_bulk_action', { bulk_action: 'trash', ids: [id] }, function(res) {
                if (res.success) {
                    $('tr[data-id="' + id + '"]').fadeOut(300, function() { $(this).remove(); });
                    FM.showToast('🗑️ منتقل شد');
                }
            });
        },

        restoreItem() {
            FM.ajax('fm_bulk_action', { bulk_action: 'restore', ids: [$(this).data('id')] }, function(res) {
                if (res.success) {
                    location.reload();
                    FM.showToast('↩️ بازیابی شد');
                }
            });
        },

        deleteItem() {
            if (!confirm('⚠️ حذف دائمی! مطمئنید؟')) return;
            FM.ajax('fm_bulk_action', { bulk_action: 'delete', ids: [$(this).data('id')] }, function(res) {
                if (res.success) {
                    location.reload();
                    FM.showToast('✕ حذف شد');
                }
            });
        },

        archiveItem(e) {
            e.stopPropagation();
            FM.ajax('fm_toggle_archive', { id: $(this).data('id') }, function(res) {
                if (res.success) FM.showToast(res.data.archived ? '📦 بایگانی شد' : '↩️ خارج شد');
            });
        },

        applyBulkAction() {
            const action = $('#fm-bulk-action').val();
            if (!action) {
                FM.showToast('⚠️ عملیات را انتخاب کنید', 'error');
                return;
            }
            const ids = [];
            $('.fm-row-check:checked').each(function() { ids.push($(this).val()); });
            if (!ids.length) return;

            FM.ajax('fm_bulk_action', { bulk_action: action, ids: ids }, function(res) {
                if (res.success) {
                    location.reload();
                    FM.showToast('✅ انجام شد');
                }
            });
        },

        emptyTrash() {
            if (!confirm('تمام آیتم‌ها حذف دائمی شوند؟')) return;
            FM.ajax('fm_empty_trash', {}, function(res) {
                if (res.success) {
                    location.reload();
                    FM.showToast('🗑️ خالی شد');
                }
            });
        },

        // ═══════ Folder Functions (FIXED) ═══════
        openFolderModal() {
            console.log('Opening folder modal');
            $('#fm-folder-name').val('');
            $('#fm-folder-icon').val('📁');
            $('#fm-folder-color').val('#6366f1');
            $('#fm-folder-modal').fadeIn(200);
            console.log('Modal should be visible now');
        },

        closeFolderModal() {
            console.log('Closing folder modal');
            $('#fm-folder-modal').fadeOut(200);
        },

        saveFolder() {
            const name = $('#fm-folder-name').val().trim();
            const icon = $('#fm-folder-icon').val().trim() || '📁';
            const color = $('#fm-folder-color').val() || '#6366f1';

            console.log('Saving folder:', { name, icon, color });

            if (!name) {
                FM.showToast('⚠️ نام پوشه الزامی است', 'error');
                $('#fm-folder-name').focus();
                return;
            }

            FM.ajax('fm_add_folder', { name: name, icon: icon, color: color }, function(res) {
                console.log('Save folder response:', res);
                if (res.success) {
                    FM.closeFolderModal();
                    location.reload();
                    FM.showToast('📁 پوشه "' + name + '" ایجاد شد');
                } else {
                    FM.showToast(res.data?.message || '❌ خطا در ایجاد پوشه', 'error');
                }
            });
        },

        deleteFolder(e) {
            e.stopPropagation();
            if (!confirm('پوشه حذف شود؟')) return;
            FM.ajax('fm_delete_folder', { id: $(this).data('id') }, function(res) {
                if (res.success) {
                    location.reload();
                    FM.showToast('🗑️ حذف شد');
                }
            });
        },

        exportCSV() {
            FM.ajax('fm_export_csv', {}, function(res) {
                if (res.success) {
                    const csv = res.data.csv;
                    let csvContent = '';
                    csv.forEach(function(row) {
                        csvContent += row.map(function(cell) {
                            return '"' + String(cell).replace(/"/g, '""') + '"';
                        }).join(',') + '\n';
                    });

                    const blob = new Blob(['\uFEFF' + csvContent], { type: 'text/csv;charset=utf-8;' });
                    const link = document.createElement('a');
                    link.href = URL.createObjectURL(blob);
                    link.download = res.data.filename;
                    link.click();
                    FM.showToast('📥 خروجی دانلود شد');
                } else {
                    FM.showToast(res.data?.message || '❌ خطا', 'error');
                }
            });
        }
    };

    $(document).ready(function() {
        FM.init();
    });
})(jQuery);
