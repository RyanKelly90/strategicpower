<?php
/**
 * The main slideout menu
 */

// Main menu
$nav_args = array(
	"menu" => "Main Navigation", // The menu to show
	"container" => false, // remove wrapping container
	"menu_class" => "mobile-main-nav" // set class of UL
);

?>
<nav id="mobile-navigation" class="slideout-menu" aria-label="<?php esc_attr_e( 'Mobile navigation', 'rane-starter' ); ?>">

	<h3><?php esc_html_e( 'Menu', 'rane-starter' ); ?>
		<button type="button" class="slideout-menu-toggle" aria-label="<?php esc_attr_e( 'Close navigation', 'rane-starter' ); ?>">×</button>
	</h3>

	<?php wp_nav_menu($nav_args); ?>

</nav>