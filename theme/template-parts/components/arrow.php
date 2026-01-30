<?php
$link = $args['link'] ?? '#';
$color = $args['color'] ?? '';

switch ($args['color']) {
	case 'blue':
		$color = 'bg-field-blue hover:bg-field-blue-light';
		break;
	case 'gray':
		$color = 'bg-opacity-30 hover:bg-opacity-40';
		break;

}

?>


<div>
	<a href="<?php echo $link; ?>"
		class="h-10 w-10 <?php echo $color; ?> flex justify-center items-center rounded-md iconoir-arrow-up-right text-2xl">

	</a>
</div>