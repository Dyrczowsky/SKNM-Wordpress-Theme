<?php
$html_content = $args["html_content"];
$title = isset($args["title"]) ? $args["title"] : "";



$show_grid = isset($args["show_grid"]) ? $args["show_grid"] : true;
$show_blur = isset($args["show_blur"]) ? $args["show_blur"] : true;
?>




<div class="bg-gradient w-full h-full min-h-200 grid">
	<div id="vector_poles" class="h-full w-full grid grid-cols-15 grid-rows-18 col-start-1 row-start-1">
		<?php
		if ($show_grid) {
			for ($i = 0; $i < 15 * 18; $i++) {
				echo '<div class="border-vector-poles "></div>';
			}
		}
		?>
	</div>


	<?php if ($show_blur): ?>
		<div id="blur-pink"
			class="absolute top-3/7 left-1/6 w-[565px] h-[423px] z-11  rounded-full bg-blur-pink blur-[450px] ">
		</div>
		<div id="blur-blue"
			class="absolute w-[635px] h-[530px] z-20 left-2/5 bottom-1/5 rounded-full bg-blur-blue blur-[400px]">
		</div>
	<?php endif; ?>


	<div id="header" class="col-start-1 row-start-1 text-white w-4/5 mx-auto text-center mt-15 mb-40">
		<!-- wp:heading -->
		<h2 class="lg:text-6xl md:text-5xl text-4xl text-gradient leading-[1.2]">
			<?php echo $title; ?>
		</h2>
		<!-- /wp:heading -->

		<!-- wp:group -->
		<div class="mt-10  lg:mt-30  wp-block-post-content wp-block z-50 ">
			<?php echo $html_content; ?>
		</div>
		<!-- /wp:group -->
	</div>



</div>
