<div <?php echo get_block_wrapper_attributes(); ?>
    style="padding-top: <?php echo $attributes['titlePaddingTop']; ?>px; padding-bottom: <?php echo $attributes['titlePaddingBot']; ?>px;">
    <span <?php echo get_block_wrapper_attributes(); ?>><?php echo $attributes['titleText']; ?></span>
    <?php if($attributes['hasDivider'] === true) { ?>
    <hr class="<?php echo $attributes['dividerStyle']; ?>"
        style="top:<?php echo $attributes['dividerPosY'] ?>px; width: <?php echo $attributes['dividerWidth']; ?>%" />
    <?php  } ?>


</div>