
<?php
    $where_image = get_field('where_image');
    $where_image_url = $where_image['url'];
    $where_title = get_field('where_title');
    $where_content = get_field('where_content');
    $opts_address = get_field( 'company_addr_opt', 'options' );
    $opts_tel = get_field( 'company_tel_opt', 'options' );
    $ots_email = get_field( 'company_email_opt', 'options' );
?>
<section id="contact-us" class="section bg-off-white">
    <div class="container">
        <div class="row">
            <div class="col-2 bg-off-white map-img" >
                <a href="https://www.google.com/maps/place/Holm+Utilities+Ltd/@54.9325539,-6.9226925,16.21z/data=!4m6!3m5!1s0x48606cc96bcc0d6f:0x99d838bb5091b935!8m2!3d54.9336011!4d-6.9221838!16s%2Fg%2F11t5_9c_sg?entry=ttu&g_ep=EgoyMDI1MDYzMC4wIKXMDSoASAFQAw%3D%3D" target="_blank">
                <img src="<?php echo esc_url($where_image_url); ?>" alt="">
                </a>
                Click map to find us
            </div>
            <div class="col-2 vertical_center">
                <div class="section-header">
                    <h2><?php echo esc_html($where_title); ?></h2>
                </div>
                <div class="page_content">
                    <p><?php echo $where_content; ?></p>
                </div>
                <div class="find_us_contact_wrap">

                    <div class="find_us_addr_col">

                        <div class="find_us_addr">
                            <?php echo $opts_address; ?>
                        </div>					

                    </div>

                    <div class="find_us_contact_col">

                        <div class="find_us_phone">
                            <a href="tel:<?php echo $ftr_opts_tel; ?>">
                                <?php echo $opts_tel; ?>
                            </a>
                        </div>

                        <div class="find_us_email">
                            <a href="mailto:<?php echo $ftr_opts_email; ?>">
                                <?php echo $ots_email; ?>
                            </a>
                        </div>		
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>