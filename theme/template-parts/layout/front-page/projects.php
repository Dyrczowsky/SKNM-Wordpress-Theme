<div class="w-full py-20 bg-projects bg-gray-200">
	<div class="w-8/10 mx-auto flex flex-col lg:flex-row justify-center ">
		<div class="flex flex-col mx-auto justify-center lg:justify-between w-full lg:w-60 ">
			<div class="w-full lg:w-60 flex flex-col justify-center lg:justify-start lg:text-left lg:m-0">

				<h3 class="text-2xl font-bold text-center text-projects-title-blue w-full lg:text-left">
					Najnowsze projekty
				</h3>
				<div class="flex justify-center lg:justify-start  text-white">
					<a href="<?php echo esc_url(home_url('/projekty')); ?>"
						class="bg-button-projects hover:bg-button-projects-light  py-4 px-6 rounded-md text-lg text-center my-8 w-50 ">
						Wszystkie projekty
					</a>
				</div>
			</div>
			<div class="pointer-events-none flex justify-center lg:justify-start">
				<?php if (has_custom_logo()) {
					$logo = get_custom_logo();
					$logo = str_replace('<img', '<img class="w-16 h-16 pointer-events-none select-none"', $logo);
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
				get_template_part('template-parts/components/project-card', null, [
					'post_id' => $post_id
				]);
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</div>
