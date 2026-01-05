<?php
/**
 * Title: Three Box Intro
 * Slug: restauranted/three-box-intro
 * Categories: featured
 * Keywords: Call to action
 * Description: Three boxes to introduce your restaurant.
 */

$defImage1 = get_theme_file_uri('assets/public/images/features_1.jpg');
$defImage2 = get_theme_file_uri('assets/public/images/features_2.jpg');
$defImage3 = get_theme_file_uri('assets/public/images/features_3.jpg');

?>


<!-- wp:columns -->
<div class="wp-block-columns rd-block-columns">
    <!-- wp:column -->
    <div class="wp-block-column rd-block-column">
        <!-- wp:group {"backgroundColor":"rdbrown","layout":{"type":"flex","orientation":"vertical"}} -->
        <div class="wp-block-group has-rdbrown-background-color has-background rd-block-group">
            <!-- wp:heading -->
            <h2 class="wp-block-heading rd-block-heading">Section One</h2>
            <!-- /wp:heading -->

            <!-- wp:image {"id":230,"sizeSlug":"full","linkDestination":"none"} -->
            <figure class="wp-block-image size-full rd-block-image"><img src="<?php echo $defImage1; ?>" alt="" />

            </figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column -->
    <div class="wp-block-column rd-block-column">
        <!-- wp:group {"backgroundColor":"rdbrown","layout":{"type":"flex","orientation":"vertical"}} -->
        <div class="wp-block-group has-rdbrown-background-color has-background rd-block-group">
            <!-- wp:heading -->
            <h2 class="wp-block-heading rd-block-heading">Section Two</h2>
            <!-- /wp:heading -->

            <!-- wp:image {"id":547,"sizeSlug":"full","linkDestination":"none"} -->
            <figure class="wp-block-image size-full rd-block-image"><img src="<?php echo $defImage2; ?>" alt="" />

            </figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column -->
    <div class=" wp-block-column rd-block-column">
        <!-- wp:group {"backgroundColor":"rdbrown","layout":{"type":"flex","orientation":"vertical"}} -->
        <div class="wp-block-group has-rdbrown-background-color has-background rd-block-group">
            <!-- wp:heading -->
            <h2 class="wp-block-heading rd-block-heading">Section Three</h2>
            <!-- /wp:heading -->

            <!-- wp:image {"id":221,"sizeSlug":"full","linkDestination":"none"} -->
            <figure class="wp-block-image size-full rd-block-image"><img src="<?php echo $defImage3; ?>" alt="" />

            </figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:column -->
</div>
<!-- /wp:columns -->