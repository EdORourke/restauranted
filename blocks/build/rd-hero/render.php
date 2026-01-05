<?php
?>
<section
    style="background-image: url('<?php echo $attributes['bkgdImg'] ?>'); background-position-y: <?php echo $attributes['bkgdPosY']; ?>%;"
    <?php echo get_block_wrapper_attributes(['class' => 'rd-hero']); ?>>

    <?php if( $attributes['showTitle'] === true  ) { ?>

    <div class="hero-title" style="top: <?php echo $attributes['titlePosY'];?>%;">
        <span id="hero-title-text" class="<?php echo $attributes['titleShadow'] ? 'title-shadow' : '' ?>"
            style="font-size: <?php echo $attributes['titleSize'];?>vw; "
            data-size="<?php echo $attributes['titleSize']; ?>">
            <?php echo $attributes['titleText']; ?>
        </span>
    </div>

    <?php } ?>
    <?php if(isset($attributes['showOverlay'])) { ?>
    <div class="hero-overlay <?php echo $attributes['overlayOrientation']; ?>"
        style="opacity: 0.<?php echo $attributes['overlayOpacity'] ?>"></div>
    <?php } ?>

</section>