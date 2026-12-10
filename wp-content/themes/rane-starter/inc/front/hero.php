<?php

// Vars
$hero_bg = get_field('hero_bg');
$hero_bg_url = $hero_bg['url'];
$hero_title_main = get_field('hero_title_main');
$hero_title_sec = get_field('hero_title_sec');
$hero_content = get_field('hero_content');
$hero_btn_link = get_field('hero_btn_link');
$hero_btn_text = get_field('hero_btn_text');

?>
<div class="hero_section">
  <div class="hero_image" style=" background-image: linear-gradient(to bottom, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.6) 100%), url('https://holm-utilities.ranelabs.com/wp-content/uploads/2025/06/441197145_943882294413668_3415801333391003167_n.jpg');">
  </div>
    <div class="hero_content">
        <div class="row">
            <div class="col-2">
            <h1 class="hero_title">
                <span class="hero_title_sec"><?php echo $hero_title_sec; ?></span></br>
                <span class="hero_title_main"><?php echo $hero_title_main; ?></span>
            </h1>
            <?php if( $hero_content ): ?>
            <p class="hero_text">
                <?php echo $hero_content; ?>					
            </p>
            <?php endif; ?>

            </div>

            <div class="col-2">
                <div class="hero_form">

                </div>
            </div>
        </div>
        <?php if(have_rows('rptr_hero_usp')) : ?>
            <div class="row hero_usp">
            <?php while(have_rows('rptr_hero_usp')) : the_row();

            // Vars
            $rptr_hero_usp_text = get_sub_field('rptr_hero_usp_text');
            $rptr_hero_usp_icon = get_sub_field('rptr_hero_usp_icon');
            $rptr_hero_usp_icon_url = $rptr_hero_usp_icon['url'];
            ?>
            <div class="col-3">
                <div class="row-inverse hero_usp_item">
                    <?php echo $rptr_hero_usp_text; ?>
                    <img src="<?php echo $rptr_hero_usp_icon_url; ?>" alt="<?php echo $header_usp_text; ?>">
                </div>
            </div>

            <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</div>  