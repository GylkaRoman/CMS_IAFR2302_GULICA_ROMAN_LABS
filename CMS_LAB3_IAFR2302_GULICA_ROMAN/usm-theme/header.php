
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header class="site-header">

    <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
        <strong>WP_LAB3</strong>
        <span>WP_LAB3 моя работа</span>
    </a>

    <nav class="main-nav">
        <a href="#about">About</a>
        <a href="#work">Work</a>
        <a href="#investment">Investment</a>
        <a href="#journal">Journal</a>
        <a href="#contact">Contact</a>
    </nav>

    <a href="#contact" class="book-button">
        Contacts
    </a>

</header>
