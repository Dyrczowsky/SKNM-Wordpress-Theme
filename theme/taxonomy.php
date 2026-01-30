<?php


$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$tag = get_queried_object()->slug;
$args = array(
	'post_type' => 'post',
	'paged' => $paged, // lub inny typ jeśli chcesz np. 'portfolio'
	'tax_query' => array(
		array(
			'taxonomy' => 'project_author',
			'field' => 'slug', // możesz też użyć 'term_id'
			'terms' => $tag, // slug terminu autora projektu
		),
	),
);

$query = new WP_Query($args);

get_header();

$aurhor_name = ucwords(implode(' ', explode('-', $tag)));


get_template_part('template-parts/components/query-container', null, [
	'query' => $query,
	'title' => "Projekty " . $aurhor_name,
]);


get_footer();
?>
