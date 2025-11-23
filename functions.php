<?php
/**
 * Suntsu Assessment Theme functions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Enqueue scripts and styles.
 */
function suntsu_assessment_enqueue_assets() {
    $theme_version = wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'suntsu-assessment-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        $theme_version
    );

    wp_enqueue_script(
        'suntsu-assessment-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array( 'jquery' ),
        $theme_version,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'suntsu_assessment_enqueue_assets' );

/**
 * Theme setup.
 */
function suntsu_assessment_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    register_nav_menus(
        array(
            'primary' => __( 'Primary Menu', 'suntsu-assessment' ),
        )
    );
}
add_action( 'after_setup_theme', 'suntsu_assessment_setup' );

/* ============================================================
   VR: Static Product Data Array
   ============================================================ */

$suntsu_products = array(
    array(
        'name'         => 'IC MPU 200MHZ 144TQFP',
        'manufacturer' => 'Intel',
        'category'     => 'Microprocessors',
        'in_stock'     => true,
    ),
    array(
        'name'         => 'IC MPU OMAP-35XX 600MHZ 515FCBGA',
        'manufacturer' => 'Texas Instruments',
        'category'     => 'Microprocessors',
        'in_stock'     => true,
    ),
    array(
        'name'         => 'OPAMP GP 4 CIRCUIT',
        'manufacturer' => 'TAEJIN Technology',
        'category'     => 'Amplifiers',
        'in_stock'     => true,
    ),
    array(
        'name'         => 'AUDIO AMPLIFIER, 1CH',
        'manufacturer' => 'TAEJIN Technology',
        'category'     => 'Amplifiers',
        'in_stock'     => true,
    ),
    array(
        'name'         => '3.2mm x 2.5mm Ceramic SMD 6 Pad Oscillator',
        'manufacturer' => 'Suntsu Electronics, Inc.',
        'category'     => 'Oscillators',
        'in_stock'     => true,
    ),
    array(
        'name'         => '2.0mm x 1.6mm Ceramic SMD 4 Pad Oscillator',
        'manufacturer' => 'Suntsu Electronics, Inc.',
        'category'     => 'Oscillators',
        'in_stock'     => true,
    ),
    array(
        'name'         => 'OPAMP GP 2 CIRCUIT',
        'manufacturer' => 'TAEJIN Technology',
        'category'     => 'Amplifiers',
        'in_stock'     => true,
    ),
    array(
        'name'         => 'OPAMP GP 1 CIRCUIT',
        'manufacturer' => 'TAEJIN Technology',
        'category'     => 'Amplifiers',
        'in_stock'     => true,
    ),
    array(
        'name'         => 'IC MPU OMAP-35XX 600MHZ 423FCBGA',
        'manufacturer' => 'Texas Instruments',
        'category'     => 'Microprocessors',
        'in_stock'     => false,
    ),
    array(
        'name'         => 'IC MPU 6MHZ 40CDIP',
        'manufacturer' => 'Intel',
        'category'     => 'Microprocessors',
        'in_stock'     => true,
    ),
    array(
        'name'         => '14.0mm x 9.8mm Plastic SMD J-Lead Oscillator',
        'manufacturer' => 'Suntsu Electronics, Inc.',
        'category'     => 'Oscillators',
        'in_stock'     => true,
    ),
    array(
        'name'         => '13.2mm x 13.2mm 8-PIN DIP Oscillator',
        'manufacturer' => 'Suntsu Electronics, Inc.',
        'category'     => 'Oscillators',
        'in_stock'     => false,
    )
);

/* ============================================================
   VR: Filtering Function
   ============================================================ */

function suntsu_get_in_stock_products_by_category( $products, $category ) {
    $filtered = array();

    foreach ( $products as $product ) {

        if (
            strtolower( $product['category'] ) === strtolower( $category ) &&
            ! empty( $product['in_stock'] )
        ) {
            $filtered[] = $product;
        }
    }

    return $filtered;
}

/* ============================================================
   VR: Get unique product categories
   ============================================================ */
function suntsu_get_all_categories() {
    $products = suntsu_get_all_products();
    $categories = array();

    foreach ( $products as $product ) {
        if ( isset( $product['category'] ) ) {
            $categories[] = $product['category'];
        }
    }

    return array_unique( $categories );
}

/* ============================================================
   VR: Make product array accessible globally
   ============================================================ */

function suntsu_get_all_products() {
    global $suntsu_products;
    return $suntsu_products;
}
