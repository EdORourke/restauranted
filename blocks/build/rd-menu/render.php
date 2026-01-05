<?php 
$styles = "";
if($attributes['hasBorder'] === true) {
    $styles .= "border: ".$attributes['borderWidth']."px solid ". $attributes['borderRGBA']."; ";
}
if($attributes['hasBoxShadow'] === true) {
    $styles .= "box-shadow: 2px 2px 10px -1px rgba(0, 0, 0, 0.6); ";
}
?>
<div <?php echo get_block_wrapper_attributes(); ?> style="<?php echo $styles; ?>">
    <?php echo $content; ?>
</div>