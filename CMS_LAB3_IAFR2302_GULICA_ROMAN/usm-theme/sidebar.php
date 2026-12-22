
<aside class="sidebar">

    <h3>О сайте</h3>

    <p>
        Добро пожаловать на мой сайт!
        Здесь публикуются интересные материалы
        о фотографии, творчестве и дизайне.
    </p>

    <div class="sidebar-section">

        <h3>Последние записи</h3>

        <ul>
            <?php
            $sidebar_posts = new WP_Query(array(
                'posts_per_page' => 3,
                'post_status' => 'publish'
            ));

            if ($sidebar_posts->have_posts()) :

                while ($sidebar_posts->have_posts()) :
                    $sidebar_posts->the_post();
            ?>

                    <li>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </li>

            <?php
                endwhile;

            else :
            ?>

                <li>Записей пока нет.</li>

            <?php
            endif;

            wp_reset_postdata();
            ?>
        </ul>

    </div>

</aside>
