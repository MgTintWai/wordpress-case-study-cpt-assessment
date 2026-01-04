<?php if (is_active_sidebar('main-sidebar')) : ?>
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <?php dynamic_sidebar('main-sidebar'); ?>
        </div>
    </div>
<?php endif; ?>