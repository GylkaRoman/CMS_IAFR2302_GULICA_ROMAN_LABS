
<?php get_header(); ?>

<main class="single-page">

    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>

            <article class="single-post-content">

                <span class="post-date">
                    <?php echo esc_html(get_the_date()); ?>
                </span>

                <h1><?php the_title(); ?></h1>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <div class="post-content">
                    <?php the_content(); ?>
                </div>

            </article>

            <?php comments_template(); ?>

        <?php endwhile; ?>

    <?php endif; ?>

    <?php get_sidebar(); ?>

</main>

<?php get_footer(); ?>
