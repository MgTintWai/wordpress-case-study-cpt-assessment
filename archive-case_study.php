<?php get_header(); ?>

<!-- ✅ Wrap content in <main> with flex-grow-1 -->
<main class="flex-grow-1 d-flex flex-column">

    <div class="container my-4 my-lg-5">
        <h1 class="mb-4 text-center">Case Studies</h1>

        <div class="row g-4">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>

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
                                <a href="<?php the_permalink(); ?>"
                                    class="btn btn-primary mt-auto">
                                    View
                                </a>
                            </div>

                        </div>
                    </div>

                <?php endwhile; ?>
            <?php endif; ?>
        </div>

        <!-- ✅ PAGINATION GOES HERE -->
        <div class="mt-5 d-flex justify-content-center">
            <?php
            the_posts_pagination([
                'mid_size'  => 1,
                'prev_text' => '← Previous',
                'next_text' => 'Next →',
            ]);
            ?>
        </div>

    </div>
</main>

<?php get_footer(); ?>