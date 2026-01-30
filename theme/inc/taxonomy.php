<?php


function register_project_author_taxonomy()
{
	register_taxonomy(
		'project_author',
		'post',
		array(
			'label' => 'Autor projektu',
			'public' => true,
			'hierarchical' => false,
			'show_ui' => true,
			'show_in_rest' => true, // ważne dla Gutenberga
			'rewrite' => array('slug' => 'autor-projektu'),
		)
	);
}

function register_author_study_field_taxonomy()
{
	register_taxonomy(
		'project_author_study_field',
		'post',
		array(
			'label' => 'Kierunek studiów',
			'public' => true,
			'hierarchical' => false,
			'show_ui' => true,
			'show_in_rest' => true, // ważne dla Gutenberga
			'rewrite' => array('slug' => 'kierunek-studiow'),
		)
	);
}

// Make new taxonomomy



add_action('init', 'register_project_author_taxonomy');
add_action('init', 'register_author_study_field_taxonomy');




?>
