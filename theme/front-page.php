<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no `home.php` file exists.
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
		if (have_posts()):
			while (have_posts()):
				the_post();
				ob_start();
				?>


				<div id="text" class="z-20 -mt-10">
					<div class="opacity-[72%] lg:text-2xl md:text-xl text-base leading-none px-8 md:scale-75">
						Studenckie Koło Naukowe
					</div>
					<div class="lg:text-8xl md:text-7xl text-6xl leading-none  md:lead  text-gradient px-8 h-fit ">
						Matematyków
					</div>
					<div class="leading-none lg:text-3xl md:text-2xl text-xl font-semibold opacity-90 px-8 ">
						Politechniki Krakowskiej
					</div>
				</div>

				<div class="pt-20 mx-auto w-6/10 z-50">
					<div class="grid grid-cols-12 gap-4">

						<?php
						$index = 0;
						$posts = get_posts(array(
							'numberposts' => 4,
							'orderby' => 'date',
							'order' => 'DESC',
						));

						foreach ($posts as $post) {
							$post_id = $post->ID;
							setup_postdata($post);

							if ($index < 2) {
								get_template_part('template-parts/components/article-photo-front', null, [
									'post_id' => $post_id
								]);
							} else {
								get_template_part('template-parts/components/article-front', null, [
									'post_id' => $post_id
								]);
							}

							$index++;
						}
						wp_reset_postdata();
						?>

						<div
							class="h-33 bg-article border border-opacity-30 rounded-xl p-6 z-30 lg:col-span-4 col-span-12 flex justify-center items-center text-center">
							<a href="<?php echo esc_url(home_url('/blog')); ?>" class="hover:underline">
								Zobacz więcej artykułów na naszym blogu!
							</a>
						</div>
					</div>
				</div>
				</div>

				<?php
				$html_content = ob_get_clean();
				get_template_part("template-parts/layout/hero", null, [
					"html_content" => $html_content
				]);
				?>

				<?php get_template_part('template-parts/layout/front-page/projects');
			endwhile;
		endif;
		?>
	</main><!-- #main -->
</section><!-- #primary -->



<?php get_footer(); ?>
