
<?php
/**
 * Main footer section
 */

// Vars
$ftr_opts_logo = (get_field('company_logo_ftr_opt','options')) ? get_field('company_logo_ftr_opt','options') : get_field('company_logo_opt','options');
$ftr_opts_logo_url = $ftr_opts_logo[ 'url' ];


$ftr_opts_address = get_field( 'company_addr_opt', 'options' );
$ftr_opts_tel = get_field( 'company_tel_opt', 'options' );
$ftr_opts_email = get_field( 'company_email_opt', 'options' );

$ftr_opts_facebook = get_field( 'facebook_link_opt', 'options' );
$ftr_opts_twit = get_field( 'twitter_link_opt', 'options' );
$ftr_opts_insta = get_field( 'instagram_link_opt', 'options' );
$ftr_opts_linkedin = get_field( 'linkedin_link_opt', 'options' );

// Footer Nav
$nav_args = array(
	"menu" => "Main Navigation", // The menu to show
	"container" => false, // remove wrapping container
	"menu_class" => "footer-browse-nav" // set class of UL
);

?>
<footer id="colophon" class="site-footer">
	<div class="site-footer-main">
		<div class="container">
			<div class="site-footer-main__row">

				<!-- Column 1: Logo & Description -->
				<div class="site-footer-main__col site-footer-main__col--blurb">

					<img src="<?php echo $ftr_opts_logo_url; ?>" alt="<?php echo $site_name; ?>" class="site-footer__logo">

				</div><!-- .site-footer-main__col -->


				<!-- Column 2: Main Navigation -->
				<div class="site-footer-main__col site-footer-main__col--links">

					<div class="footer-nav-wrap footer-nav-wrap--browse">
						<?php wp_nav_menu($nav_args); ?>
					</div>

				</div><!-- .site-footer-main__col -->

				<!-- Column 4: Legal Menu Links -->
				<div class="site-footer-main__col site-footer-main__col--legal">

					<div class="site-footer__link-wrap site-footer__link-wrap--tel">
						<a href="tel:<?php echo $ftr_opts_tel; ?>" class="site-footer__link site-footer__link--tel">
							<?php echo $ftr_opts_tel; ?>
						</a>
					</div>

					<div class="site-footer__link-wrap site-footer__link-wrap--email">
						<a href="mailto:<?php echo $ftr_opts_email; ?>" class="site-footer__link site-footer__link--email">
							<?php echo $ftr_opts_email; ?>
						</a>
					</div>					
				</div><!-- .site-footer-main__col -->
				
			</div>		
		</div>
	</div>

	<div class="site-info">
		<div class="container">
			<p class="site-info__text">
				<span class="site-info__copyright">Copyright &copy; <?php echo date('Y'); ?> <?php echo $site_name; ?></span>	
				<span class="site-info__designby">Website by <a href="https://makeitrane.com" target="_blank" rel="nofollow"><img src="/wp-content/uploads/2025/07/rane-logo-1-1.svg" class="ftr_rane_logo"></a></span>		
			</p>
		</div>
	</div>
</footer>