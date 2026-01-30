<?php
$query = $args['query'];
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1
	?>

<div class="flex justify-between items-center mt-10">
	<div class="w-min-content">
		<?php if ($query->max_num_pages > 1 && $paged > 1): ?>
			<a class="iconoir-arrow-left-tag text-4xl" href=<?php echo get_previous_posts_page_link(); ?>></a>
		<?php endif; ?>
	</div>
	<div>
		Strona <?php echo $paged; ?> z <?php echo $query->max_num_pages; ?>
	</div>
	<div class="w-min-content">
		<?php if ($paged < $query->max_num_pages): ?>
			<a class="iconoir-arrow-right-tag text-4xl" href=<?php echo get_next_posts_page_link(); ?>></a>
		<?php endif; ?>
	</div>

</div>