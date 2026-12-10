<?php

//Vars
$who_we_work_with_bg = get_field('who_we_work_with_bg');
$who_we_work_with_bg_url = $who_we_work_with_bg['url'];
$who_we_work_with_title = get_field('who_we_work_with_title');
$who_we_work_with_content = get_field('who_we_work_with_content');
$who_we_work_with_image = get_field('who_we_work_with_image');
$who_we_work_with_image_url = $who_we_work_with_image['url'];

?>
<section id="who-we-work-with" class="section bg-img bg-img-fixed" style="background-image: linear-gradient(to bottom, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.6) 100%), url(<?php echo $who_we_work_with_bg_url; ?>)">
    <div class="container">
        <div class="row">
            <div class="col-2-big col-2-dark">
                <div class="section-header">
                    <h2><?php echo $who_we_work_with_title; ?></h2>
                </div>
                <div>
                    <p><?php echo $who_we_work_with_content; ?></p>
                </div>
            </div>
            <div class="col-2-small trans_img">
                <img src="<?php echo $who_we_work_with_image_url; ?>" alt="<?php echo $who_we_work_with_title; ?>">
            </div>
        </div>
    </div>
</section>