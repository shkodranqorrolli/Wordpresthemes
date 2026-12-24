
<?php

// Marrim 5 postimet më të fundit nga WordPress
$recent_posts = wp_get_recent_posts(array(
    'numberposts' => 5,
    'post_status' => 'publish'
));

?>

<!-- Recent Posts Sidebar -->
<div class="recent-posts">

    <!-- Titulli i Sidebar-it -->
    <h3>Recent Posts</h3>

    <!-- Lista e postimeve -->
    <ul>

        <?php foreach ($recent_posts as $post) : ?>

            <li>
                <!-- Shfaqim titullin e postimit me link -->
                <a href="<?php echo esc_url(get_permalink($post['ID'])); ?>">
                    <?php echo esc_html($post['post_title']); ?>
                </a>
            </li>

        <?php endforeach; ?>

    </ul>

</div>
