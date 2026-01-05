<div <?php echo get_block_wrapper_attributes(); ?>>
    <span><?php echo $attributes['itemTitle'] ?></span>
    <span class="rd-item-title-spacer"></span>
    <span class="rd-item-price">$<?php echo $attributes['itemPrice'] ?? null; ?></span>
    <span class="rd-menu-item-desc"><?php echo $attributes['itemDesc'] ?></span>
</div>