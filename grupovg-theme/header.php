<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <header class="header">
        <div class="container">
            <div class="logo">
                <a href="<?php echo home_url(); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.svg" alt="Grupo VG" width="250px">
                </a>
            </div>
            <nav class="nav">
                <ul class="nav-menu">
                    <li><a href="https://www.accesosgrupovg.com/#expertos">Nosotros</a></li>
                    <li><a href="https://www.accesosgrupovg.com/#soluciones">Servicios</a></li>
                    <li><a href="https://www.accesosgrupovg.com/#contacto">Contacto</a></li>
                    <li><a href="<?php echo home_url(); ?>" class="active">Blog</a></li>
                </ul>
                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </nav>
        </div>
    </header>

    <div style="height: 100px; background-color: var(--primary-color);"></div>