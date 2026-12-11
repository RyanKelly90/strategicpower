<?php
/**
 * Commercial energy solution cards.
 */

$title = get_field( 'what_we_do_title' );
if ( ! $title || 0 === strpos( wp_strip_all_tags( $title ), 'We’ll design a solar and battery system around the way you use energy' ) ) {
	$title = __( 'On-site energy solutions', 'rane-starter' );
}
$intro = get_field( 'what_we_do_intro' );
$solution_images = array(
	'commercial-solar-pv'       => 'commercial-rooftop-solar.jpg',
	'power-purchase-agreements' => 'energy-project-planning.jpg',
	'energy-storage-solutions'  => 'commercial-battery-storage.jpg',
);
?>

<section id="what-we-do" class="section commercial-solutions" aria-labelledby="commercial-solutions-title">
	<div class="container">
		<div class="commercial-solutions__header">
			<h2 id="commercial-solutions-title"><?php echo esc_html( $title ); ?></h2>
			<?php if ( $intro ) : ?>
				<?php echo wp_kses_post( wpautop( $intro ) ); ?>
			<?php endif; ?>
		</div>
		<?php if ( have_rows( 'what_we_do_boxes' ) ) : ?>
			<div class="commercial-solutions__grid">
				<?php while ( have_rows( 'what_we_do_boxes' ) ) : the_row(); ?>
					<?php
					$name = get_sub_field( 'what_we_do_box_name' );
					$description = get_sub_field( 'what_we_do_box_desc' );
					$image_file = $solution_images[ sanitize_title( (string) $name ) ] ?? '';
					if ( $image_file ) {
						$image_url = get_theme_file_uri( '/images/homepage/' . $image_file );
					} else {
						$image = get_sub_field( 'what_we_do_box_background' );
						$image_url = $image['url'] ?? '';
					}
					?>
					<article class="commercial-solution">
						<?php if ( ! empty( $image_url ) ) : ?>
							<img class="commercial-solution__image" src="<?php echo esc_url( $image_url ); ?>" alt="" loading="lazy" decoding="async">
						<?php endif; ?>
						<div class="commercial-solution__body">
							<h3><?php echo esc_html( $name ); ?></h3>
							<?php echo wp_kses_post( wpautop( $description ) ); ?>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
