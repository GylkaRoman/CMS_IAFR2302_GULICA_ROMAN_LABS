
<?php if (post_password_required()) {
    return;
} ?>

<div class="comments-area">

    <h2>Комментарии</h2>

    <?php if (have_comments()) : ?>

        <ol class="comment-list">

            <?php
            wp_list_comments(array(
                'style' => 'ol',
                'avatar_size' => 40
            ));
            ?>

        </ol>

    <?php else : ?>

        <p>Комментариев пока нет.</p>

    <?php endif; ?>

    <?php
    if (comments_open()) {
        comment_form();
    } else {
        echo '<p>Комментарии закрыты.</p>';
    }
    ?>

</div>
