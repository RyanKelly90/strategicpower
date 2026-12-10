<?php

$wow_delay = 0;
$what_we_do_title = get_field('what_we_do_title');
$what_we_do_intro = get_field('what_we_do_intro');

?>
<section id="what-we-do" class="section">
	<div class="container">
        <div class="section-header fade-in-up-scroll-animation-js" data-wow-delay="<?php echo $wow_delay; ?>s">
            <h2><?php echo $what_we_do_title; ?></h2>
            <p><?php echo $what_we_do_intro; ?></p>
        </div>
		<?php if(have_rows('what_we_do_boxes')) :?>
			<div class="row">
			<?php while(have_rows('what_we_do_boxes')) : the_row(); 

				//Vars
				$what_we_do_box_background = get_sub_field('what_we_do_box_background');
				$what_we_do_box_background_url = $what_we_do_box_background['url'];
				$what_we_do_box_name = get_sub_field('what_we_do_box_name');
				$what_we_do_box_desc = get_sub_field('what_we_do_box_desc');
				$home_service_link = get_sub_field('home_service_link');

			?>
				<div class="col-3 bg-img service_boxes fade-in-up-scroll-animation-js" data-wow-delay="<?php echo $wow_delay; ?>s" style="background-image: linear-gradient(to top, rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?php echo $what_we_do_box_background_url; ?>')">
					<h2><?php echo $what_we_do_box_name; ?></h2>
					<div class="service_overlay">
						<div class="service_overlay_content">
							<h3><?php echo $what_we_do_box_name; ?></h3>
							<p><?php echo $what_we_do_box_desc; ?></p>
						</div>
					</div>
				</div>
			<?php endwhile; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<script type="text/javascript">
	function toggleOverlay(event) {
	  const overlay = event.currentTarget.querySelector('.service_overlay');
	  const isVisible = overlay.style.top === '0px'; // Check if it's already visible
	  
	  // Hide all overlays first to ensure only one is active at a time
	  document.querySelectorAll('.service_overlay').forEach((ovr) => {
	    ovr.style.top = '100%'; // Hide all
	  });

	  if (!isVisible) {
	    overlay.style.top = '0'; // Slide in the clicked overlay
	  } 
	}

	// Attach the click event to service_boxes
	const serviceBoxes = document.querySelectorAll('.service_boxes');

	serviceBoxes.forEach((box) => {
	  box.addEventListener('click', toggleOverlay); // Toggle on click
	});

	document.addEventListener("DOMContentLoaded", () => {
  const elements = document.querySelectorAll(".fade-in-up-scroll-animation-js");

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, index) => { // Added index parameter
      if (entry.isIntersecting) {
        setTimeout(() => {
          entry.target.classList.add("in-view"); // Add animation class with delay
        }, index * 200); // Stagger by 200ms per element

        observer.unobserve(entry.target); // Stop observing after animation runs
      }
    });
  }, { threshold: 0.3 }); // Adjust threshold to control when animation starts

  elements.forEach((el) => observer.observe(el));
});

</script>
