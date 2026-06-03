<?php get_header(); ?>

<div class="projects-container">

<h1>Menu Items</h1>

<div class="projects-grid">

<?php if (have_posts()) : ?>
<?php while (have_posts()) : the_post(); ?>

<div class="project-card">

<a href="<?php the_permalink(); ?>">

<?php the_post_thumbnail('medium'); ?>

<h2><?php the_title(); ?></h2>

</a>

</div>

<?php endwhile; ?>
<?php endif; ?>

</div>

</div>

<?php get_footer(); ?>