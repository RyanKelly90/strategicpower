<?php
/**
 * Homepage contact details from Company Details.
 */

$image = get_field( 'where_image' );
$title = get_field( 'where_title' );
$content = get_field( 'where_content' );
$address = get_field( 'company_addr_opt', 'options' );
$phone = trim( (string) get_field( 'company_tel_opt', 'options' ) );
$phone_url = rane_contact_phone_uri( $phone );
$email = is_email( trim( (string) get_field( 'company_email_opt', 'options' ) ) );
$map_address = trim( wp_strip_all_tags( preg_replace( '/<br\s*\/?\s*>|<\/p>/i', ' ', (string) $address ) ) );
$map_url = $map_address ? add_query_arg( array( 'api' => '1', 'query' => rawurlencode( $map_address ) ), 'https://www.google.com/maps/search/' ) : '';
?>

<section id="contact-us" class="section bg-off-white">
	<div class="container">
		<div class="row">
			<?php if ( ! empty( $image['url'] ) ) : ?>
				<div class="col-2 bg-off-white map-img">
					<?php if ( $map_url ) : ?>
						<a href="<?php echo esc_url( $map_url ); ?>" aria-label="<?php esc_attr_e( 'Find the registered office on Google Maps', 'rane-starter' ); ?>">
					<?php endif; ?>
					<img src="<?php echo esc_url( $image['url'] ); ?>" alt="">
					<?php if ( $map_url ) : ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<div class="col-2 vertical_center">
				<div class="section-header">
					<h2><?php echo esc_html( $title ); ?></h2>
				</div>
				<div class="page_content"><?php echo wp_kses_post( wpautop( $content ) ); ?></div>
				<div class="find_us_contact_wrap">
					<div class="find_us_addr_col">
						<div class="find_us_addr"><?php echo wp_kses_post( $address ); ?></div>
					</div>

					<?php if ( $phone_url || $email ) : ?>
						<div class="find_us_contact_col">
							<?php if ( $phone_url ) : ?>
								<div class="find_us_phone"><a href="<?php echo esc_url( $phone_url ); ?>"><?php echo esc_html( $phone ); ?></a></div>
							<?php endif; ?>
							<?php if ( $email ) : ?>
								<div class="find_us_email"><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a></div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php if ( shortcode_exists( 'formidable' ) ) : ?>
			<?php $enquiry_form = do_shortcode( '[formidable id=2]' ); ?>
			<?php if ( false !== strpos( $enquiry_form, '<form' ) ) : ?>
				<div class="commercial-enquiry">
					<h2><?php esc_html_e( 'Discuss your project', 'rane-starter' ); ?></h2>
					<?php echo $enquiry_form; // Formidable generates the form markup and validation. ?>
				</div>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</section>
