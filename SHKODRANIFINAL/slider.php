<?php // rreshti i shtuar per slider

// Marrim 5 postimet e fundit që kanë fotografi kryesore // rreshti i shtuar per slider
$args = array( // rreshti i shtuar per slider
    'post_type' => 'post', // rreshti i shtuar per slider
    'posts_per_page' => 5, // rreshti i shtuar per slider
    'post_status' => 'publish', // rreshti i shtuar per slider
    'meta_query' => array( // rreshti i shtuar per slider
        array( // rreshti i shtuar per slider
            'key' => '_thumbnail_id', // rreshti i shtuar per slider
            'compare' => 'EXISTS' // rreshti i shtuar per slider
        ) // rreshti i shtuar per slider
    ), // rreshti i shtuar per slider
    'ignore_sticky_posts' => true // rreshti i shtuar per slider
); // rreshti i shtuar per slider

$slider_query = new WP_Query($args); // rreshti i shtuar per slider

if ($slider_query->have_posts()) : // rreshti i shtuar per slider
    $slide_index = 0; // rreshti i shtuar per slider
?>

<div class="post-slider" aria-label="Postimet e fundit"> <!-- rreshti i shtuar per slider -->

    <div class="slider-container"> <!-- rreshti i shtuar per slider -->

        <?php while ($slider_query->have_posts()) : $slider_query->the_post(); // rreshti i shtuar per slider ?>

            <div class="slider-item <?php echo $slide_index === 0 ? 'active' : ''; ?>"> <!-- rreshti i shtuar per slider -->

                <a href="<?php the_permalink(); ?>"> <!-- rreshti i shtuar per slider -->

                    <?php the_post_thumbnail('banner-image', array('class' => 'slider-image')); // rreshti i shtuar per slider ?>

                    <div class="slider-caption"> <!-- rreshti i shtuar per slider -->

                        <h2><?php the_title(); ?></h2> <!-- rreshti i shtuar per slider -->

                    </div> <!-- rreshti i shtuar per slider -->

                </a> <!-- rreshti i shtuar per slider -->

            </div> <!-- rreshti i shtuar per slider -->

            <?php $slide_index++; // rreshti i shtuar per slider ?>

        <?php endwhile; // rreshti i shtuar per slider ?>

    </div> <!-- rreshti i shtuar per slider -->

    <button class="slider-prev" type="button" aria-label="Previous slide">&#8249;</button> <!-- rreshti i shtuar per slider -->

    <button class="slider-next" type="button" aria-label="Next slide">&#8250;</button> <!-- rreshti i shtuar per slider -->

    <div class="slider-dots"></div> <!-- rreshti i shtuar per slider -->

</div> <!-- rreshti i shtuar per slider -->

<?php
wp_reset_postdata(); // rreshti i shtuar per slider
endif; // rreshti i shtuar per slider
?>
