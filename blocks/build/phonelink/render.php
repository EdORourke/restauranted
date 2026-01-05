<a id="rd-phone-link" <?php echo get_block_wrapper_attributes(['class' => 'rd-header_info_phone']); ?>
    href="<?php echo 'tel:'.$attributes['enteredNumber']  ?>"
    data-icon="<?php echo $attributes['showMobileIcon'] ? "show" : "none" ?>"
    data-mw="<?php echo $attributes['mobileWidth']; ?>">
    <?php echo $attributes['displayNumber'] ?>
</a>