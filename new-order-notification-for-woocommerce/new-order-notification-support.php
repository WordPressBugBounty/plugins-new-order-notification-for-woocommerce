<?php
if (!defined('ABSPATH')) {
    exit;
}

function new_order_notification_support()
{
    if (!nonw_user_can_access()) {
        wp_die(esc_html__('You are not allowed to access this page.', 'new-order-notification-for-woocommerce'));
    }
    $user = wp_get_current_user();
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('New Order Notification for WooCommerce — Support', 'new-order-notification-for-woocommerce'); ?></h1>
        <div class="support-main">
            <p><?php
                /* translators: %s: Current user's display name. */
                echo esc_html(sprintf(__('Hello %s,', 'new-order-notification-for-woocommerce'), $user->display_name ?: $user->user_login));
            ?></p>
            <p><?php esc_html_e('Thank you for using New Order Notification for WooCommerce. Your feedback helps improve the plugin and make it more useful for store owners and their teams.', 'new-order-notification-for-woocommerce'); ?></p>
            <h2><?php esc_html_e('Plugin support and feedback', 'new-order-notification-for-woocommerce'); ?></h2>
            <p><?php esc_html_e('For questions, bug reports, or feature suggestions, please use the WordPress.org support forum. When reporting an issue, include your WordPress, WooCommerce, and plugin versions, along with the steps needed to reproduce the problem. Please do not share passwords or customer information.', 'new-order-notification-for-woocommerce'); ?></p>
            <p><a class="button" href="https://wordpress.org/support/plugin/new-order-notification-for-woocommerce/" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Visit the support forum', 'new-order-notification-for-woocommerce'); ?></a></p>
            <h2><?php esc_html_e('Custom development and professional services', 'new-order-notification-for-woocommerce'); ?></h2>
            <p><?php esc_html_e('If you need plugin customization, custom functionality, or paid WordPress and WooCommerce development services, please contact me through my website to discuss your requirements.', 'new-order-notification-for-woocommerce'); ?></p>
            <p><a class="button" href="https://mrebabi.com/iletisim/" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Discuss your project', 'new-order-notification-for-woocommerce'); ?></a></p>
            <p><?php esc_html_e('You can explore my work and professional background using the links below.', 'new-order-notification-for-woocommerce'); ?></p>
            <div class="support-card">
                <img src="https://avatars.githubusercontent.com/u/40281221" alt="<?php esc_attr_e('Eyup Gulsen, plugin developer', 'new-order-notification-for-woocommerce'); ?>" width="160" height="160" loading="lazy">
                <h2>Eyup Gulsen</h2>
                <p class="support-title"><?php esc_html_e('Software Engineer · WordPress & WooCommerce Developer', 'new-order-notification-for-woocommerce'); ?></p>
                <p>
                    <a class="support" href="https://www.linkedin.com/in/ey%C3%BCp-sabri-g%C3%BCl%C5%9Fen-809837186/" target="_blank" rel="noopener noreferrer"><span class="dashicons dashicons-admin-links" aria-hidden="true"></span><span class="screen-reader-text">LinkedIn</span></a>
                    <a class="support" href="https://mrebabi.com/iletisim/" target="_blank" rel="noopener noreferrer"><span class="dashicons dashicons-email" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e('Contact', 'new-order-notification-for-woocommerce'); ?></span></a>
                    <a class="support" href="https://mrebabi.com/" target="_blank" rel="noopener noreferrer"><span class="dashicons dashicons-admin-site-alt3" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e('Website', 'new-order-notification-for-woocommerce'); ?></span></a>
                </p>
            </div>
        </div>
    </div>
    <?php
}
