<div <?php echo get_block_wrapper_attributes(); ?>>
    <span><?php echo $attributes['titleText']; ?></span>
    <?php if($attributes['hasDivider'] === true) { ?>
    <hr class="<?php echo $attributes['dividerType']; ?>"
        style="top: <?php echo $attributes['dividerPosY']; ?>px; width: <?php echo $attributes['dividerWidth']; ?>%; opacity: 0.<?php echo $attributes['dividerOpacity']; ?>;" />
    <?php  } ?>

</div>