<?php get_header(); ?>

<section class="blog-section" style="padding: 80px 0; background-color: var(--light-bg);">
    <div class="container">
        
        <div class="section-header text-center" style="margin-bottom: 50px;">
            <span class="subtitle">NUESTRO BLOG</span>
            <h2>Últimas Noticias y Artículos</h2>
            <div class="line"></div>
        </div>

        <div class="blog-grid">
            
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                
                <article class="blog-card" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: var(--box-shadow); transition: var(--transition);">
                    
                    <div class="blog-image">
                        <a href="<?php the_permalink(); ?>">
                            <?php 
                            if ( has_post_thumbnail() ) {
                                the_post_thumbnail('medium_large', ['style' => 'width: 100%; height: 250px; object-fit: cover;']);
                            } else {
                                // Imagen por defecto si no hay destacada
                                echo '<img src="' . get_template_directory_uri() . '/assets/img/default.png" style="width: 100%; height: 250px; object-fit: cover;">';
                            }
                            ?>
                        </a>
                    </div>
                    
                    <div class="blog-content" style="padding: 25px;">
                        <span class="date" style="color: var(--secondary-color); font-size: 0.9rem; font-weight: 600;">
                            <?php echo get_the_date(); ?>
                        </span>
                        
                        <h3 style="margin: 10px 0; font-size: 1.2rem;">
                            <a href="<?php the_permalink(); ?>" style="color: var(--primary-color); text-decoration: none;">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                        
                        <p style="color: var(--gray-color); font-size: 0.95rem; line-height: 1.6;">
                            <?php echo wp_trim_words( get_the_excerpt(), 20, '...' ); ?>
                        </p>
                        
                        <a href="<?php the_permalink(); ?>" class="read-more" style="color: var(--secondary-color); font-weight: 600; text-decoration: none; margin-top: 15px; display: inline-block;">
                            Leer más <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                </article>

            <?php endwhile; else : ?>
                <p>No hay entradas publicadas todavía.</p>
            <?php endif; ?>

        </div>
        
        <div class="pagination" style="margin-top: 50px; text-align: center;">
            <?php
            the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => __( '« Anterior', 'grupovg' ),
                'next_text' => __( 'Siguiente »', 'grupovg' ),
            ) );
            ?>
        </div>

    </div>
</section>

<?php get_footer(); ?>