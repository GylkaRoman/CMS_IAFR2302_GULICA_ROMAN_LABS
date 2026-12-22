
<?php get_header(); ?>

<main class="archive-page">

    <section class="archive-heading">

        <span>WORDPRESS / ARCHIVE</span>

        <h1>
            <?php the_archive_title(); ?>
        </h1>

        <div>
            <?php the_archive_description(); ?>
        </div>

    </section>

    <section class="archive-posts">

        <?php if (have_posts()) : ?>

            <?php while (have_posts()) : the_post(); ?>

                <article class="post-card">

                    <span class="post-date">
                        <?php echo esc_html(get_the_date()); ?>
                    </span>

                    <h2>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h2>

                    <?php the_excerpt(); ?>

                    <a class="post-link"
                       href="<?php the_permalink(); ?>">
                        Читать далее →
                    </a>

                </article>

            <?php endwhile; ?>

            <?php the_posts_pagination(); ?>

        <?php else : ?>

            <p>Записей в архиве пока нет.</p>

        <?php endif; ?>

    </section>

    <?php get_sidebar(); ?>

</main>

<?php get_footer(); ?>
