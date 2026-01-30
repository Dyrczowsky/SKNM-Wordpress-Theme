<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default. Please note that
 * this is the WordPress construct of pages: specifically, posts with a post
 * type of `page`.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package sknm
 */

get_header();
?>

<section id="primary">
	<main id="main">

		<?php
		while (have_posts()):
			the_post();

		endwhile; ?>

		<?php


		get_template_part('template-parts/layout/hero', null, [
			'html_content' => get_the_content(),
			'title' => 'Kontakt'
		]);


		?>


	</main><!-- #main -->
</section><!-- #primary -->

<?php
get_footer();
