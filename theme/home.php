<?php

/* Template Name: Aktualności */
get_header();


$paged = get_query_var('paged') ? get_query_var('paged') : 1;



$query = new WP_Query(array(
	'category_name' => 'aktualnosci',
	'paged' => $paged,
));


get_template_part('template-parts/components/query-container', null, [
	'query' => $query,
	'title' => "Aktualności",
]);


get_footer();
?>
