<?php
/**
 * Sectors served by Strategic Power.
 */

$sectors = array(
	array(
		'title'       => __( 'Commercial property', 'rane-starter' ),
		'icon'        => 'fa-building',
		'description' => __( 'Use rooftop solar to reduce the electricity your buildings buy from the grid.', 'rane-starter' ),
	),
	array(
		'title'       => __( 'Industrial & manufacturing', 'rane-starter' ),
		'icon'        => 'fa-industry',
		'description' => __( 'Size solar and battery storage around your site’s demand and operating hours.', 'rane-starter' ),
	),
	array(
		'title'       => __( 'Logistics & distribution', 'rane-starter' ),
		'icon'        => 'fa-truck',
		'description' => __( 'Put large warehouse roofs to work generating electricity on site.', 'rane-starter' ),
	),
	array(
		'title'       => __( 'Public sector estates', 'rane-starter' ),
		'icon'        => 'fa-landmark',
		'description' => __( 'Explore on-site energy options that support long-term budgets and carbon targets.', 'rane-starter' ),
	),
);
?>

<section id="who-we-work-with" class="section commercial-sectors" aria-labelledby="commercial-sectors-title">
	<div class="container">
		<div class="commercial-solutions__header">
			<h2 id="commercial-sectors-title"><?php esc_html_e( 'Who we work with', 'rane-starter' ); ?></h2>
			<p><?php esc_html_e( 'We help organisations with high electricity demand make more of the space and energy they already have.', 'rane-starter' ); ?></p>
		</div>
		<ul class="commercial-sectors__grid" role="list">
			<?php foreach ( $sectors as $sector ) : ?>
				<li class="commercial-solution commercial-solution__body">
					<h3>
						<span class="commercial-sectors__icon" aria-hidden="true"><i class="fa-solid <?php echo esc_attr( $sector['icon'] ); ?>"></i></span>
						<?php echo esc_html( $sector['title'] ); ?>
					</h3>
					<p><?php echo esc_html( $sector['description'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
