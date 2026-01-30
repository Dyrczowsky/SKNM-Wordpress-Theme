<?php

/* Template Name: Aktualności */
get_header();


$paged = get_query_var('paged') ? get_query_var('paged') : 1;

$tag = get_queried_object()->slug;

$query = new WP_Query(array(
	'category_name' => '',
	'paged' => $paged,
	'tag' => $tag,
));




get_template_part('template-parts/components/query-container', null, [
	'query' => $query,
	'title' => "Posty z tagiem " . $tag,
]);


get_footer();
?>
