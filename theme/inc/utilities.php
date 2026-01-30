<?php

function display_post_thumbnail_or_logo($class = '', $custom_bg = '')
{

	$prevented_classes = 'pointer-events-none select-none';
	$logo_class = 'object-scale-down';

	if (has_post_thumbnail()) {
		echo get_the_post_thumbnail(get_the_ID(), 'full', [
			'class' => $class . ' ' . $prevented_classes,
			'alt' => get_the_title()
		]);
	} elseif (function_exists('the_custom_logo') && has_custom_logo()) {
		$custom_logo_id = get_theme_mod('custom_logo');
		if ($custom_logo_id) {
			echo wp_get_attachment_image($custom_logo_id, 'full', false, [
				'class' => $class . ' ' . $prevented_classes . ' ' . $logo_class . ' ' . $custom_bg,
				'alt' => get_bloginfo('name')
			]);
		}
	}
}

function sortByLength($a, $b)
{
	return strlen($b->name) - strlen($a->name);
}
function get_the_tags_safe($post_id = null)
{
	$post_id = $post_id ?: get_the_ID(); // jeśli nie podasz ID, użyje aktualnego posta
	$tags = get_the_tags($post_id);


	$new_tags = [];
	if ($tags && !is_wp_error($tags)) {

		$index = 0;
		foreach ($tags as $tag) {
			$new_tags[] = $tag;

			$index++;

			if ($index >= 10) {
				break; //
			}
		}

	}

	usort($new_tags, 'sortByLength');

	return $new_tags;
}


function utility_taxonomy($post_id = 0)
{
	$author_terms = get_the_terms(get_the_ID(), 'project_author');
	$study_terms = get_the_terms(get_the_ID(), 'project_author_study_field');


	$authors = $author_terms && !is_wp_error($author_terms) ? array_column($author_terms, 'name') : '';
	$studies = $study_terms && !is_wp_error($study_terms) ? array_column($study_terms, 'name') : '';

	$author_new_names = [];

	if ($authors && !is_wp_error($authors)) {
		foreach ($authors as $author) {
			$author_new_names[] = '<a href="' . get_term_link($author, 'project_author') . '" class="hover:underline">' . $author . '</a>';
		}
	}


	$author_names = !empty($author_new_names) ? implode(', ', $author_new_names) : '';
	$study_field_names = !empty($studies) ? implode(', ', $studies) : '';

	if ($author_names == '' || $study_field_names == '') {
		$result = $author_names . ' ' . $study_field_names;
	} else {
		$result = $author_names . ' , ' . $study_field_names;
	}
	return $result;
}


?>