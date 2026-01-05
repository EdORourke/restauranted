<?php 
$block_wrapper_attributes = get_block_wrapper_attributes();
?>

<div <?php echo $block_wrapper_attributes; ?> style="display:flex;flex-direction:column;">
    <div class="scroll-container">
        <svg xmlns="http://www.w3.org/2000/svg" width="145.228px" height="433.279px" viewBox="0 0 145.228 433.279"
            enable-background="new 0 0 145.228 433.279" class="scroll-arrow left-arrow">
            <path d="M145.228,0L0,216.639l145.228,216.64C105.728,288.381,105.728,145.524,145.228,0z" />
        </svg>

        <div class="gallery-thumbnails">
            <?php echo $content; ?>
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" width="145.228px" height="433.279px" viewBox="0 0 145.228 433.279"
            enable-background="new 0 0 145.228 433.279" class="scroll-arrow right-arrow">
            <path d="M0,0l145.228,216.639L0,433.279C39.5,288.381,39.5,145.524,0,0z" />
        </svg>
    </div>

    <div class="image-preview-frame">
        <img class="image-preview" />
    </div>
</div>