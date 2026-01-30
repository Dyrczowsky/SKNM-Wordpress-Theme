<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package sknm
 */

get_header();
?>

<section id="primary">
	<main id="main">

		<?php ob_start(); ?>
		<h1>
			Pojawił się bład. Nie możemy znaleźć strony, której szukasz. Spróbuj wrócić na stronę główną.
		</h1>

		<button onclick="location.href='<?php echo esc_url(home_url('/')); ?>'"
			class="mt-6 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
			Strona główna
		</button>

		<?php
		$html_content = ob_get_clean();
		get_template_part('template-parts/layout/hero', null, [
			'html_content' => $html_content,
			'title' => '404 - Strona nie znaleziona',
			'show_blur' => false,
		]);
		?>

	</main><!-- #main -->
</section><!-- #primary -->

<?php
get_footer();
