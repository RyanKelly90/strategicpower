<?php
/**
 * Homepage project process.
 */

$title = get_field( 'our_operations_title' ) ?: __( 'From Concept to Clean Energy', 'rane-starter' );
$intro = get_field( 'our_operations_content' );
$steps = get_field( 'commercial_project_steps' ) ?: array(
	array(
		'step_title'       => __( 'Assess your site', 'rane-starter' ),
		'step_description' => __( 'We review how and when you use electricity, along with the space and constraints at your site.', 'rane-starter' ),
	),
	array(
		'step_title'       => __( 'Design the solution', 'rane-starter' ),
		'step_description' => __( 'We size solar and battery storage around your demand and compare funding options, including a Power Purchase Agreement where suitable.', 'rane-starter' ),
	),
	array(
		'step_title'       => __( 'Deliver and commission', 'rane-starter' ),
		'step_description' => __( 'We plan the installation around your operations, coordinate the works and test the system before it goes live.', 'rane-starter' ),
	),
	array(
		'step_title'       => __( 'Monitor performance', 'rane-starter' ),
		'step_description' => __( 'Once the system is live, we review generation and performance against the project objectives.', 'rane-starter' ),
	),
);
?>
<section class="section bg-icon commercial-project" aria-labelledby="commercial-project-title">
	<div class="container">
		<div class="commercial-solutions__header">
			<h2 id="commercial-project-title"><?php echo esc_html( $title ); ?></h2>
			<?php if ( $intro ) : ?>
				<?php echo wp_kses_post( wpautop( $intro ) ); ?>
			<?php endif; ?>
		</div>
		<ol class="commercial-project__steps" role="list">
			<?php foreach ( $steps as $index => $step ) : ?>
				<li class="commercial-solution">
					<div class="commercial-solution__body">
						<span class="commercial-project__number" aria-hidden="true"><?php echo esc_html( $index + 1 ); ?></span>
						<h3><?php echo esc_html( $step['step_title'] ); ?></h3>
						<?php echo wp_kses_post( wpautop( $step['step_description'] ) ); ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
