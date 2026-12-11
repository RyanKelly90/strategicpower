<?php

//Vars
$who_we_work_with_title = get_field('who_we_work_with_title');
$who_we_work_with_content = get_field('who_we_work_with_content');

?>
<section id="who-we-work-with" class="section bg-img bg-img-fixed">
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
                <img src="<?php echo esc_url( get_theme_file_uri( '/images/homepage/industrial-sectors.jpg' ) ); ?>" alt="" loading="lazy" decoding="async">
            </div>
        </div>
    </div>
</section>