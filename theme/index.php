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

<?php print_r(get_stylesheet_directory()); ?>

<section id="primary">
	<main id="main">
		INDEX
		<div class="bg-gradient w-full h-screen grid">
			<div id="vector_poles" class="h-full w-full grid grid-cols-15 grid-rows-18 col-start-1 row-start-1">
				<?php
				for ($i = 0; $i < 15 * 18; $i++) {
					echo '<div class="border-vector-poles "></div>';
				}
				?>
			</div>



			<div id="blur-pink"
				class="absolute top-3/7 left-1/6 w-[565px] h-[423px] z-11  rounded-full bg-blur-pink blur-[450px] border border-red-500">
			</div>
			<div id="blur-blue"
				class="absolute w-[635px] h-[530px] z-20 left-2/5 bottom-1/5 rounded-full bg-blur-blue blur-[400px]">
			</div>
			<div id="header" class="col-start-1 row-start-1 text-white w-full text-center h-[90px]">

				<div id="text" class="z-20">
					<div class="opacity-[72%] lg:text-2xl md:text-xl sm:text-base leading-none px-8 md:scale-75">
						Studenckie Koło Naukowe
					</div>
					<div class="lg:text-8xl md:text-7xl sm:text-6xl leading-none  md:lead  text-gradient px-8 h-fit ">
						Matematyków
					</div>
					<div class="leading-none lg:text-3xl md:text-2xl sm:text-xl font-semibold opacity-90 px-8 ">
						Politechniki Krakowskiej
					</div>

				</div>
				<div class="w-full z-50 mt-20">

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
									get_template_part('template-parts/content/big-article-card', null, [
										'post_id' => $post_id
									]);
								} else {
									get_template_part('template-parts/content/article-card', null, [
										'post_id' => $post_id
									]);
								}

								$index++;
							}
							wp_reset_postdata();
							?>

							<a href="<?php echo esc_url(home_url('/blog')); ?>"
								class="h-33 bg-article border border-opacity-30 rounded-xl p-6 z-30 lg:col-span-4 col-span-12 flex justify-center items-center text-center underline">
								Zobacz więcej artykułów na naszym blogu!
							</a>
						</div>
					</div>
				</div>
			</div>

		</div>

		<div class="w-full py-20 bg-projects bg-gray-200">
			<div class="w-8/10 mx-auto flex flex-col lg:flex-row justify-center ">
				<div class="flex flex-col mx-auto justify-center lg:justify-between w-full lg:w-60 ">
					<div class="w-full lg:w-60 flex flex-col justify-center lg:justify-start lg:text-left lg:m-0">

						<h3 class="text-2xl font-bold text-center text-projects-title-blue w-full lg:text-left">
							Najnowsze projekty
						</h3>
						<div class="flex justify-center lg:justify-start">
							<a href="<?php echo esc_url(home_url('/projekty')); ?>"
								class="bg-button-projects-gradient text-white py-4 px-6 rounded-md text-lg text-center my-8 w-50">
								Wszystkie projekty
							</a>
						</div>
					</div>
					<div class="pointer-events-none flex justify-center lg:justify-start">
						<?php if (has_custom_logo()) {
							$logo = get_custom_logo();
							$logo = str_replace('<img', '<img class="w-16 h-16"', $logo);
						}
						echo $logo; ?>
					</div>
				</div>

				<div class="grid grid-rows-4 gap-4 mt-10 w-full lg:ml-10 lg:mt-0">

					<?php
					$posts = get_posts(array(
						'numberposts' => 4,
						'category_name' => 'projekty',
						'orderby' => 'date',
						'order' => 'DESC',
					));
					foreach ($posts as $post) {
						$post_id = $post->ID;
						setup_postdata($post);
						get_template_part('template-parts/content/project-card', null, [
							'post_id' => $post_id
						]);
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</div>
		</div>


	</main><!-- #main -->
</section><!-- #primary -->



<?php get_footer(); ?>
