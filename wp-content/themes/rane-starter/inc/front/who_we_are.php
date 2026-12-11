<?php
    $who_we_are_title = get_field('who_we_are_title');
    $who_we_are_content = get_field('who_we_are_content');
?>
<section id="about-us" class="section bg-off-white bg-icon">
    <div class="container">
        <div class="row bg-row">
            <div class="col-2 vertical_center">
                <div class="section-header">
                    <h2><?php echo $who_we_are_title; ?></h2>
                </div>
                <div class="page_content">
                    <p><?php echo $who_we_are_content; ?></p>
                </div>
            </div>
            <div class="col-2">
                <div class="grid-container">
                    <div class="grid-top">

                    </div>
                    <div class="grid-btm-lft">
                    </div>
                    <div class="grid-btm-rgt">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>