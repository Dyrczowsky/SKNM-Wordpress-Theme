<?php



$index = 0;
$names = ['Machine Learning', 'Data Science', 'Matematyka', 'Social Media'];
$colors = ['green', 'yellow', 'blue', 'pink'];
$shapes = [
	'<div class="lg:w-9 lg:h-9 md:w-6 md:h-6 sm: field-green rounded-md mx-2"></div>',
	'<div class="w-9 h-9 rounded-full bg-transparent border-3 border-[--field-yellow] mx-2"></div>',
	'<div class="rounded-md mx-2 field-triangle"></div>',
	'<div class="w-9 h-9 field-circle rounded-full mx-2"></div>'
];
?>


<div
	class="lg:h-24 md:h-20 border-2 field rounded-xl field-<?php echo $colors[$id]; ?> flex flex-row justify-center items-center px-2">
	<?php echo $shapes[$id]; ?>
	<div class="inline-block  mr-2"><?php echo $names[$id]; ?></div>
</div>