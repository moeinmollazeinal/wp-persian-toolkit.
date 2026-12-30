<?php
/** Pure formatting utilities; usable by the plugin and standalone tests. */
function wptk_convert_digits( $text, $target = 'fa' ) {
    $latin = array( '0','1','2','3','4','5','6','7','8','9' );
    $persian = array( '۰','۱','۲','۳','۴','۵','۶','۷','۸','۹' );
    $arabic = array( '٠','١','٢','٣','٤','٥','٦','٧','٨','٩' );
    if ( 'en' === $target ) {
        return strtr( $text, array_combine( $persian, $latin ) + array_combine( $arabic, $latin ) );
    }
    return strtr( $text, array_combine( $latin, $persian ) + array_combine( $arabic, $persian ) );
}

function wptk_font_stacks() {
    return array(
        'none' => '',
        'system' => 'Tahoma, Arial, sans-serif',
        'vazirmatn' => '"Vazirmatn", Tahoma, Arial, sans-serif',
        'yekan' => '"Yekan Bakh", Tahoma, Arial, sans-serif',
    );
}

function wptk_woocommerce_dictionary() {
    return array(
        'Filter by price' => 'فیلتر بر اساس قیمت',
        'Clear filters' => 'پاک کردن فیلترها',
        'View cart' => 'مشاهده سبد خرید',
        'Proceed to checkout' => 'ادامه تسویه‌حساب',
        'Return to shop' => 'بازگشت به فروشگاه',
        'Continue shopping' => 'ادامه خرید',
        'Apply coupon' => 'اعمال کد تخفیف',
        'Search products…' => 'جستجوی محصولات…',
    );
}
