<?php
/**
 * The header for our theme
 *
 * This is the template that displays the `head` element and everything up
 * until the `#content` element.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package sknm
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/iconoir-icons/iconoir@main/css/iconoir.css" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

	<?php wp_body_open(); ?>

	<div id="page">
		<div class="bg-navbar w-full h-[98px] p-4 text-white border-navbar shadow-navbar z-10">

			<div class="flex justify-between items-center">
				<div class="col-span-1"></div>
				<div class="w-16 h-16 col-span-2">
					<?php the_custom_logo(); ?>
				</div>

				<div class="grid place-items-center grid-cols-3 gap-4 col-span-2">
					<?php
					$menu_items = wp_get_nav_menu_items('primary');
					foreach ($menu_items as $item) {
						$custom_class = '';
						if (strpos($item->title, 'Kontakt') !== false) {
							$custom_class = 'bg-field-blue text-black font-bold py-2 px-4 rounded-sm';
						}
						echo '<div><a href="' . esc_url($item->url) . '" class="' . esc_attr($custom_class) . '">' . esc_html($item->title) . '</a></div>';
					}
					?>

				</div>
				<div class="col-span-1"></div>
			</div>
		</div>


		<div id="content" class="h-max"></div>
