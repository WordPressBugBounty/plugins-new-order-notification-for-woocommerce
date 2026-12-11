<?php
if (!defined('ABSPATH')) exit;

class NONW_Render_Fields
{

    public static function text($args)
    {
        $opt = getNewOrderNotificationSettings();
        $value = $opt[$args['label_for']] ?? '';
        echo "<input id='" . esc_attr($args['label_for']) . "' type='text' name='nonw_settings[" . esc_attr($args['label_for']) . "]' value='" . esc_attr($value) . "' class='regular-text'>";
    }

    public static function number($args)
    {
        $opt = getNewOrderNotificationSettings();
        $value = $opt[$args['label_for']] ?? '';

        $min = $args['min'] ?? 1;
        $max = $args['max'] ?? '';

        echo "<input id='" . esc_attr($args['label_for']) . "' type='number' min='" . esc_attr($min) . "' max='" . esc_attr($max) . "'
               name='nonw_settings[" . esc_attr($args['label_for']) . "]'
               value='" . esc_attr($value) . "' 
               class='small-text'>";
    }

    public static function multi_checkbox_statuses()
    {
        $opt = getNewOrderNotificationSettings();
        $selected = $opt['statuses'] ?? [];

        foreach (wc_get_order_statuses() as $key => $label) {
            $checked = in_array($key, $selected) ? 'checked' : '';
            echo "<label><input type='checkbox' name='nonw_settings[statuses][]' value='" . esc_attr($key) . "' {$checked}> " . esc_html($label) . "</label><br>";
        }
    }

    public static function multi_select_roles()
    {
        $opt = getNewOrderNotificationSettings();
        $selected = $opt['roles'] ?? [];
        $roles = wp_roles()->roles;

        echo "<select aria-label='" . esc_attr__('Allowed User Roles', 'new-order-notification-for-woocommerce') . "' multiple name='nonw_settings[roles][]' style='height:140px;width:280px;'>";
        foreach ($roles as $key => $role) {
            $sel = in_array($key, $selected) ? 'selected' : '';
            echo "<option value='" . esc_attr($key) . "' {$sel}>" . esc_html($role['name']) . "</option>";
        }
        echo "</select>";
    }

    public static function multi_select_products()
    {
        $opt = getNewOrderNotificationSettings();
        $selected = $opt['product_ids'] ?? [];

        echo '<div class="nonw-product-picker"><select id="nonw-product-ids" class="nonw-product-search" multiple="multiple" name="nonw_settings[product_ids][]" style="width:100%" data-action="nonw_search_products" data-limit="20" data-minimum_input_length="1" data-allow_clear="true" data-placeholder="' . esc_attr__('Search products by name, SKU or ID', 'new-order-notification-for-woocommerce') . '" aria-label="' . esc_attr__('Product filter', 'new-order-notification-for-woocommerce') . '" aria-describedby="nonw-product-help">';
        // Only resolve saved selections; never load the entire catalog on page load.
        foreach ($selected as $id) {
            $product = wc_get_product($id);
            $label = $product ? wp_strip_all_tags(rawurldecode($product->get_formatted_name()))
                : sprintf(__('Product #%d (unavailable)', 'new-order-notification-for-woocommerce'), $id);
            echo '<option value="' . esc_attr($id) . '" selected="selected">' . esc_html($label) . '</option>';
        }
        echo '</select></div>';
        echo '<p id="nonw-product-help" class="description">' . esc_html__('Search and select products or variations. Leave empty to include all products.', 'new-order-notification-for-woocommerce') . '</p>';
    }
}
