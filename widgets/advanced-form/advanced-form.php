<?php
namespace Form_Man\Widgets;

use Form_Man\Includes\Base_Widget;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Text_Shadow;

if (!defined('ABSPATH')) exit;

class Advanced_Form extends Base_Widget {

    public function get_name() { return 'advanced-form'; }
    public function get_title() { return __('🚀 فرم پیشرفته', 'form-man'); }
    public function get_icon() { return 'eicon-form-horizontal'; }
    public function get_keywords() { return ['form', 'فرم', 'contact', 'تماس', 'form man', 'multi-step']; }

    protected function register_controls() {

        // ═══════════════════════════════════════════════════════════
        // 📋 TAB 1: CONTENT
        // ═══════════════════════════════════════════════════════════

        // ─── Section 1: Form Layout ───
        $this->start_controls_section('section_layout', [
            'label' => __('🏗️ ساختار فرم', 'form-man'),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('form_name', [
            'label'   => __('🏷️ نام فرم', 'form-man'),
            'type'    => Controls_Manager::TEXT,
            'default' => 'فرم تماس',
        ]);

        $this->add_control('form_layout', [
            'label'   => __('📐 نوع فرم', 'form-man'),
            'type'    => Controls_Manager::SELECT,
            'default' => 'single',
            'options' => [
                'single'     => __('📄 تک مرحله‌ای', 'form-man'),
                'multi-step' => __('📑 چند مرحله‌ای', 'form-man'),
            ],
        ]);

        $this->add_control('enable_auto_save', [
            'label'        => __('💾 ذخیره خودکار (localStorage)', 'form-man'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
            'description'  => __('اگر کاربر صفحه را ببندد، اطلاعات فرم حفظ می‌شود.', 'form-man'),
        ]);

        $this->add_control('enable_floating_labels', [
            'label'        => __('🏷️ لیبل شناور (Floating)', 'form-man'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => '',
        ]);

        $this->end_controls_section();

        // ─── Section 2: Form Fields ───
        $this->start_controls_section('section_fields', [
            'label' => __('📝 فیلدهای فرم', 'form-man'),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $repeater = new Repeater();

        $repeater->add_control('field_type', [
            'label'   => __('🎯 نوع فیلد', 'form-man'),
            'type'    => Controls_Manager::SELECT,
            'default' => 'text',
            'options' => [
                'text'       => __('✏️ متن کوتاه', 'form-man'),
                'email'      => __('📧 ایمیل', 'form-man'),
                'textarea'   => __('📄 متن طولانی', 'form-man'),
                'number'     => __('🔢 عدد', 'form-man'),
                'tel'        => __('📱 تلفن', 'form-man'),
                'url'        => __('🔗 آدرس وب', 'form-man'),
                'date'       => __('📅 تاریخ', 'form-man'),
                'time'       => __('⏰ زمان', 'form-man'),
                'password'   => __('🔒 رمز عبور', 'form-man'),
                'select'     => __('📋 لیست کشویی', 'form-man'),
                'radio'      => __('🔘 رادیویی', 'form-man'),
                'checkbox'   => __('☑️ چک‌باکس', 'form-man'),
                'file'       => __('📎 آپلود فایل', 'form-man'),
                'range'      => __('🎚️ اسلایدر (Range)', 'form-man'),
                'color'      => __('🎨 انتخاب رنگ', 'form-man'),
                'rating'     => __('⭐ امتیاز ستاره‌ای', 'form-man'),
                'hidden'     => __('👻 مخفی', 'form-man'),
                'html'       => __('🧩 HTML سفارشی', 'form-man'),
            ],
        ]);

        $repeater->add_control('field_label', [
            'label'   => __('🏷️ برچسب', 'form-man'),
            'type'    => Controls_Manager::TEXT,
            'default' => __('فیلد جدید', 'form-man'),
        ]);

        $repeater->add_control('field_placeholder', [
            'label' => __('💬 Placeholder', 'form-man'),
            'type'  => Controls_Manager::TEXT,
        ]);

        $repeater->add_control('field_options', [
            'label'       => __('📋 گزینه‌ها (هر خط یکی)', 'form-man'),
            'type'        => Controls_Manager::TEXTAREA,
            'placeholder' => "گزینه ۱\nگزینه ۲\nگزینه ۳",
            'condition'   => ['field_type' => ['select', 'radio', 'checkbox']],
        ]);

        $repeater->add_control('field_html_content', [
            'label'     => __('🧩 کد HTML', 'form-man'),
            'type'      => Controls_Manager::TEXTAREA,
            'condition' => ['field_type' => 'html'],
        ]);

        $repeater->add_control('field_hidden_value', [
            'label'     => __('👻 مقدار مخفی', 'form-man'),
            'type'      => Controls_Manager::TEXT,
            'condition' => ['field_type' => 'hidden'],
        ]);

        $repeater->add_control('field_required', [
            'label'        => __('⚠️ اجباری', 'form-man'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
        ]);

        $repeater->add_control('field_width', [
            'label'   => __('📏 عرض فیلد', 'form-man'),
            'type'    => Controls_Manager::SELECT,
            'default' => '100',
            'options' => [
                '100' => __('۱۰۰٪', 'form-man'),
                '50'  => __('۵۰٪', 'form-man'),
                '33'  => __('۳۳٪', 'form-man'),
                '25'  => __('۲۵٪', 'form-man'),
            ],
        ]);

        $repeater->add_control('field_icon', [
            'label' => __('🎨 آیکون/ایموجی', 'form-man'),
            'type'  => Controls_Manager::TEXT,
            'placeholder' => '📧',
        ]);

        $repeater->add_control('field_step', [
            'label'   => __('📑 مرحله (فقط فرم چند مرحله‌ای)', 'form-man'),
            'type'    => Controls_Manager::NUMBER,
            'default' => 1,
            'min'     => 1,
        ]);

        // ─── Validation ───
        $repeater->add_control('validation_heading', [
            'label'     => __('🔐 اعتبارسنجی', 'form-man'),
            'type'      => Controls_Manager::HEADING,
            'separator' => 'before',
        ]);

        $repeater->add_control('field_min_length', [
            'label'   => __('حداقل تعداد کاراکتر', 'form-man'),
            'type'    => Controls_Manager::NUMBER,
            'min'     => 0,
        ]);

        $repeater->add_control('field_max_length', [
            'label'   => __('حداکثر تعداد کاراکتر', 'form-man'),
            'type'    => Controls_Manager::NUMBER,
            'min'     => 0,
        ]);

        $repeater->add_control('field_pattern', [
            'label'       => __('الگوی Regex', 'form-man'),
            'type'        => Controls_Manager::TEXT,
            'placeholder' => '^[a-zA-Z0-9]+$',
        ]);

        $repeater->add_control('field_custom_error', [
            'label'   => __('پیام خطای سفارشی', 'form-man'),
            'type'    => Controls_Manager::TEXT,
        ]);

        // ─── Conditional Logic ───
        $repeater->add_control('conditional_heading', [
            'label'     => __('🧠 منطق شرطی', 'form-man'),
            'type'      => Controls_Manager::HEADING,
            'separator' => 'before',
        ]);

        $repeater->add_control('conditional_enable', [
            'label'        => __('فعال‌سازی شرط', 'form-man'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
        ]);

        $repeater->add_control('conditional_show', [
            'label'   => __('عمل', 'form-man'),
            'type'    => Controls_Manager::SELECT,
            'default' => 'show',
            'options' => [
                'show' => __('نمایش بده', 'form-man'),
                'hide' => __('مخفی کن', 'form-man'),
            ],
            'condition' => ['conditional_enable' => 'yes'],
        ]);

        $repeater->add_control('conditional_field', [
            'label'       => __('شماره فیلد مرجع', 'form-man'),
            'type'        => Controls_Manager::NUMBER,
            'min'         => 0,
            'description' => __('شماره فیلد (از ۰ شروع می‌شود)', 'form-man'),
            'condition'   => ['conditional_enable' => 'yes'],
        ]);

        $repeater->add_control('conditional_operator', [
            'label'   => __('عملگر', 'form-man'),
            'type'    => Controls_Manager::SELECT,
            'default' => 'equals',
            'options' => [
                'equals'     => __('برابر باشد با', 'form-man'),
                'not_equals' => __('برابر نباشد با', 'form-man'),
                'contains'   => __('شامل باشد', 'form-man'),
                'not_empty'  => __('خالی نباشد', 'form-man'),
                'empty'      => __('خالی باشد', 'form-man'),
            ],
            'condition' => ['conditional_enable' => 'yes'],
        ]);

        $repeater->add_control('conditional_value', [
            'label'     => __('مقدار', 'form-man'),
            'type'      => Controls_Manager::TEXT,
            'condition' => ['conditional_enable' => 'yes', 'conditional_operator!' => ['empty', 'not_empty']],
        ]);

        $this->add_control('form_fields', [
            'label'       => __('فیلدها', 'form-man'),
            'type'        => Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => [
                ['field_label' => '👤 نام شما', 'field_type' => 'text', 'field_placeholder' => 'نام خود را وارد کنید', 'field_icon' => '👤', 'field_width' => '50'],
                ['field_label' => '📧 ایمیل', 'field_type' => 'email', 'field_placeholder' => 'example@mail.com', 'field_icon' => '📧', 'field_required' => 'yes', 'field_width' => '50'],
                ['field_label' => '💬 پیام', 'field_type' => 'textarea', 'field_placeholder' => 'پیام خود را بنویسید...', 'field_icon' => '💬'],
            ],
            'title_field' => '{{{ field_icon }}} {{{ field_label }}}',
        ]);

        $this->end_controls_section();

        // ─── Section 3: Button & Submit ───
        $this->start_controls_section('section_submit', [
            'label' => __('🚀 دکمه و ارسال', 'form-man'),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('submit_text', [
            'label'   => __('متن دکمه', 'form-man'),
            'type'    => Controls_Manager::TEXT,
            'default' => __('✨ ارسال پیام', 'form-man'),
        ]);

        $this->add_control('submit_loading_text', [
            'label'   => __('⏳ متن در حال ارسال', 'form-man'),
            'type'    => Controls_Manager::TEXT,
            'default' => __('⏳ لطفاً صبر کنید...', 'form-man'),
        ]);

        $this->add_control('submit_icon', [
            'label'   => __('🎨 آیکون دکمه', 'form-man'),
            'type'    => Controls_Manager::TEXT,
            'default' => '🚀',
        ]);

        $this->add_responsive_control('button_align', [
            'label'   => __('📍 تراز دکمه', 'form-man'),
            'type'    => Controls_Manager::CHOOSE,
            'options' => [
                'flex-start' => ['title' => 'چپ', 'icon' => 'eicon-h-align-left'],
                'center'     => ['title' => 'وسط', 'icon' => 'eicon-h-align-center'],
                'flex-end'   => ['title' => 'راست', 'icon' => 'eicon-h-align-right'],
            ],
            'default' => 'center',
            'selectors' => [
                '{{WRAPPER}} .fm-submit-wrap' => 'justify-content: {{VALUE}};',
            ],
        ]);

        $this->add_control('enable_ajax', [
            'label'        => __('⚡ ارسال با AJAX', 'form-man'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ]);

        $this->add_control('redirect_url', [
            'label'       => __('🔗 ریدایرکت پس از ارسال', 'form-man'),
            'type'        => Controls_Manager::URL,
            'placeholder' => 'https://...',
        ]);

        $this->end_controls_section();

        // ─── Section 4: Messages ───
        $this->start_controls_section('section_messages', [
            'label' => __('💬 پیام‌ها', 'form-man'),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('success_msg', [
            'label'   => __('✅ پیام موفقیت', 'form-man'),
            'type'    => Controls_Manager::TEXTAREA,
            'default' => __('🎉 پیام شما با موفقیت ارسال شد!', 'form-man'),
        ]);

        $this->add_control('error_msg', [
            'label'   => __('❌ پیام خطا', 'form-man'),
            'type'    => Controls_Manager::TEXTAREA,
            'default' => __('⚠️ خطایی رخ داد. لطفاً دوباره تلاش کنید.', 'form-man'),
        ]);

        $this->add_control('validation_msg', [
            'label'   => __('⚠️ پیام اعتبارسنجی', 'form-man'),
            'type'    => Controls_Manager::TEXTAREA,
            'default' => __('لطفاً تمام فیلدهای اجباری را پر کنید.', 'form-man'),
        ]);

        $this->end_controls_section();

        // ─── Section 5: Actions After Submit ───
        $this->start_controls_section('section_actions', [
            'label' => __('🎬 اقدامات پس از ارسال', 'form-man'),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('save_to_db', [
            'label'        => __('💾 ذخیره در دیتابیس', 'form-man'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ]);

        $this->add_control('send_email', [
            'label'        => __('📧 ارسال ایمیل', 'form-man'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
        ]);

        $this->add_control('email_to', [
            'label'     => __('📨 ایمیل گیرنده', 'form-man'),
            'type'      => Controls_Manager::TEXT,
            'default'   => get_option('admin_email'),
            'condition' => ['send_email' => 'yes'],
        ]);

        $this->add_control('send_telegram', [
            'label'        => __('🤖 ارسال به تلگرام', 'form-man'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
        ]);

        $this->add_control('telegram_token', [
            'label'     => __('🔑 توکن ربات تلگرام', 'form-man'),
            'type'      => Controls_Manager::TEXT,
            'condition' => ['send_telegram' => 'yes'],
        ]);

        $this->add_control('telegram_chat_id', [
            'label'     => __('💬 Chat ID تلگرام', 'form-man'),
            'type'      => Controls_Manager::TEXT,
            'condition' => ['send_telegram' => 'yes'],
        ]);

        $this->add_control('send_webhook', [
            'label'        => __('📡 ارسال Webhook', 'form-man'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
        ]);

        $this->add_control('webhook_url', [
            'label'     => __('🔗 آدرس Webhook', 'form-man'),
            'type'      => Controls_Manager::URL,
            'condition' => ['send_webhook' => 'yes'],
        ]);

        $this->end_controls_section();

        // ─── Section 6: Anti-Spam ───
        $this->start_controls_section('section_spam', [
            'label' => __('🛡️ ضد اسپم', 'form-man'),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('enable_honeypot', [
            'label'        => __('🍯 Honeypot', 'form-man'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
            'default'      => 'yes',
        ]);

        $this->add_control('enable_recaptcha', [
            'label'        => __('🤖 Google reCAPTCHA v3', 'form-man'),
            'type'         => Controls_Manager::SWITCHER,
            'return_value' => 'yes',
        ]);

        $this->add_control('recaptcha_site_key', [
            'label'     => __('🔑 Site Key', 'form-man'),
            'type'      => Controls_Manager::TEXT,
            'condition' => ['enable_recaptcha' => 'yes'],
        ]);

        $this->add_control('recaptcha_secret_key', [
            'label'     => __('🔒 Secret Key', 'form-man'),
            'type'      => Controls_Manager::TEXT,
            'condition' => ['enable_recaptcha' => 'yes'],
        ]);

        $this->end_controls_section();

        // ─── Section 7: Presets & Animation ───
        $this->start_controls_section('section_presets', [
            'label' => __('🎨 قالب و انیمیشن', 'form-man'),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('form_preset', [
            'label'   => __('✨ انتخاب قالب', 'form-man'),
            'type'    => Controls_Manager::SELECT,
            'default' => 'modern',
            'options' => [
                'modern'     => __('🎯 مدرن (پیش‌فرض)', 'form-man'),
                'minimal'    => __('🌿 مینیمال', 'form-man'),
                'glass'      => __('🔮 شیشه‌ای (Glass)', 'form-man'),
                'neumorph'   => __('🌫️ نئومورفیک', 'form-man'),
                'dark'       => __('🌙 تاریک', 'form-man'),
                'gradient'   => __('🌈 گرادیانت', 'form-man'),
                'bordered'   => __('📐 خط‌دار', 'form-man'),
                'material'   => __('🎨 Material Design', 'form-man'),
                'retro'      => __('📻 رترو', 'form-man'),
                'cyberpunk'  => __('🤖 سایبرپانک', 'form-man'),
                'pastel'     => __('🧁 پاستلی', 'form-man'),
            ],
        ]);

        $this->add_control('entrance_animation', [
            'label'   => __('🎭 انیمیشن ورود فیلدها', 'form-man'),
            'type'    => Controls_Manager::SELECT,
            'default' => 'fade-up',
            'options' => [
                'none'      => __('بدون', 'form-man'),
                'fade-up'   => __('محو + بالا', 'form-man'),
                'fade-left' => __('محو + چپ', 'form-man'),
                'zoom-in'   => __('زوم این', 'form-man'),
                'bounce'    => __('پرش', 'form-man'),
                'flip'      => __('چرخش', 'form-man'),
                'slide'     => __('اسلاید', 'form-man'),
            ],
        ]);

        $this->end_controls_section();

        // ═══════════════════════════════════════════════════════════
        // 🎨 TAB 2: STYLE
        // ═══════════════════════════════════════════════════════════

        // ─── Style: Container ───
        $this->start_controls_section('style_container', [
            'label' => __('📦 کانتینر فرم', 'form-man'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name'     => 'container_bg',
            'selector' => '{{WRAPPER}} .fm-form',
        ]);

        $this->add_responsive_control('container_padding', [
            'label' => __('Padding', 'form-man'),
            'type'  => Controls_Manager::DIMENSIONS,
            'selectors' => [
                '{{WRAPPER}} .fm-form' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('container_radius', [
            'label' => __('Border Radius', 'form-man'),
            'type'  => Controls_Manager::DIMENSIONS,
            'selectors' => [
                '{{WRAPPER}} .fm-form' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name'     => 'container_shadow',
            'selector' => '{{WRAPPER}} .fm-form',
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name'     => 'container_border',
            'selector' => '{{WRAPPER}} .fm-form',
        ]);

        $this->end_controls_section();

        // ─── Style: Fields ───
        $this->start_controls_section('style_fields', [
            'label' => __('🎯 فیلدها', 'form-man'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name'     => 'field_typography',
            'selector' => '{{WRAPPER}} .fm-input, {{WRAPPER}} .fm-select, {{WRAPPER}} .fm-textarea',
        ]);

        $this->add_control('field_text_color', [
            'label'     => __('رنگ متن', 'form-man'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .fm-input, {{WRAPPER}} .fm-select, {{WRAPPER}} .fm-textarea' => 'color: {{VALUE}};',
            ],
        ]);

        $this->add_control('field_placeholder_color', [
            'label'     => __('رنگ Placeholder', 'form-man'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .fm-input::placeholder, {{WRAPPER}} .fm-textarea::placeholder' => 'color: {{VALUE}}; opacity: 1;',
            ],
        ]);

        $this->add_group_control(Group_Control_Background::get_type(), [
            'name'     => 'field_bg',
            'selector' => '{{WRAPPER}} .fm-input, {{WRAPPER}} .fm-select, {{WRAPPER}} .fm-textarea',
        ]);

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name'     => 'field_border',
            'selector' => '{{WRAPPER}} .fm-input, {{WRAPPER}} .fm-select, {{WRAPPER}} .fm-textarea',
        ]);

        $this->add_control('field_border_radius', [
            'label' => __('Border Radius', 'form-man'),
            'type'  => Controls_Manager::SLIDER,
            'range' => ['px' => ['min' => 0, 'max' => 50]],
            'selectors' => [
                '{{WRAPPER}} .fm-input, {{WRAPPER}} .fm-select, {{WRAPPER}} .fm-textarea' => 'border-radius: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_responsive_control('field_padding', [
            'label' => __('Padding', 'form-man'),
            'type'  => Controls_Manager::DIMENSIONS,
            'selectors' => [
                '{{WRAPPER}} .fm-input, {{WRAPPER}} .fm-select, {{WRAPPER}} .fm-textarea' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]);

        $this->add_control('field_focus_heading', [
            'label'     => __('🎯 حالت فوکوس', 'form-man'),
            'type'      => Controls_Manager::HEADING,
            'separator' => 'before',
        ]);

        $this->add_control('field_focus_border_color', [
            'label'     => __('رنگ حاشیه فوکوس', 'form-man'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .fm-input:focus, {{WRAPPER}} .fm-textarea:focus, {{WRAPPER}} .fm-select:focus' => 'border-color: {{VALUE}};',
            ],
        ]);

        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name'     => 'field_focus_shadow',
            'selector' => '{{WRAPPER}} .fm-input:focus, {{WRAPPER}} .fm-textarea:focus, {{WRAPPER}} .fm-select:focus',
        ]);

        $this->end_controls_section();

        // ─── Style: Labels ───
        $this->start_controls_section('style_labels', [
            'label' => __('🏷️ لیبل‌ها', 'form-man'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name'     => 'label_typography',
            'selector' => '{{WRAPPER}} .fm-label',
        ]);

        $this->add_control('label_color', [
            'label'     => __('رنگ', 'form-man'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .fm-label' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('required_color', [
            'label'     => __('رنگ ستاره', 'form-man'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .fm-required' => 'color: {{VALUE}};'],
        ]);

        $this->add_responsive_control('label_spacing', [
            'label' => __('فاصله از فیلد', 'form-man'),
            'type'  => Controls_Manager::SLIDER,
            'range' => ['px' => ['min' => 0, 'max' => 50]],
            'selectors' => ['{{WRAPPER}} .fm-label' => 'margin-bottom: {{SIZE}}{{UNIT}};'],
        ]);

        $this->end_controls_section();

        // ─── Style: Button ───
        $this->start_controls_section('style_button', [
            'label' => __('🚀 دکمه ارسال', 'form-man'),
            'tab'   => Controls_Manager::TAB_STYLE,
        ]);

        $this->add_group_control(Group_Control_Typography::get_type(), [
            'name'     => 'btn_typography',
            'selector' => '{{WRAPPER}} .fm-submit',
        ]);

        $this->start_controls_tabs('btn_tabs');

        $this->start_controls_tab('btn_normal', ['label' => __('عادی', 'form-man')]);
        $this->add_control('btn_text_color', [
            'label'     => __('رنگ متن', 'form-man'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .fm-submit' => 'color: {{VALUE}};'],
        ]);
        $this->add_group_control(Group_Control_Background::get_type(), [
            'name'     => 'btn_bg',
            'selector' => '{{WRAPPER}} .fm-submit',
        ]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name'     => 'btn_shadow',
            'selector' => '{{WRAPPER}} .fm-submit',
        ]);
        $this->add_group_control(Group_Control_Text_Shadow::get_type(), [
            'name'     => 'btn_text_shadow',
            'selector' => '{{WRAPPER}} .fm-submit',
        ]);
        $this->end_controls_tab();

        $this->start_controls_tab('btn_hover', ['label' => __('هاور', 'form-man')]);
        $this->add_control('btn_text_color_hover', [
            'label'     => __('رنگ متن', 'form-man'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .fm-submit:hover' => 'color: {{VALUE}};'],
        ]);
        $this->add_group_control(Group_Control_Background::get_type(), [
            'name'     => 'btn_bg_hover',
            'selector' => '{{WRAPPER}} .fm-submit:hover',
        ]);
        $this->add_group_control(Group_Control_Box_Shadow::get_type(), [
            'name'     => 'btn_shadow_hover',
            'selector' => '{{WRAPPER}} .fm-submit:hover',
        ]);
        $this->add_control('btn_hover_animation', [
            'label' => __('انیمیشن هاور', 'form-man'),
            'type'  => Controls_Manager::HOVER_ANIMATION,
        ]);
        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(Group_Control_Border::get_type(), [
            'name'      => 'btn_border',
            'selector'  => '{{WRAPPER}} .fm-submit',
            'separator' => 'before',
        ]);

        $this->add_control('btn_radius', [
            'label' => __('Border Radius', 'form-man'),
            'type'  => Controls_Manager::SLIDER,
            'range' => ['px' => ['min' => 0, 'max' => 100]],
            'selectors' => ['{{WRAPPER}} .fm-submit' => 'border-radius: {{SIZE}}{{UNIT}};'],
        ]);

        $this->add_responsive_control('btn_padding', [
            'label' => __('Padding', 'form-man'),
            'type'  => Controls_Manager::DIMENSIONS,
            'selectors' => ['{{WRAPPER}} .fm-submit' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
        ]);

        $this->end_controls_section();

        // ─── Style: Multi-Step Progress Bar ───
        $this->start_controls_section('style_progress', [
            'label'     => __('📊 نوار پیشرفت', 'form-man'),
            'tab'       => Controls_Manager::TAB_STYLE,
            'condition' => ['form_layout' => 'multi-step'],
        ]);

        $this->add_control('progress_bg_color', [
            'label'     => __('رنگ پس‌زمینه', 'form-man'),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#e5e7eb',
            'selectors' => ['{{WRAPPER}} .fm-progress-bar' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_control('progress_fill_color', [
            'label'     => __('رنگ پیشرفت', 'form-man'),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#6366f1',
            'selectors' => ['{{WRAPPER}} .fm-progress-fill' => 'background-color: {{VALUE}};'],
        ]);

        $this->add_control('progress_height', [
            'label' => __('ارتفاع', 'form-man'),
            'type'  => Controls_Manager::SLIDER,
            'range' => ['px' => ['min' => 2, 'max' => 20]],
            'default' => ['size' => 6],
            'selectors' => [
                '{{WRAPPER}} .fm-progress-bar' => 'height: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .fm-progress-fill' => 'height: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->add_control('progress_radius', [
            'label' => __('Border Radius', 'form-man'),
            'type'  => Controls_Manager::SLIDER,
            'range' => ['px' => ['min' => 0, 'max' => 50]],
            'default' => ['size' => 10],
            'selectors' => [
                '{{WRAPPER}} .fm-progress-bar, {{WRAPPER}} .fm-progress-fill' => 'border-radius: {{SIZE}}{{UNIT}};',
            ],
        ]);

        $this->end_controls_section();
    }

    /**
     * 🎬 رندر نهایی فرم
     */
    protected function render() {
        $s = $this->get_settings_for_display();
        $form_id = 'fm-' . $this->get_id();
        $preset = !empty($s['form_preset']) ? $s['form_preset'] : 'modern';
        $animation = !empty($s['entrance_animation']) ? $s['entrance_animation'] : 'none';
        $is_multi = ($s['form_layout'] === 'multi-step');
        $has_floating = ($s['enable_floating_labels'] === 'yes');

        $form_classes = ['fm-form', 'fm-preset-' . esc_attr($preset)];
        if ($is_multi) $form_classes[] = 'fm-multi-step';
        if ($has_floating) $form_classes[] = 'fm-floating';
        ?>
        <form class="<?php echo esc_attr(implode(' ', $form_classes)); ?>"
              id="<?php echo esc_attr($form_id); ?>"
              method="POST"
              data-form-id="<?php echo esc_attr($this->get_id()); ?>"
              data-form-name="<?php echo esc_attr($s['form_name']); ?>"
              data-ajax="<?php echo esc_attr($s['enable_ajax']); ?>"
              data-redirect="<?php echo esc_url(!empty($s['redirect_url']['url']) ? $s['redirect_url']['url'] : ''); ?>"
              data-success="<?php echo esc_attr($s['success_msg']); ?>"
              data-error="<?php echo esc_attr($s['error_msg']); ?>"
              data-loading="<?php echo esc_attr($s['submit_loading_text']); ?>"
              data-auto-save="<?php echo esc_attr($s['enable_auto_save']); ?>"
              data-validation-msg="<?php echo esc_attr($s['validation_msg']); ?>">

            <?php wp_nonce_field('form_man_nonce_action', 'form_man_nonce'); ?>
            <input type="hidden" name="form_name" value="<?php echo esc_attr($s['form_name']); ?>">
            <input type="hidden" name="form_widget_id" value="<?php echo esc_attr($this->get_id()); ?>">

            <?php if ($s['enable_honeypot'] === 'yes') : ?>
                <input type="text" name="fm_website_url" style="position:absolute;left:-9999px;" tabindex="-1" autocomplete="off">
            <?php endif; ?>

            <?php if ($is_multi) : ?>
                <div class="fm-progress-wrap">
                    <div class="fm-progress-bar">
                        <div class="fm-progress-fill" style="width: 0%;"></div>
                    </div>
                    <div class="fm-step-counter">
                        <span class="fm-current-step">1</span> / <span class="fm-total-steps">1</span>
                    </div>
                </div>
            <?php endif; ?>

            <div class="fm-fields">
                <?php if (!empty($s['form_fields'])) :
                    $current_step = 1;
                    $total_steps = 1;
                    if ($is_multi) {
                        foreach ($s['form_fields'] as $f) {
                            $step = !empty($f['field_step']) ? (int)$f['field_step'] : 1;
                            if ($step > $total_steps) $total_steps = $step;
                        }
                    }
                    foreach ($s['form_fields'] as $i => $f) :
                        $fid = $form_id . '-' . $i;
                        $req = ($f['field_required'] === 'yes');
                        $width = !empty($f['field_width']) ? $f['field_width'] : '100';
                        $field_classes = ['fm-field', 'fm-width-' . $width];
                        if ($animation !== 'none') $field_classes[] = 'fm-anim-' . $animation;

                        // Conditional Logic data attributes
                        $cond_data = '';
                        if (!empty($f['conditional_enable']) && $f['conditional_enable'] === 'yes') {
                            $cond_data = ' data-conditional="yes"'
                                . ' data-cond-show="' . esc_attr($f['conditional_show']) . '"'
                                . ' data-cond-field="' . esc_attr($f['conditional_field']) . '"'
                                . ' data-cond-operator="' . esc_attr($f['conditional_operator']) . '"'
                                . ' data-cond-value="' . esc_attr($f['conditional_value'] ?? '') . '"';
                            $field_classes[] = 'fm-conditional';
                        }

                        // Validation data attributes
                        $valid_data = '';
                        if (!empty($f['field_min_length'])) $valid_data .= ' data-min="' . esc_attr($f['field_min_length']) . '"';
                        if (!empty($f['field_max_length'])) $valid_data .= ' data-max="' . esc_attr($f['field_max_length']) . '"';
                        if (!empty($f['field_pattern'])) $valid_data .= ' data-pattern="' . esc_attr($f['field_pattern']) . '"';
                        if (!empty($f['field_custom_error'])) $valid_data .= ' data-custom-error="' . esc_attr($f['field_custom_error']) . '"';

                        $step = !empty($f['field_step']) ? (int)$f['field_step'] : 1;
                        $step_attr = $is_multi ? ' data-step="' . $step . '"' : '';
                        $step_class = $is_multi ? ' fm-step-' . $step : '';
                        if ($is_multi && $step !== 1) $field_classes[] = 'fm-hidden';
                ?>
                <div class="<?php echo esc_attr(implode(' ', $field_classes) . $step_class); ?>"<?php echo $cond_data . $valid_data . $step_attr; ?>>
                    <?php if (!empty($f['field_label']) && !in_array($f['field_type'], ['checkbox', 'hidden', 'html'])) : ?>
                        <label class="fm-label" for="<?php echo esc_attr($fid); ?>">
                            <?php echo esc_html($f['field_label']); ?>
                            <?php if ($req) echo '<span class="fm-required">*</span>'; ?>
                        </label>
                    <?php endif; ?>

                    <div class="fm-input-wrap">
                        <?php if (!empty($f['field_icon'])) : ?>
                            <span class="fm-icon"><?php echo esc_html($f['field_icon']); ?></span>
                        <?php endif; ?>

                        <?php
                        $required_attr = $req ? 'required' : '';
                        $placeholder = !empty($f['field_placeholder']) ? 'placeholder="' . esc_attr($f['field_placeholder']) . '"' : '';
                        $name = 'fields[' . $i . ']';

                        if ($f['field_type'] === 'textarea') : ?>
                            <textarea id="<?php echo esc_attr($fid); ?>" name="<?php echo $name; ?>" class="fm-textarea" <?php echo $placeholder . ' ' . $required_attr; ?>></textarea>
                        <?php elseif ($f['field_type'] === 'select') : ?>
                            <select id="<?php echo esc_attr($fid); ?>" name="<?php echo $name; ?>" class="fm-select" <?php echo $required_attr; ?>>
                                <option value=""><?php echo esc_html($f['field_placeholder'] ?: __('انتخاب کنید...', 'form-man')); ?></option>
                                <?php if (!empty($f['field_options'])) :
                                    foreach (explode("\n", $f['field_options']) as $opt) :
                                        $opt = trim($opt);
                                        if ($opt) echo '<option value="' . esc_attr($opt) . '">' . esc_html($opt) . '</option>';
                                    endforeach;
                                endif; ?>
                            </select>
                        <?php elseif ($f['field_type'] === 'radio' && !empty($f['field_options'])) : ?>
                            <div class="fm-radio-group">
                                <?php foreach (explode("\n", $f['field_options']) as $j => $opt) :
                                    $opt = trim($opt); if (!$opt) continue; ?>
                                    <label class="fm-radio-label">
                                        <input type="radio" name="<?php echo $name; ?>" value="<?php echo esc_attr($opt); ?>" <?php echo $required_attr; ?>>
                                        <span><?php echo esc_html($opt); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php elseif ($f['field_type'] === 'checkbox' && !empty($f['field_options'])) : ?>
                            <div class="fm-checkbox-group">
                                <?php foreach (explode("\n", $f['field_options']) as $j => $opt) :
                                    $opt = trim($opt); if (!$opt) continue; ?>
                                    <label class="fm-checkbox-label">
                                        <input type="checkbox" name="<?php echo $name; ?>[]" value="<?php echo esc_attr($opt); ?>">
                                        <span><?php echo esc_html($opt); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php elseif ($f['field_type'] === 'file') : ?>
                            <div class="fm-file-drop">
                                <input type="file" id="<?php echo esc_attr($fid); ?>" name="<?php echo $name; ?>" class="fm-file" <?php echo $required_attr; ?>>
                                <label for="<?php echo esc_attr($fid); ?>" class="fm-file-label">
                                    <span class="fm-file-icon">📎</span>
                                    <span class="fm-file-text"><?php echo esc_html($f['field_placeholder'] ?: __('فایل را اینجا بکشید یا کلیک کنید', 'form-man')); ?></span>
                                </label>
                            </div>
                        <?php elseif ($f['field_type'] === 'range') : ?>
                            <input type="range" id="<?php echo esc_attr($fid); ?>" name="<?php echo $name; ?>" class="fm-range" min="0" max="100" value="50">
                            <span class="fm-range-value">50</span>
                        <?php elseif ($f['field_type'] === 'color') : ?>
                            <input type="color" id="<?php echo esc_attr($fid); ?>" name="<?php echo $name; ?>" class="fm-color" value="#6366f1">
                        <?php elseif ($f['field_type'] === 'rating') : ?>
                            <div class="fm-rating" data-name="<?php echo $name; ?>">
                                <?php for ($r = 5; $r >= 1; $r--) : ?>
                                    <input type="radio" id="<?php echo esc_attr($fid . '-' . $r); ?>" name="<?php echo $name; ?>" value="<?php echo $r; ?>">
                                    <label for="<?php echo esc_attr($fid . '-' . $r); ?>">★</label>
                                <?php endfor; ?>
                            </div>
                        <?php elseif ($f['field_type'] === 'hidden') : ?>
                            <input type="hidden" name="<?php echo $name; ?>" value="<?php echo esc_attr($f['field_hidden_value'] ?? ''); ?>">
                        <?php elseif ($f['field_type'] === 'html') : ?>
                            <div class="fm-html-content"><?php echo $f['field_html_content'] ?? ''; ?></div>
                        <?php else : ?>
                            <input type="<?php echo esc_attr($f['field_type']); ?>" id="<?php echo esc_attr($fid); ?>" name="<?php echo $name; ?>" class="fm-input" <?php echo $placeholder . ' ' . $required_attr; ?>>
                        <?php endif; ?>

                        <span class="fm-field-error"></span>
                    </div>
                </div>
                <?php endforeach;
                    if ($is_multi) : ?>
                        <div class="fm-step-nav">
                            <button type="button" class="fm-prev-step fm-step-btn">← قبلی</button>
                            <button type="button" class="fm-next-step fm-step-btn">بعدی →</button>
                        </div>
                    <?php endif;
                endif; ?>
            </div>

            <div class="fm-submit-wrap">
                <button type="submit" class="fm-submit <?php echo esc_attr($s['btn_hover_animation'] ? 'elementor-animation-' . $s['btn_hover_animation'] : ''); ?>">
                    <span class="fm-btn-icon"><?php echo esc_html($s['submit_icon']); ?></span>
                    <span class="fm-btn-text"><?php echo esc_html($s['submit_text']); ?></span>
                </button>
            </div>

            <div class="fm-message" style="display:none;"></div>
        </form>
        <?php
    }
}
