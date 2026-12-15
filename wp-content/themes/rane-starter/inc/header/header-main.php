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
				<button type="button" class="js-toggle-nav main-header__burger-link" aria-controls="mobile-navigation" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open navigation', 'rane-starter' ); ?>">
					<i class="fa-solid fa-bars" aria-hidden="true"></i>
				</button>
			</div>
		</div>		
	</div>	
</div>
<script>
jQuery(function ($) {
	const menu = $('#mobile-navigation');
	const toggle = $('.js-toggle-nav');
	const close = menu.find('.slideout-menu-toggle');

	function setOpen(open, restoreFocus = false) {
		toggle.attr('aria-expanded', String(open));
		menu.toggleClass('active', open);
		if (open) {
			close.trigger('focus');
		} else if (restoreFocus) {
			toggle.trigger('focus');
		}
	}

	toggle.on('click', () => setOpen(!menu.hasClass('active')));
	close.on('click', () => setOpen(false, true));
	menu.on('click', 'a', () => setOpen(false));
	$(document).on('keydown', (event) => {
		if (event.key === 'Escape' && menu.hasClass('active')) {
			setOpen(false, true);
		}
	});

	menu.find('li.menu-item-has-children > a').after(
		$('<button>', {
			type: 'button',
			class: 'dropdown-toggle',
			'aria-expanded': 'false',
			'aria-label': <?php echo wp_json_encode( __( 'Toggle submenu', 'rane-starter' ), JSON_HEX_TAG ); ?>
		})
	);
	menu.on('click', '.dropdown-toggle', function () {
		const button = $(this);
		const open = button.attr('aria-expanded') === 'true';
		button.attr('aria-expanded', String(!open)).toggleClass('sub-menu-on', !open);
		button.siblings('.sub-menu').toggle(!open);
	});
});
</script>
