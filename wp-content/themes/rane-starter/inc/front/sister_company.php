<?php

// Vars
$sister_company_image = get_field('sister_company_image');
$sister_company_image_url = $sister_company_image['url'];
$sister_company_title = get_field('sister_company_title');
$sister_company_content = get_field('sister_company_content');

?>
<section class="section bg-off-white bg-icon-inv">
    <div class="container">
        <div class="row">
            <div class="col-2-small bg-img img_radius" style="background-image: url(<?php echo $sister_company_image_url; ?>);">
            </div>
            <div class="col-2-big vertical_center">
                <div class="section-header">
                    <h2><?php echo $sister_company_title; ?></h2>
                </div>
                <div class="page_content">
                    <p><?php echo $sister_company_content; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>