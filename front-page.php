<?php
/**
 * Front page template
 */

get_header();
?>

<!-- VR: Dynamically load hero background image using theme-relative path -->
<style>
.suntsu-hero {
    background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/hero-bg.jpeg');
}
</style>

<section class="suntsu-hero">
    <div class="container">
        <!-- VR: Hero section content -->
        <h1 class="suntsu-hero__title">Electronic Components & Oscillators</h1>
        <p class="suntsu-hero__subtitle">
            High-precision frequency control products backed by engineering support.
        </p>
        <a href="#product-highlights" class="suntsu-hero__cta">Browse Products</a>
    </div>
</section>

<section class="suntsu-feature-grid">
    <div class="container">
        <!-- VR: Feature cards content -->
        <div class="feature-grid">
            <div class="feature-card">
                <h3 class="feature-card__title">Custom Oscillator Solutions</h3>
                <p class="feature-card__text">
                    Tailored frequency-control products for your exact specifications.
                </p>
            </div>

            <div class="feature-card">
                <h3 class="feature-card__title">Fast Lead Times</h3>
                <p class="feature-card__text">
                    Reliable production and quick delivery to keep your projects on track.
                </p>
            </div>

            <div class="feature-card">
                <h3 class="feature-card__title">Engineering Support</h3>
                <p class="feature-card__text">
                    Work directly with our experts for design guidance and product selection.
                </p>
            </div>
        </div>
    </div>
</section>

<section id="product-highlights" class="suntsu-product-highlights">
    <div class="container">
        <!-- VR: Product highlights section -->
        <h2 class="product-highlights__title">Product Highlights</h2>

        <div class="product-highlights-grid">

            <div class="product-card">
                <h4 class="product-card__name">IC MPU 200MHZ 144TQFP</h4>
                <p class="product-card__category">Microprocessors</p>
                <p class="product-card__code">Part No: 21281CB</p>
            </div>

            <div class="product-card">
                <h4 class="product-card__name">IC MPU OMAP-35XX 600MHZ 515FCBGA</h4>
                <p class="product-card__category">Microprocessors</p>
                <p class="product-card__code">Part No: 3530ECBCAMERCURY</p>
            </div>

            <div class="product-card">
                <h4 class="product-card__name">OPAMP GP 4 CIRCUIT</h4>
                <p class="product-card__category">Amplifiers</p>
                <p class="product-card__code">Part No: LM2902GD</p>
            </div>

            <div class="product-card">
                <h4 class="product-card__name">AUDIO AMPLIFIER, 1CH</h4>
                <p class="product-card__category">Amplifiers</p>
                <p class="product-card__code">Part No: MC34119D</p>
            </div>

            <div class="product-card">
                <h4 class="product-card__name">3.2mm x 2.5mm Ceramic SMD 6 Pad Oscillator</h4>
                <p class="product-card__category">Oscillators</p>
                <p class="product-card__code">Part No: SLO32L1A071-74.250M</p>
            </div>

            <div class="product-card">
                <h4 class="product-card__name">5.0mm x 3.2mm Ceramic SMD 6 Pad Oscillator</h4>
                <p class="product-card__category">Oscillators</p>
                <p class="product-card__code">Part No: SLO53L1A271-125.000M</p>
            </div>

        </div>
    </div>
</section>

<?php
    /* ================================================
       VR: Render filtered in-stock products
       ================================================ */
    
    // Determine selected category (default: Oscillators)
    $selected_category = isset($_GET['category']) ? sanitize_text_field($_GET['category']) : 'Oscillators';

    // Get all products from functions.php
    $all_products = suntsu_get_all_products();

    // This function returns only in-stock products
    $filtered_products = suntsu_get_in_stock_products_by_category($all_products, $selected_category);

?>

<section id="suntsu-product-table" class="suntsu-product-table">
    <div class="container">
        <!-- VR: Simple category dropdown -->
        <form method="GET" action="#suntsu-product-table" class="suntsu-category-filter">
            <label for="category-select">Select Category:</label>
            <select name="category" id="category-select" onchange="this.form.submit()">
                <?php
                    $categories = suntsu_get_all_categories();
                    foreach ($categories as $cat) :
                ?>
                    <option value="<?php echo esc_attr($cat); ?>"
                        <?php selected($selected_category, $cat); ?>>
                        <?php echo esc_html($cat); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <!-- VR: Product Table -->

        <!-- Table heading updates dynamically based on selected category -->
        <h2>In-Stock <?php echo esc_html( $selected_category ); ?></h2>

        <!-- Checking for cases where a category has no products in stock. -->
        <?php if ( ! empty( $filtered_products ) ) : ?>
            <!-- Renders the table if an in-stock product is found for the category. -->
            <table class="suntsu-table">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Manufacturer</th>
                        <th>Category</th>
                        <th>In Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $filtered_products as $product ) : ?>
                        <tr>
                            <td data-label="Product Name"><?php echo esc_html( $product['name'] ); ?></td>
                            <td data-label="Manufacturer"><?php echo esc_html( $product['manufacturer'] ); ?></td>
                            <td data-label="Category"><?php echo esc_html( $product['category'] ); ?></td>
                            <td data-label="In Stock"><?php echo ! empty( $product['in_stock'] ) ? 'Yes' : 'No'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else : ?>

            <!-- Displays the message below if the selected category has no in-stock products. -->
            <p>No in-stock products found for this category.</p>

        <?php endif; ?>
    </div>
</section>

<?php
get_footer();
