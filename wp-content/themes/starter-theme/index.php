<?php get_header(); ?>

<main class="site-main">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h2>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h2>
                <?php the_excerpt(); ?>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <article class="post">
            <h2><?php esc_html_e('No content yet', 'starter-theme'); ?></h2>
            <p><?php esc_html_e('Add your first post from the WordPress admin dashboard.', 'starter-theme'); ?></p>
        </article>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
