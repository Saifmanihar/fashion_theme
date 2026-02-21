<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Integral+CF&family=Poppins:wght@700&family=Satoshi:wght@400;500;700&display=swap" rel="stylesheet">
    <?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Announcement Bar -->
<div class="announcement-bar">
    <p>
        <?php 
        // Get the announcement text
        $query = new WP_Query(array(
            'post_type' => 'page',
            'title' => 'Theme Settings',
            'posts_per_page' => 1
        ));
        
        if($query->have_posts()) {
            while($query->have_posts()) {
                $query->the_post();
                $announcement = get_field('announcement_text');
            }
            wp_reset_postdata();
        }
        
        // Split the text to style "Sign Up Now" differently
        $default_text = 'Sign up and get 20% off to your first order. Sign Up Now';
        $text = $announcement ?: $default_text;
        
        // Find the position of "Sign Up Now"
        $sign_up_pos = strpos($text, 'Sign Up Now');
        
        if($sign_up_pos !== false) {
            $before = substr($text, 0, $sign_up_pos);
            $sign_up = 'Sign Up Now';
            ?>
            <?php echo $before; ?><span class="signup-link"><?php echo $sign_up; ?></span>
            <?php
        } else {
            echo $text;
        }
        ?>
    </p>
</div>

<!-- Header -->
<header class="site-header">
    <div class="header-left">
        <button class="menu-toggle" aria-label="Menu">
            <img src="<?php echo get_template_directory_uri(); ?>/icons/menu.png" alt="Menu">
        </button>

        <div class="logo">
            <h1>SHOP.CO</h1>
        </div>
    </div>
    
    
    <div class="header-right">
        <button class="search-toggle" aria-label="Search">
            <img src="<?php echo get_template_directory_uri(); ?>/icons/search.png" alt="Search">
        </button>
        
        <button class="cart-toggle" aria-label="Cart">
            <img src="<?php echo get_template_directory_uri(); ?>/icons/cart.png" alt="Cart">
        </button>

        <button class="user-toggle" aria-label="User">
            <img src="<?php echo get_template_directory_uri(); ?>/icons/user.png" alt="User">
        </button>
    </div>
</header>