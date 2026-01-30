<?php

$result = utility_taxonomy()
	?>


<div
	class="w-full max-w-140  max-h-content lg:col-span-1  sm:col-span-3  bg-blog-card rounded-md border border-opacity-30 p-6">
	<div class="h-60 w-full relative rounded-md ">
		<?php display_post_thumbnail_or_logo('w-full h-60 rounded-md object-cover border border-opacity-30', ''); ?>
	</div>
	<div>
		<div class="w-full mt-3 p-2 flex items-center justify-between">
			<div class="">
				<div class="text-left text-sm text-white opacity-80 ">
					<span>
						<a>
							<?php echo get_author_name(get_the_author_meta('ID')); ?>
						</a>
					</span>
					<span class="mx-1">|</span>
					<span> <?php echo get_the_date(); ?> </span>
				</div>
				<div>
					<?php if ($result): ?>
						<div class="w-full text-left text-text-extra lg:col-span-2">
							<?php echo $result; ?>
						</div>

					<?php endif; ?>
				</div>
			</div>
			<div>
				<div class="">
					<?php
					get_template_part('template-parts/components/arrow', null, [
						'link' => get_permalink(),
						'color' => 'gray'
					]);
					?>
				</div>
			</div>
		</div>
	</div>
	<div class="p-2">
		<div class="flex flex-wrap gap-x-2 h-5">
			<?php

			$tags = get_the_tags_safe();
			$link = get_author_posts_url(get_the_author_meta('ID'));

			foreach ($tags as $tag): ?>

				<a href="<?php echo get_tag_link($tag->term_id); ?>"
					class="rounded-md bg-opacity-24 px-2 py-1 mr-2 text-white text-xs hover:underline w-fit  user-select">
					<?php echo $tag->name ?>
				</a>
				<?php
			endforeach;
			?>
		</div>
		<h1 class="text-lg font-semibold leading-4 mt-4 text-left line-clamp-2 break-all h-10">
			<?php the_title(); ?>
		</h1>
		<p class="text-sm mt-4 text-text-secondary text-left">
			<?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
		</p>

	</div>
</div>