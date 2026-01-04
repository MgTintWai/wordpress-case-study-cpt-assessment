<?php get_header(); ?>

<div class="container my-5">
    <div class="row justify-content-center">

        <main class="col-lg-8">

            <!-- Back Button -->
            <div class="mb-3">
                <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm">
                    ← Back
                </a>
            </div>

            <!-- Case Study Card -->
            <?php while (have_posts()) : the_post(); ?>
                <article class="card shadow-sm border-0">

                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', [
                            'class' => 'card-img-top img-fluid',
                            'loading' => 'lazy'
                        ]); ?>
                    <?php endif; ?>

                    <div class="card-body p-4">
                        <h1 class="card-title mb-3">
                            <?php the_title(); ?>
                        </h1>

                        <div class="card-text">
                            <?php the_content(); ?>
                        </div>
                    </div>

                </article>
            <?php endwhile; ?>

        </main>

    </div>
</div>

<?php get_footer(); ?>