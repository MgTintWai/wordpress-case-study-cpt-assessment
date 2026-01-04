<?php

if (!defined('ABSPATH')) {
    exit;
}

/*--------------------------------------------------------------
# Register Custom Post Type: Case Study
--------------------------------------------------------------*/
function theme_register_case_study_cpt()
{

    register_post_type('case_study', array(
        'labels' => array(
            'name' => 'Case Studies',
            'singular_name' => 'Case Study',
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array('slug' => 'case-studies'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'theme_register_case_study_cpt');

function featured_case_studies_shortcode()
{
    $paged = get_query_var('paged') ? get_query_var('paged') : 1;

    $query = new WP_Query([
        'post_type' => 'case_study',
        'posts_per_page' => 3,
        'paged' => $paged,
    ]);

    // $query = new WP_Query([
    //     'post_type' => 'case_study',
    //     'posts_per_page' => 3
    // ]);

    ob_start(); ?>
    <div class="container py-4 py-lg-5">
        <!-- Changed my-4 to py-4 to fix the spacing issue we discussed earlier -->

        <h1 class="mb-4 text-center">Case Studies</h1>

        <div class="row g-4">
            <?php if ($query->have_posts()) : ?>
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="card h-100 shadow-sm border-0">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium', [
                                    'class' => 'card-img-top img-fluid',
                                    'loading' => 'lazy'
                                ]); ?>
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php the_title(); ?></h5>
                                <p class="card-text"><?php the_excerpt(); ?></p>
                                <a href="<?php the_permalink(); ?>" class="btn btn-primary mt-auto">View</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else : ?>
                <p class="text-center">No case studies found.</p>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <div class="mt-5 d-flex justify-content-center">
            <?php
            echo paginate_links([
                'total' => $query->max_num_pages,
                'current' => $paged,
                'prev_text' => '← Previous',
                'next_text' => 'Next →',
            ]);
            ?>
        </div>
    </div>

<?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('featured_case_studies', 'featured_case_studies_shortcode');

// function theme_modify_case_study_title($title, $post_id)
// {

//     if (
//         is_post_type_archive('case_study') &&
//         get_post_type($post_id) === 'case_study' &&
//         !is_admin()
//     ) {
//         return 'Case Study: ' . $title;
//     }

//     return $title;
// }
// add_filter('the_title', 'theme_modify_case_study_title', 10, 2);
function theme_modify_case_study_title($title, $post_id) 
{
    if (
        is_post_type_archive('case_study') &&
        in_the_loop() &&
        get_post_type($post_id) === 'case_study' &&
        !is_admin()
    ) {
        return 'Case Study: ' . $title;
    }

    return $title;
}
add_filter('the_title', 'theme_modify_case_study_title', 10, 2);

function mytheme_widgets_init()
{
    register_sidebar([
        'name' => 'Main Sidebar',
        'id' => 'main-sidebar',
        'before_widget' => '<div class="mb-4">',
        'after_widget' => '</div>',
        'before_title' => '<h5 class="mb-3">',
        'after_title' => '</h5>',
    ]);
}
add_action('widgets_init', 'mytheme_widgets_init');

class Featured_Case_Study_Widget extends WP_Widget
{

    function __construct()
    {
        parent::__construct(
            'featured_case_study',
            'Featured Case Studies'
        );
    }

    public function widget($args, $instance)
    {
        echo $args['before_widget'];
        echo $args['before_title'] . 'Featured Case Studies' . $args['after_title'];

        $query = new WP_Query(array(
            'post_type' => 'case_study',
            'posts_per_page' => 3
        ));

        while ($query->have_posts()) {
            $query->the_post();
            echo '<p><a href="' . get_permalink() . '">' . get_the_title() . '</a></p>';
        }

        wp_reset_postdata();
        echo $args['after_widget'];
    }
}

function register_featured_case_widget()
{
    register_widget('Featured_Case_Study_Widget');
}
add_action('widgets_init', 'register_featured_case_widget');


function mytheme_enqueue_assets()
{
    // Bootstrap CSS
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), '5.3.3');

    // Bootstrap JS
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true);

    // Custom stylesheet
    wp_enqueue_style('my-custom-style', get_stylesheet_directory_uri() . '/style.css', array(), '1.0');
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_assets');

// function case_study_archive_posts_per_page($query)
// {
//     if (!is_admin() && $query->is_main_query() && is_post_type_archive('case_study')) {
//         $query->set('posts_per_page', 3); // show 3 posts per page
//     }
// }
// add_action('pre_get_posts', 'case_study_archive_posts_per_page');
