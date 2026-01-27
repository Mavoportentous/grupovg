<?php
function grupovg_scripts() {
    // Cargar fuentes de Google (Montserrat y Open Sans como vi en tu HTML)
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;600&display=swap', array(), null );
    
    // Cargar Font Awesome (del CDN que usabas)
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0' );

    // Tus estilos principales
    wp_enqueue_style( 'main-style', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0' );
    wp_enqueue_style( 'responsive-style', get_template_directory_uri() . '/assets/css/responsive.css', array('main-style'), '1.0' );

    // Estilos base de WordPress (opcional, pero recomendado)
    wp_enqueue_style( 'wp-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'grupovg_scripts' );

// Soporte para imágenes destacadas y menús
function grupovg_setup() {
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'title-tag' );
    register_nav_menus( array(
        'primary' => __( 'Menú Principal', 'grupovg' ),
    ) );
}
add_action( 'after_setup_theme', 'grupovg_setup' );
?>