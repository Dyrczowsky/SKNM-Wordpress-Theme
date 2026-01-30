<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package sknm
 */
get_header();




$author_terms = get_the_terms(get_the_ID(), 'project_author');
$study_terms = get_the_terms(get_the_ID(), 'project_author_study_field');


// $author_name = $author_terms && !is_wp_error($author_terms) ? implode()$author_terms[0]->name : '';
$authors = $author_terms && !is_wp_error($author_terms) ? array_column($author_terms, 'name') : '';
$studies = $study_terms && !is_wp_error($study_terms) ? array_column($study_terms, 'name') : '';

$author_names = !empty($authors) ? implode(', ', $authors) : '';
$study_field_names = !empty($studies) ? implode(', ', $studies) : '';

if ($author_names == '' || $study_field_names == '') {
	$result = $author_names . ' ' . $study_field_names;
} else {
	$result = $author_names . ' , ' . $study_field_names;
}


?>

<section id="primary">
	<main id="main">



		<?php
		if (have_posts()):
			while (have_posts()):
				the_post();
				ob_start();
				?>
				<div class="w-1/3 mx-auto  mb-10 ">
					<div class="w-full mx-auto bg-article">
						<?php display_post_thumbnail_or_logo('w-full h-70 rounded-md border-opacity-30 border'); ?>
					</div>

					<div class="mt-2">
						<?php get_template_part('template-parts/components/post-tag-label'); ?>
					</div>
					<div class="w-full text-left text-text-extra my-2">
						<div class="">
							<?php
							echo $result
								?>
						</div>
					</div>
				</div>


				<?php
				$template = ob_get_clean(); ?>
				<?php
				$template_down = ob_start(); ?>
				<a href="<?php echo get_post_type_archive_link('post'); ?>"
					class="inline-block mt-10 mb-20 text-sm text-white bg-opacity-24 px-4 py-2 rounded-md hover:underline">
					Wróc
				</a>
				<?php
				$template_down = ob_get_clean();
				$html_content = apply_filters('the_content', get_the_content());

				get_template_part('template-parts/layout/hero', null, [
					'html_content' => $template . ' ' . $html_content . ' ' . $template_down,
					'title' => get_the_title(),
					'show_blur' => false,
				]);
			endwhile; // End of the loop.
		endif;
		?>




	</main><!-- #main -->
</section><!-- #primary -->

<?php
get_footer();
