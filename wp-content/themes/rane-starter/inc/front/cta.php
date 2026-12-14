<?php
/**
 * Closing homepage call to action.
 */

$cta_text = get_field( 'cta_text' );
$cta_button_text = get_field( 'cta_button_text' );
$cta_button_link = get_field( 'cta_button_link' );

if ( $cta_text ) :
	?>
	<section class="ftr_cta_bar">
		<div class="container ftr_cta_bar__inner">
			<h2><?php echo esc_html( $cta_text ); ?></h2>
			<?php if ( $cta_button_text && $cta_button_link ) : ?>
				<a href="<?php echo esc_url( $cta_button_link ); ?>" class="commercial-button commercial-button--hero">
					<?php echo esc_html( $cta_button_text ); ?>
				</a>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
