<?php
$query = $args['query'];

$title = $args['title'] ?? 'Title';
?>

<?php ob_start() ?>


<div id="text" class="z-20">
	<div class="w-full mx-auto p-6">
		<div class="grid grid-cols-1 lg:grid-cols-3 mx-auto gap-8 justify-items-center ">

			<?php
			if ($query->have_posts()):
				while ($query->have_posts()):
					$query->the_post();

					get_template_part('template-parts/content/projects-card');



				endwhile;
				?>
			</div>

			<?php

			get_template_part('template-parts/layout/page-navigator', null, [
				'query' => $query
			]);
			wp_reset_postdata();

			endif;
			?>

	</div>

</div>



<?php
$html = ob_get_clean();

get_template_part('template-parts/layout/hero', null, [
	'html_content' => $html,
	'title' => $title,
	'show_blur' => false,
]); ?>





<?php





wp_reset_postdata();
get_footer();
