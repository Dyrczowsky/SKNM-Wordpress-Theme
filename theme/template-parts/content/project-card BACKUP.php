<?php
$result = utility_taxonomy()

	?>


<div
	class="h-32 border border-[rgba(255,255,255,0.12)] rounded-xl p-2 z-30 text-black bg-projetct-card-gradient w-full">
	<div class=" flex justify-between items-center h-10 my-2 text-sm text-left">
		<div class="flex flex-col">
			<div class="font-light">
				<?php echo get_the_date(''); ?>
			</div>
			<div class="font-semibold">
				<?php
				echo $result
					?>

			</div>
		</div>
		<?php
		$permalink = get_permalink();
		get_template_part('template-parts/components/arrow', null, ['link' => $permalink, 'color' => 'blue']);
		?>
	</div>

	<h2 class="text-base font-semibold leading-4 mt-4 text-left line-clamp-2 break-all
">
		<?php the_title(); ?>
	</h2>
</div>
