
<?php get_header(); ?>

<main>

    <section class="hero" id="about">

        <div class="hero-title">
            WP3_LAB
        </div>

        <div class="hero-bottom">

            <div class="hero-description">
                <h2>Третья лабораторная по WordPress.</h2>

                <p>
                    Обычное описание для лабораторной работы.
                </p>
            </div>

        </div>

    </section>

    <section class="posts-section">

        <div class="posts-heading">
            <span>БЛОГ / WORDPRESS</span>
            <h2>Последние записи</h2>
            <p>Новости, идеи и творческие материалы.</p>
        </div>

        <div class="posts-grid">

            <?php
            $latest_posts = new WP_Query(array(
                'posts_per_page' => 5,
                'post_status' => 'publish'
            ));

            if ($latest_posts->have_posts()) :

                while ($latest_posts->have_posts()) :
                    $latest_posts->the_post();
            ?>

                    <article class="post-card">

                        <div class="post-number">
                            <?php echo esc_html(get_the_date('d.m.Y')); ?>
                        </div>

                        <h3>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>

                        <div class="post-excerpt">
                            <?php the_excerpt(); ?>
                        </div>

                        <a class="post-link" href="<?php the_permalink(); ?>">
                            Читать далее
                        </a>

                    </article>

            <?php
                endwhile;

            else :
            ?>

                <p>Записей пока нет.</p>

            <?php
            endif;

            wp_reset_postdata();
            ?>

        </div>

    </section>

</main>

<?php get_footer(); ?>
