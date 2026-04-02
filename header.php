<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php wp_title('|', true, 'right'); bloginfo('name'); ?></title>
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="site-header">
        <div class="header-container">
          <div class="site-logo">
    <a href="<?php echo home_url('/'); ?>" style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
        <img src="<?php echo get_template_directory_uri(); ?>/WhatsApp_Image_2026-03-17_at_2.54.35_PM__1_-removebg-preview.png" alt="Grounded Connections Logo" style="height: 40px; width: auto; object-fit: contain;">
        <span style="color: white; font-family: 'Bell MT', 'Times New Roman', serif; font-weight: 700; font-size: 1.5rem; letter-spacing: -0.5px;">Grounded Connections Ltd</span>
    </a>
</div>

<nav class="header-nav" style="display: flex; align-items: center; gap: 15px;">
    <a href="<?php echo home_url('/about-us'); ?>" style="color: white; text-decoration: none; font-weight: 500; font-size: 0.95rem; opacity: 0.9; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.9'">Why is this different to other apps?</a>
    <a href="https://groundeddate.com" class="login-btn">Log In</a>
    <a href="<?php echo home_url('/join'); ?>" class="join-btn">Join</a>
</nav>
        </div>
    </header>
