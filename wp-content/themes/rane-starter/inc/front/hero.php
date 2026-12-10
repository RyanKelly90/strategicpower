<?php
/**
 * Commercial energy homepage hero.
 */

$hero_image = get_field( 'hero_bg' );
if ( empty( $hero_image['url'] ) ) {
	$solutions = get_field( 'what_we_do_boxes' );
	$hero_image = $solutions[0]['what_we_do_box_background'] ?? array();
}

$hero_title = trim( wp_strip_all_tags( (string) get_field( 'hero_title_main' ) ) );
if ( '' === $hero_title || 'Renewable Energy Solutions That Work for You' === $hero_title ) {
	$hero_title = __( 'On-site energy for businesses with high electricity demand', 'rane-starter' );
}

$hero_content = get_field( 'hero_content' ) ?: __( 'Explore commercial solar, battery storage and Power Purchase Agreements shaped around how your site uses electricity.', 'rane-starter' );
$hero_link = get_field( 'hero_btn_link' );
$hero_url = is_array( $hero_link ) ? ( $hero_link['url'] ?? '' ) : $hero_link;
$hero_label = get_field( 'hero_btn_text' ) ?: __( 'Discuss your project', 'rane-starter' );
?>

<section class="commercial-hero" aria-labelledby="commercial-hero-title">
	<?php if ( ! empty( $hero_image['url'] ) ) : ?>
		<img class="commercial-hero__image" src="<?php echo esc_url( $hero_image['url'] ); ?>" alt="" fetchpriority="high">
	<?php endif; ?>
	<div class="commercial-hero__content">
		<h1 id="commercial-hero-title"><?php echo esc_html( $hero_title ); ?></h1>
		<div class="commercial-hero__intro"><?php echo wp_kses_post( wpautop( $hero_content ) ); ?></div>
		<a class="commercial-button commercial-button--hero" href="<?php echo esc_url( $hero_url ?: '#contact-us' ); ?>"><?php echo esc_html( $hero_label ); ?></a>

		<?php if ( have_rows( 'rptr_hero_usp' ) ) : ?>
			<ul class="commercial-hero__benefits">
				<?php while ( have_rows( 'rptr_hero_usp' ) ) : the_row(); ?>
					<li><?php echo esc_html( get_sub_field( 'rptr_hero_usp_text' ) ); ?></li>
				<?php endwhile; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
