<?php

	//Vars
	$cta_text = get_field('cta_text');
	$cta_button_text = get_field('cta_button_text');
	$cta_button_link = get_field('cta_button_link');



if($cta_text) :
?>
<section class="ftr_cta_bar">
	<div class="container">
		<div class="row">
			<div class="col-2-big ftr_cta_bar_txt fade-in-left-scroll-animation">
				<h2><?php echo $cta_text; ?></h2>
			</div>
			<div class="col-2-small ftr_cta_bar_btn fade-in-scroll-animation">
				<a href="<?php echo $cta_button_link; ?>" class="site-btn site-btn-blk">
					<span><?php echo $cta_button_text; ?></span>
				</a>
			</div>			
		</div>
	</div>
</section>
<?php endif;?>