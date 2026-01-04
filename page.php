<?php get_header(); ?>

<div class="container my-4 my-lg-5">
    <div class="row justify-content-center">
        <main class="col-12 col-md-10 col-lg-8">
            <?php while (have_posts()) : the_post(); ?>
                <?php the_content(); ?>
            <?php endwhile; ?>
        </main>
    </div>
</div>

<?php get_footer(); ?>