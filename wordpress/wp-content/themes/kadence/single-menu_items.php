<?php get_header(); ?>

<h1><?php the_title(); ?></h1>

<p>Price: <?php the_field('price'); ?></p>

<p>Ingredients: <?php the_field('ingredients'); ?></p>

<p>Size: <?php the_field('size'); ?></p>

<p>Calories: <?php the_field('calories'); ?></p>

<?php get_footer(); ?>