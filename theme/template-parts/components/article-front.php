<?php

$author_name = get_the_author_meta('user_nicename');
$link = get_author_posts_url(get_the_author_meta('ID'));
?>


<div
	class="h-33 bg-article border border-opacity-30 rounded-xl p-6 z-30 lg:col-span-4 md:col-span-6 sm:col-span-12 col-span-12">
	<div class="text-gray-100 flex justify-between items-center h-10 my-2 text-sm text-left">
		<div class="flex flex-col">
			<div class="font-light">
				<?php echo get_the_date(''); ?>
			</div>
			<a class="font-semibold">
				<?php
				echo $author_name;
				?>
			</a>
		</div>
		<?php
		$permalink = get_permalink();
		get_template_part('template-parts/components/arrow', null, ['link' => $permalink, 'color' => 'gray']);
		?>
	</div>

	<h2 class="text-base font-semibold leading-4 mt-4 text-left line-clamp-1">
		<?php the_title(); ?>
	</h2>
</div>
