<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

    <body <?php body_class('d-flex flex-column min-vh-100'); ?>>
        <header class="bg-dark text-white py-3">
            <div class="container">
                <h1 class="h4 mb-0"><?php bloginfo('name'); ?></h1>
            </div>
        </header>