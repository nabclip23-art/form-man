<?php
namespace Form_Man\Includes;

use Elementor\Widget_Base;

if (!defined('ABSPATH')) exit;

abstract class Base_Widget extends Widget_Base {

    public function get_categories() {
        return ['form-man-category'];
    }

    /**
     * 🌟 استایل‌های ویجت را به المنتور معرفی می‌کند
     * المنتور این فایل‌ها را فقط در صفحاتی که ویجت استفاده شده لود می‌کند
     */
    public function get_style_depends() {
        $handle = 'fm-' . $this->get_name();
        if (wp_style_is($handle, 'registered')) {
            return [$handle];
        }
        return [];
    }

    /**
     * 🌟 اسکریپت‌های ویجت را به المنتور معرفی می‌کند
     */
    public function get_script_depends() {
        $handle = 'fm-' . $this->get_name();
        if (wp_script_is($handle, 'registered')) {
            return [$handle];
        }
        return [];
    }

    /**
     * ثبت دسته‌بندی در المنتور
     */
    public static function register_category($elements_manager) {
        $elements_manager->add_category(
            'form-man-category',
            [
                'title' => __('فرم من', 'form-man'),
                'icon'  => 'fa fa-plug',
            ]
        );
    }
}

add_action('elementor/elements/categories_registered', ['\Form_Man\Includes\Base_Widget', 'register_category']);
