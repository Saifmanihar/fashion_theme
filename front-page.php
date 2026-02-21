<?php get_header(); ?>

<?php
// Get the Theme Settings page ID
$settings_id = null;
$query = new WP_Query(array(
    'post_type' => 'page',
    'title' => 'Theme Settings',
    'posts_per_page' => 1
));

if($query->have_posts()) {
    while($query->have_posts()) {
        $query->the_post();
        $settings_id = get_the_ID();
    }
    wp_reset_postdata();
}

if(!$settings_id) {
    echo '<p style="color:red; padding:20px;">Please create a page called "Theme Settings" with your ACF fields.</p>';
    get_footer();
    return;
}

// Get hero fields
$hero_image = get_field('hero_image', $settings_id);
$hero_heading = get_field('hero_heading', $settings_id);
$hero_subheading = get_field('hero_subheading', $settings_id);
$hero_button_text = get_field('hero_button_text', $settings_id);
$hero_button_link = get_field('hero_button_link', $settings_id);
?>

<!-- Hero Section with Grey Background -->
<section class="hero-section">
    <!-- Text Container with Grey BG -->
    <div class="hero-text-container">
        <div class="hero-content">
            <h1><?php echo $hero_heading ?: 'FIND CLOTHES THAT MATCHES YOUR STYLE'; ?></h1>
            <p><?php echo $hero_subheading ?: 'Browse through our diverse range of meticulously crafted garments, designed to bring out your individuality and cater to your sense of style.'; ?></p>
            
            <?php if($hero_button_text): ?>
                <a href="<?php echo esc_url($hero_button_link ?: '#'); ?>" class="btn">
                    <?php echo $hero_button_text; ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Stats Section - Directly Below Text -->
    <div class="stats-container">
        <div class="stat-item">
            <span class="stat-number">200+</span>
            <span class="stat-label">International Brands</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">2,000+</span>
            <span class="stat-label">High-Quality Products</span>
        </div>
        <div class="stat-item">
            <span class="stat-number">30,000+</span>
            <span class="stat-label">Happy Customers</span>
        </div>
    </div>

    <!-- Hero Image -->
    <?php if($hero_image): ?>
        <div class="hero-image-container">
            <img src="<?php echo esc_url($hero_image['url']); ?>" 
                 alt="<?php echo esc_attr($hero_image['alt']); ?>"
                 class="hero-image">
        </div>
    <?php endif; ?>
</section>

<!-- Brand Logos Section -->
<?php 
if(function_exists('the_field')): 
    $logos = get_field('brand_logos', $settings_id);
    if($logos): 
?>
<section class="brand-logos">
    <?php 
    // The plugin might output the gallery directly, but we'll loop safely
    if(is_array($logos)):
        foreach($logos as $logo):
            $image_url = is_array($logo) ? $logo['url'] : $logo;
            $alt = is_array($logo) ? $logo['alt'] : '';
    ?>
        <div class="logo-item">
            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($alt); ?>">
        </div>
    <?php 
        endforeach;
    else:
        // If it's a gallery shortcode or direct output
        echo $logos;
    endif;
    ?>
</section>
<?php endif; endif; ?>

<!-- New Arrivals Section -->
<?php 
$new_arrivals_cat = get_field('new_arrivals_category', $settings_id);
if($new_arrivals_cat):
    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 2,
        'cat'            => $new_arrivals_cat,
        'orderby'        => 'date',
        'order'          => 'DESC'
    );
    $products = new WP_Query($args);
    if($products->have_posts()):
?>
<section class="new-arrivals">
    <h2 class="section-title">NEW ARRIVALS</h2>
    <div class="products-grid">
        <?php while($products->have_posts()): $products->the_post(); 
            // Get ACF fields
            $price      = get_field('price');
            $sale_price = get_field('sale_price');
            $rating     = get_field('rating') ?: 4.5;
            $reviews    = get_field('review_count') ?: 5;
        ?>
        <div class="product-card">
            <?php if(has_post_thumbnail()): ?>
                <?php the_post_thumbnail('medium'); // Adjust size as needed ?>
            <?php endif; ?>
            <h3><?php the_title(); ?></h3>
            <div class="rating">
                <span class="stars"><?php echo str_repeat('★', round($rating)); ?></span>
                <span class="rating-text"><?php echo number_format($rating, 1); ?>/5</span>
            </div>
            <div class="price">
                <?php if($sale_price && $sale_price < $price): ?>
                    <span class="sale-price">$<?php echo esc_html($sale_price); ?></span>
                    <span class="original-price">$<?php echo esc_html($price); ?></span>
                    <?php 
                    $discount = round((($price - $sale_price) / $price) * 100);
                    if($discount > 0): ?>
                        <span class="discount">-<?php echo $discount; ?>%</span>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="regular-price">$<?php echo esc_html($price); ?></span>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; wp_reset_postdata(); ?>
    </div>
    <div class="view-all">
        <a href="<?php echo esc_url(get_category_link($new_arrivals_cat)); ?>" class="view-all-btn">View All</a>
    </div>
</section>
<?php endif; endif; ?>

<?php get_footer(); ?>