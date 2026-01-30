<?php
$index = $args['index'] ?? 0;
$topics = ['Machine Learning', 'Data Science', 'Matematyka', 'Social Media'];
$colors = ['green', 'yellow', 'blue', 'pink'];
$class = 'text-left line-clamp-1 text-topic-' . $colors[$index];

$square = '<div class="w-9 h-9 bg-topic-green rounded-md"></div>';
$triangle = '<div class="w-9 h-9 lg:big-triangle triangle rounded-md"></div>';
$semicircle = '<div class="w-9 h-9 rounded-full field-circle"></div>';
$circle = '<div class="w-8 h-8 rounded-full border-2 bg-[#393939] border-topic-yellow"></div>';

$icons = [$square, $circle, $triangle, $semicircle];
$text1 = '<h2 class="text-left line-clamp-1 text-topic-green"> ' . esc_html($topics[$index]) . ' </h2>';
$text2 = '<h2 class="text-left line-clamp-1 text-topic-yellow"> ' . esc_html($topics[$index]) . ' </h2>';
$text3 = '<h2 class="text-left line-clamp-1 text-topic-blue"> ' . esc_html($topics[$index]) . ' </h2>';
$text4 = '<h2 class="text-left line-clamp-1 text-topic-pink"> ' . esc_html($topics[$index]) . ' </h2>';
$texts = [$text1, $text2, $text3, $text4];
?>
<div
	class="h-20 w-full border-2 border-opacity-30 rounded-xl p-6 z-30 bg-topic-card-gradient field flex items-center text-xl text-semibold leading-none gap-3">
	<?php echo $icons[$index]; ?>
	<?php echo $texts[$index]; ?>

</div>