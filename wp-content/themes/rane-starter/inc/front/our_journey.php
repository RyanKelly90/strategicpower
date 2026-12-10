<?php

//Vars
$our_journey_image = get_field('our_journey_image');
$our_journey_image_url = $our_journey_image['url'];
$our_journey_title = get_field('our_journey_title');
$our_journey_content = get_field('our_journey_content');

?>
<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-2 bg-img img_radius" style="background-image: url(<?php echo $our_journey_image_url; ?>);">
                
            </div>
            <div class="col-2 vertical_center">
                <div class="section-header">
                    <h2><?php echo $our_journey_title; ?></h2>
                </div>
                <div class="page_content">
                    <p><?php echo $our_journey_content; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>