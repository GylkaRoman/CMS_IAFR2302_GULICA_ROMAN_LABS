
<?php get_header(); ?>

<main class="page-content">

    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>

            <article>

                <h1><?php the_title(); ?></h1>

                <div class="page-text">
                    <?php the_content(); ?>
                </div>

            </article>

            <?php comments_template(); ?>

        <?php endwhile; ?>

    <?php endif; ?>

    <?php get_sidebar(); ?>

</main>

<?php get_footer(); ?>
