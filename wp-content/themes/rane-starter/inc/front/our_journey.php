<?php

//Vars
$our_journey_title = get_field('our_journey_title');
$our_journey_content = get_field('our_journey_content');

?>
<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-2 bg-img img_radius homepage-journey-image">
                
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