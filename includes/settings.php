<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function wptk_defaults() {
    return array(
        'font' => 'none',
        'frontend_font' => 0,
        'admin_font' => 0,
        'rtl_helpers' => 0,
        'woocommerce' => 0,
        'delete_on_uninstall' => 0,
    );
}

function wptk_sanitize_options( $input ) {
    $input = is_array( $input ) ? $input : array();
    $clean = wptk_defaults();
    if ( isset( $input['font'] ) && is_string( $input['font'] ) && array_key_exists( $input['font'], wptk_font_stacks() ) ) {
        $clean['font'] = $input['font'];
    }
    foreach ( array( 'frontend_font', 'admin_font', 'rtl_helpers', 'woocommerce', 'delete_on_uninstall' ) as $key ) {
        $clean[$key] = isset( $input[$key] ) && ( 1 === $input[$key] || '1' === $input[$key] ) ? 1 : 0;
    }
    return $clean;
}

function wptk_options() {
    return wptk_sanitize_options( get_option( 'wptk_options', array() ) );
}

function wptk_label( $en, $fa ) {
    return wptk_is_persian_locale() ? $fa : $en;
}

function wptk_register_settings() {
    register_setting( 'wptk_settings', 'wptk_options', array(
        'type' => 'array',
        'sanitize_callback' => 'wptk_sanitize_options',
        'default' => wptk_defaults(),
    ) );
}
add_action( 'admin_init', 'wptk_register_settings' );

add_action( 'admin_menu', static function () {
    add_options_page( 'WP Persian Toolkit', 'WP Persian Toolkit', 'manage_options', 'wp-persian-toolkit', 'wptk_settings_page' );
} );

function wptk_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $options = wptk_options();
    $fields = array(
        'frontend_font' => wptk_label( 'Apply font to the public site', 'اعمال فونت در سایت' ),
        'admin_font' => wptk_label( 'Apply font to the admin dashboard', 'اعمال فونت در پیشخوان' ),
        'rtl_helpers' => wptk_label( 'Enable optional RTL/LTR utility classes', 'فعال‌سازی کلاس‌های کمکی راست‌چین و چپ‌چین' ),
        'woocommerce' => wptk_label( 'Translate selected untranslated WooCommerce labels', 'ترجمه عبارت‌های منتخب ترجمه‌نشده ووکامرس' ),
        'delete_on_uninstall' => wptk_label( 'Delete this site’s preferences when uninstalling', 'حذف تنظیمات این سایت هنگام پاک کردن افزونه' ),
    );
    ?>
    <div class="wrap">
        <h1>WP Persian Toolkit</h1>
        <p><?php echo esc_html( wptk_label( 'Enable the helpers you need. All settings are disabled by default; styling and WooCommerce helpers apply only in Persian locales.', 'امکانات مورد نیاز را فعال کنید. همه گزینه‌ها پیش‌فرض غیرفعال‌اند؛ استایل و ترجمه ووکامرس فقط در زبان فارسی اعمال می‌شود.' ) ); ?></p>
        <form action="options.php" method="post">
            <?php settings_fields( 'wptk_settings' ); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="wptk-font"><?php echo esc_html( wptk_label( 'Font family', 'خانواده فونت' ) ); ?></label></th>
                    <td>
                        <select name="wptk_options[font]" id="wptk-font">
                            <?php foreach ( array( 'none' => wptk_label( 'Theme default', 'پیش‌فرض قالب' ), 'system' => 'Tahoma / Arial', 'vazirmatn' => 'Vazirmatn', 'yekan' => 'Yekan Bakh' ) as $value => $label ) : ?>
                                <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $options['font'], $value ); ?>><?php echo esc_html( $label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description"><?php echo esc_html( wptk_label( 'Custom fonts must already be loaded by your theme or another plugin. This toolkit bundles no font files or network requests.', 'فونت سفارشی باید از قبل توسط قالب یا افزونه دیگری بارگذاری شده باشد. این افزونه فایل فونت یا درخواست خارجی ندارد.' ) ); ?></p>
                    </td>
                </tr>
                <?php foreach ( $fields as $key => $label ) : ?>
                    <tr>
                        <th scope="row"><?php echo esc_html( $label ); ?></th>
                        <td><label><input type="checkbox" name="wptk_options[<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( $options[$key], 1 ); ?> /> <?php echo esc_html( wptk_label( 'Enable', 'فعال‌سازی' ) ); ?></label></td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <?php submit_button(); ?>
        </form>
        <h2><?php echo esc_html( wptk_label( 'Digit formatting', 'تبدیل اعداد' ) ); ?></h2>
        <p><code>[wptk_digits]12345[/wptk_digits]</code> → ۱۲۳۴۵</p>
        <p><code>[wptk_digits to="en"]۱۲۳۴۵[/wptk_digits]</code> → 12345</p>
    </div>
    <?php
}
