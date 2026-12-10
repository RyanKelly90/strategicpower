<?php
    $our_operations_title = get_field('our_operations_title');
    $our_operations_content = get_field('our_operations_content');
    $our_operations_top_image = get_field('our_operations_top_image');
    $our_operations_top_image_url = $our_operations_top_image['url'];
    $our_operations_left_image = get_field('our_operations_left_image');
    $our_operations_left_image_url = $our_operations_left_image['url'];
    $our_operations_right_image = get_field('our_operations_right_image');
    $our_operations_right_image_url = $our_operations_right_image['url'];
?>
<section class="section bg-icon">
    <div class="container">
        <div class="row bg-row">
            <div class="col-2 vertical_center">
                <div class="section-header">
                    <h2><?php echo $our_operations_title; ?></h2>
                </div>
                <div class="page_content">
                    <p><?php echo $our_operations_content; ?></p>
                </div>
            </div>
            <div class="col-2">
                <div class="grid-container">
                    <div class="grid-top" style="background-image: url('<?php echo $our_operations_top_image_url; ?>')">
                    </div>
                    <div class="grid-btm-lft" style="background-image: url('<?php echo $our_operations_left_image_url; ?>')">
                    </div>
                    <div class="grid-btm-rgt" style="background-image: url('<?php echo $our_operations_right_image_url; ?>')">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>