<div class="grid lg:grid-cols-3 md:grid-cols-3 cols-span-1 gap-2">


	<div class="flex flex-wrap gap-2 w-full col-span-2">

		<?php



		$tags = get_the_tags_safe();


		foreach ($tags as $tag): ?>

			<a href="<?php echo get_tag_link($tag->term_id); ?>"
				class="rounded-md bg-opacity-24 px-2 py-1  text-white text-xs hover:underline w-fit  user-select">
				<?php echo $tag->name ?>
			</a>
			<?php
		endforeach;
		?>

	</div>
	<div class="w-content cols-span-1 order-2">
		<div
			class="min-w-fit w-full max-w-40 flex items-center justify-between text-sm text-white opacity-80 order-2 lg:float-right ">
			<span>

				<?php echo get_author_name(get_the_author_meta('ID')); ?>

			</span>
			<span class="mx-1">|</span>
			<span> <?php echo get_the_date(); ?> </span>
		</div>
	</div>
</div>