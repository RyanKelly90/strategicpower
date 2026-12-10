<?php

// Vars
$accreds_title = get_field('accreds_title');
$accreds_content = get_field('accreds_content');

?>

<section class="section">
    <div class="container">
        <div class="row">
            <div class="col-2-big vertical_center">
                <div class="section-header">
                    <h2><?php echo $accreds_title; ?></h2>
                </div>
                <div>
                    <p><?php echo $accreds_content; ?></p>
                </div>
            </div>
            <div class="col-2-small">
                <?php if(have_rows('rptr_accreds', 'option')) : ?>
                    <div class="row accreds_row">
                    <?php while(have_rows('rptr_accreds', 'option')) : the_row(); 
                    
                        $rptr_accred_logo = get_sub_field('rptr_accred_logo');
                        $rptr_accred_logo_url = $rptr_accred_logo['url'];
                    
                    ?>
                        <div class="col-3 accreds_box">
                            <img src="<?php echo $rptr_accred_logo_url; ?>" alt="">
                        </div>

                    <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>