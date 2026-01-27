<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <div class="single-hero" style="position: relative; height: 400px; display: flex; align-items: center; justify-content: center; text-align: center; color: white; background-color: var(--primary-color); overflow: hidden;">

            <?php if (has_post_thumbnail()) : ?>
                <div class="hero-bg" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1;">
                    <?php the_post_thumbnail('full', ['style' => 'width: 100%; height: 100%; object-fit: cover; opacity: 0.4;']); ?>
                </div>
            <?php endif; ?>

            <div class="container" style="position: relative; z-index: 2;">
                <span class="post-date" style="display: block; font-size: 1rem; margin-bottom: 10px; color: #cbd5e1;">
                    <?php echo get_the_date(); ?>
                </span>
                <h1 style="font-size: 2.5rem; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px;">
                    <?php the_title(); ?>
                </h1>
                <div class="post-category">
                    <?php the_category(', '); ?>
                </div>
            </div>
        </div>

        <section class="single-content" style="padding: 80px 0; background-color: #fff;">
            <div class="container" style="max-width: 800px; margin: 0 auto;">

                <a href="<?php echo home_url('/blog'); ?>" style="display: inline-flex; align-items: center; gap: 8px; color: var(--secondary-color); text-decoration: none; margin-bottom: 40px; font-weight: 600;">
                    <i class="fas fa-arrow-left"></i> Volver al Blog
                </a>

                <article class="entry-content">
                    <?php the_content(); ?>
                </article>

                <div class="post-navigation" style="margin-top: 60px; padding-top: 40px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between;">
                    <div class="nav-previous">
                        <?php previous_post_link('%link', '<i class="fas fa-chevron-left"></i> Anterior'); ?>
                    </div>
                    <div class="nav-next">
                        <?php next_post_link('%link', 'Siguiente <i class="fas fa-chevron-right"></i>'); ?>
                    </div>
                </div>

            </div>
        </section>

<?php endwhile;
endif; ?>

<?php get_footer(); ?>