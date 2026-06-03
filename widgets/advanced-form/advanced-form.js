/**
 * ⚡ Form Man - Advanced Form Scripts v2.0
 */
(function($) {
    'use strict';

    // ═══════════════════════════════════════
    // 📦 Form Manager Class
    // ═══════════════════════════════════════
    class FormManager {
        constructor($form) {
            this.$form = $form;
            this.formId = $form.data('form-id');
            this.formName = $form.data('form-name');
            this.isAjax = $form.data('ajax') === 'yes';
            this.autoSave = $form.data('auto-save') === 'yes';
            this.isMultiStep = $form.hasClass('fm-multi-step');
            this.currentStep = 1;
            this.totalSteps = 1;

            this.$btn = $form.find('.fm-submit');
            this.$msg = $form.find('.fm-message');
            this.$fields = $form.find('.fm-field');
            this.originalBtnText = $form.find('.fm-btn-text').text();

            this.init();
        }

        init() {
            this.bindEvents();
            this.initConditionalLogic();
            this.initMultiStep();
            this.initAutoSave();
            this.initFileUpload();
            this.initRangeSliders();
            this.initFocusEffects();
        }

        // ── Event Bindings ──
        bindEvents() {
            const self = this;

            this.$form.on('submit', (e) => this.handleSubmit(e));

            // Real-time validation
            this.$fields.find('.fm-input, .fm-textarea, .fm-select').on('input change', function() {
                self.validateField($(this).closest('.fm-field'));
            });

            // Honeypot check
            if (this.$form.find('input[name="fm_website_url"]').val() !== '') {
                return;
            }
        }

        // ── Form Submission ──
        handleSubmit(e) {
            // Honeypot
            if (this.$form.find('input[name="fm_website_url"]').val() !== '') {
                e.preventDefault();
                return;
            }

            if (!this.isAjax) return true;

            e.preventDefault();

            // Validate all fields
            if (!this.validateAllFields()) {
                this.showMessage(this.$form.data('validation-msg') || 'لطفاً تمام فیلدها را پر کنید.', 'error');
                return;
            }

            const loadingText = this.$form.data('loading') || '⏳ لطفاً صبر کنید...';
            this.$btn.prop('disabled', true);
            this.$form.find('.fm-btn-text').text(loadingText);
            this.$msg.hide().removeClass('success error');

            const formData = new FormData(this.$form[0]);
            formData.append('action', 'form_man_submit');
            formData.append('form_id', this.formId);
            formData.append('form_name', this.formName);

            $.ajax({
                url: window.form_man_vars ? form_man_vars.ajax_url : '/wp-admin/admin-ajax.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: (res) => {
                    if (res.success) {
                        this.showMessage(res.data.message || this.$form.data('success'), 'success');
                        this.$form[0].reset();
                        this.clearAutoSave();

                        const redirectUrl = this.$form.data('redirect');
                        if (redirectUrl && redirectUrl.length > 5) {
                            setTimeout(() => { window.location.href = redirectUrl; }, 1500);
                        }
                    } else {
                        this.showMessage(res.data.message || this.$form.data('error'), 'error');
                    }
                },
                error: () => {
                    this.showMessage(this.$form.data('error') || '❌ خطایی رخ داد', 'error');
                },
                complete: () => {
                    this.$btn.prop('disabled', false);
                    this.$form.find('.fm-btn-text').text(this.originalBtnText);
                    setTimeout(() => { this.$msg.slideUp(); }, 8000);
                }
            });
        }

        // ── Validation ──
        validateField($field) {
            const $input = $field.find('.fm-input, .fm-textarea, .fm-select');
            const $error = $field.find('.fm-field-error');
            let isValid = true;
            let errorMsg = '';

            // Required
            if ($input.prop('required') && !$input.val()) {
                isValid = false;
                errorMsg = 'این فیلد اجباری است';
            }

            // Min length
            const minLen = $field.data('min');
            if (minLen && $input.val().length < minLen) {
                isValid = false;
                errorMsg = `حداقل ${minLen} کاراکتر نیاز است`;
            }

            // Max length
            const maxLen = $field.data('max');
            if (maxLen && $input.val().length > maxLen) {
                isValid = false;
                errorMsg = `حداکثر ${maxLen} کاراکتر مجاز است`;
            }

            // Pattern
            const pattern = $field.data('pattern');
            if (pattern && $input.val()) {
                const regex = new RegExp(pattern);
                if (!regex.test($input.val())) {
                    isValid = false;
                    errorMsg = 'فرمت وارد شده صحیح نیست';
                }
            }

            // Custom error message
            if (!isValid && $field.data('custom-error')) {
                errorMsg = $field.data('custom-error');
            }

            // Email validation
            if ($input.attr('type') === 'email' && $input.val()) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test($input.val())) {
                    isValid = false;
                    errorMsg = 'ایمیل وارد شده صحیح نیست';
                }
            }

            if (!isValid) {
                $field.addClass('fm-has-error');
                $error.text(errorMsg);
            } else {
                $field.removeClass('fm-has-error');
                $error.text('');
            }

            return isValid;
        }

        validateAllFields() {
            let allValid = true;
            const self = this;

            this.$fields.each(function() {
                const $field = $(this);
                // Skip hidden fields (conditional or multi-step)
                if ($field.hasClass('fm-hidden')) return;

                if (!self.validateField($field)) {
                    allValid = false;
                }
            });

            return allValid;
        }

        // ── Conditional Logic ──
        initConditionalLogic() {
            const self = this;

            this.$form.on('input change', '.fm-input, .fm-textarea, .fm-select, input[type="radio"], input[type="checkbox"]', function() {
                self.checkConditions();
            });

            // Initial check
            this.checkConditions();
        }

        checkConditions() {
            const self = this;

            this.$form.find('.fm-conditional').each(function() {
                const $field = $(this);
                const refIndex = $field.data('cond-field');
                const operator = $field.data('cond-operator');
                const condValue = String($field.data('cond-value') || '');
                const action = $field.data('cond-show'); // 'show' or 'hide'

                // Find referenced field value
                const $refField = self.$form.find('.fm-field').eq(refIndex);
                let refValue = '';

                const $refInput = $refField.find('.fm-input, .fm-textarea, .fm-select');
                if ($refInput.length) {
                    refValue = $refInput.val() || '';
                } else {
                    // Check radio/checkbox
                    const checked = $refField.find('input:checked');
                    if (checked.length) refValue = checked.val();
                }

                refValue = String(refValue);
                let conditionMet = false;

                switch (operator) {
                    case 'equals': conditionMet = (refValue === condValue); break;
                    case 'not_equals': conditionMet = (refValue !== condValue); break;
                    case 'contains': conditionMet = refValue.includes(condValue); break;
                    case 'not_empty': conditionMet = (refValue !== ''); break;
                    case 'empty': conditionMet = (refValue === ''); break;
                }

                let shouldShow;
                if (action === 'show') {
                    shouldShow = conditionMet;
                } else {
                    shouldShow = !conditionMet;
                }

                if (shouldShow) {
                    $field.removeClass('fm-hidden');
                } else {
                    $field.addClass('fm-hidden');
                }
            });
        }

        // ── Multi-Step ──
        initMultiStep() {
            if (!this.isMultiStep) return;

            const self = this;

            // Calculate total steps
            this.$form.find('.fm-field[data-step]').each(function() {
                const step = parseInt($(this).data('step'));
                if (step > self.totalSteps) self.totalSteps = step;
            });

            this.$form.find('.fm-total-steps').text(this.totalSteps);
            this.updateProgressBar();

            this.$form.on('click', '.fm-next-step', function() {
                if (self.currentStep < self.totalSteps) {
                    // Validate current step fields
                    let stepValid = true;
                    self.$form.find('.fm-step-' + self.currentStep).each(function() {
                        if (!self.validateField($(this))) stepValid = false;
                    });

                    if (stepValid) {
                        self.goToStep(self.currentStep + 1);
                    }
                }
            });

            this.$form.on('click', '.fm-prev-step', function() {
                if (self.currentStep > 1) {
                    self.goToStep(self.currentStep - 1);
                }
            });
        }

        goToStep(step) {
            this.currentStep = step;

            // Hide all step fields
            this.$form.find('.fm-field[data-step]').addClass('fm-hidden');
            // Show current step fields
            this.$form.find('.fm-field[data-step="' + step + '"]').removeClass('fm-hidden');

            // Show/hide nav buttons
            this.$form.find('.fm-prev-step').toggle(step > 1);
            this.$form.find('.fm-next-step').toggle(step < this.totalSteps);

            // Show/hide submit button
            this.$form.find('.fm-submit-wrap').toggle(step === this.totalSteps);

            this.$form.find('.fm-current-step').text(step);
            this.updateProgressBar();
        }

        updateProgressBar() {
            const progress = ((this.currentStep - 1) / (this.totalSteps - 1)) * 100;
            this.$form.find('.fm-progress-fill').css('width', progress + '%');
        }

        // ── Auto Save ──
        initAutoSave() {
            if (!this.autoSave) return;

            const storageKey = 'fm_auto_' + this.formId;
            const self = this;

            // Load saved data
            const saved = localStorage.getItem(storageKey);
            if (saved) {
                try {
                    const data = JSON.parse(saved);
                    Object.keys(data).forEach(name => {
                        const $input = this.$form.find('[name="' + name + '"]');
                        if ($input.length) {
                            if ($input.is(':checkbox')) {
                                $input.prop('checked', data[name]);
                            } else {
                                $input.val(data[name]);
                            }
                        }
                    });
                } catch (e) {}
            }

            // Save on change
            this.$form.on('input change', '.fm-input, .fm-textarea, .fm-select', function() {
                self.saveAutoData();
            });
        }

        saveAutoData() {
            const storageKey = 'fm_auto_' + this.formId;
            const data = {};

            this.$form.find('.fm-input, .fm-textarea, .fm-select').each(function() {
                const name = $(this).attr('name');
                if (name) data[name] = $(this).val();
            });

            try {
                localStorage.setItem(storageKey, JSON.stringify(data));
            } catch (e) {}
        }

        clearAutoSave() {
            localStorage.removeItem('fm_auto_' + this.formId);
        }

        // ── File Upload ──
        initFileUpload() {
            this.$form.find('.fm-file-drop').each(function() {
                const $drop = $(this);
                const $input = $drop.find('.fm-file');
                const $label = $drop.find('.fm-file-text');

                $drop.on('dragover', (e) => {
                    e.preventDefault();
                    $drop.addClass('dragover');
                });

                $drop.on('dragleave drop', (e) => {
                    e.preventDefault();
                    $drop.removeClass('dragover');
                });

                $input.on('change', function() {
                    if (this.files.length) {
                        $label.text('✅ ' + this.files[0].name);
                    }
                });
            });
        }

        // ── Range Sliders ──
        initRangeSliders() {
            this.$form.find('.fm-range').on('input', function() {
                $(this).siblings('.fm-range-value').text($(this).val());
            });
        }

        // ── Focus Effects ──
        initFocusEffects() {
            this.$form.on('focus', '.fm-input, .fm-textarea, .fm-select', function() {
                $(this).closest('.fm-field').addClass('fm-focused');
            }).on('blur', '.fm-input, .fm-textarea, .fm-select', function() {
                $(this).closest('.fm-field').removeClass('fm-focused');
            });
        }

        // ── Show Message ──
        showMessage(text, type) {
            this.$msg.html(text)
                .removeClass('success error')
                .addClass(type)
                .slideDown();
        }
    }

    // ═══════════════════════════════════════
    // 🚀 Initialize All Forms
    // ═══════════════════════════════════════
    $(document).ready(function() {
        $('.fm-form').each(function() {
            new FormManager($(this));
        });
    });

})(jQuery);
