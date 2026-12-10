<?php
    $careers_title = get_field('careers_title');
    $careers_content = get_field('careers_content');
    $careers_image = get_field('careers_image');
    $careers_image_url = $careers_image['url'];
?>
<section class="section">
    <div class="container">
        <div class="row bg-row">
            <div class="col-2 vertical_center">
                <div class="section-header">
                    <h2><?php echo $careers_title; ?></h2>
                </div>
                <div class="page_content">
                    <p><?php echo $careers_content; ?></p>
                </div>
            </div>
            <div class="col-2 bg-img img_radius" style="background-image: url(<?php echo $careers_image_url; ?>);">
                
            </div>
        </div>
    </div>
</section>