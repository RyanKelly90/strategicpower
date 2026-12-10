<?php
/**
 * Main Header Section
 */

// Vars
$company_logo_opt = get_field( 'company_logo_opt', 'option' );
$company_logo_opt_url = $company_logo_opt['url'] ?? '';
$company_name_opt = get_field( 'company_name_opt', 'option' );
$contact_url = is_front_page() ? '#contact-us' : home_url( '/#contact-us' );

// Nav
$nav_args = array(
	"menu" => "Main Navigation", // The menu to show
	"container" => false, // remove wrapping container
	"menu_class" => "main-browse-nav" // set class of UL
);
?>
<div class="main-header commercial-header">
	<div class="container">
		<div class="main-header__row">


			<div class="main-header__col main-header__col--logo">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="home-link">
					<img src="<?php echo esc_url( $company_logo_opt_url ); ?>" alt="<?php echo esc_attr( $company_name_opt ); ?>" class="home-link__logo">
				</a>
			</div>


			<div class="main-header__col main-header__col--nav">
				<?php wp_nav_menu($nav_args); ?>
			</div>

			<div class="commercial-header__cta">
				<a href="<?php echo esc_url( $contact_url ); ?>" class="commercial-button"><?php esc_html_e( 'Discuss your project', 'rane-starter' ); ?></a>
			</div>
			<div class="main-header__burger">
				<a href="#" class="js-toggle-nav main-header__burger-link" aria-label="<?php esc_attr_e( 'Open navigation', 'rane-starter' ); ?>">
					<i class="fa-solid fa-bars" aria-hidden="true"></i>
				</a>
			</div>
		</div>		
	</div>	
</div>
<script type="text/javascript">
jQuery.noConflict();
(function( $ ) {
	$(function() {
    	
    	/* ======================================== */  
	    /* Handle the slideout menu
	    /* ======================================== */

	    $(".js-toggle-nav, .slideout-menu-toggle").click(function(e){

	        e.preventDefault();

	        // create menu variables
	        var slideoutMenu = $('.slideout-menu');

	        // toggle open class
	        slideoutMenu.toggleClass("active");
	        
	    });

	    // Build the dropdown button
	    var toggleHTML = "";
	        toggleHTML += '<button class="dropdown-toggle">';       
	        toggleHTML += '<span class="screen-reader-text">Expand Menu</a>';   
	        toggleHTML += '</button>';

	        // Add dropdown button to relevant menu items
	    $(".slideout-menu li.menu-item-has-children > a").append(toggleHTML);

	    // When dropdown button is clicked find and toggle that menu
	    $("button.dropdown-toggle").click(function(e){      
	        
	        // Stop default behaviour and bubbling
	        e.preventDefault();
	        e.stopPropagation();

	        var lineItem = $(this).closest("li");       
	        lineItem.find(".sub-menu").slideToggle();

	        $(this).toggleClass("sub-menu-on");
	    });    	
 	});
})(jQuery);
</script>