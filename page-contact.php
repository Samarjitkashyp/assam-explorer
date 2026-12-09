<?php
/**
 * Template Name: Contact Us
 *
 * Custom Contact Us page template for Assam Explorer.
 *
 * @package Assam_Explorer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ae_form_status  = '';
$ae_form_message = '';

if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['ae_contact_nonce'] ) ) {
	if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ae_contact_nonce'] ) ), 'ae_contact_inquiry' ) ) {
		$ae_name    = isset( $_POST['ae_name'] ) ? sanitize_text_field( wp_unslash( $_POST['ae_name'] ) ) : '';
		$ae_email   = isset( $_POST['ae_email'] ) ? sanitize_email( wp_unslash( $_POST['ae_email'] ) ) : '';
		$ae_subject = isset( $_POST['ae_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['ae_subject'] ) ) : '';
		$ae_notes   = isset( $_POST['ae_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['ae_message'] ) ) : '';

		if ( empty( $ae_name ) || ! is_email( $ae_email ) ) {
			$ae_form_status  = 'error';
			$ae_form_message = __( 'Please enter your name and a valid email address.', 'assam-explorer' );
		} else {
			$to      = sanitize_email( get_option( 'admin_email' ) );
			$subject = ! empty( $ae_subject )
				? sprintf(
					/* translators: 1: inquiry subject, 2: traveler name */
					__( '%1$s — Inquiry from %2$s', 'assam-explorer' ),
					$ae_subject,
					$ae_name
				)
				: sprintf(
					/* translators: %s: traveler name */
					__( 'New Assam Explorer Trip Inquiry from %s', 'assam-explorer' ),
					$ae_name
				);
			$body_lines = array(
				'Name: ' . $ae_name,
				'Email: ' . $ae_email,
				'Subject: ' . ( $ae_subject ? $ae_subject : 'General Inquiry' ),
				'',
				'Description:',
				$ae_notes,
			);
			$headers = array(
				'Content-Type: text/plain; charset=UTF-8',
				'Reply-To: ' . $ae_name . ' <' . $ae_email . '>',
			);

			wp_mail( $to, $subject, implode( "\n", $body_lines ), $headers );

			$ae_form_status  = 'success';
			$ae_form_message = __( 'Thank you! Your trip inquiry has been received. Our Guwahati travel desk will reply with a custom itinerary within 2–4 hours.', 'assam-explorer' );
		}
	} else {
		$ae_form_status  = 'error';
		$ae_form_message = __( 'Security verification failed. Please refresh the page and try again.', 'assam-explorer' );
	}
}

$ae_whatsapp_url = 'https://wa.me/919127825344?text=' . rawurlencode( 'Hi Assam Explorer, I would like to plan a custom Assam & Northeast India trip.' );
$ae_maps_url     = 'https://maps.google.com/?q=Guwahati,Assam,India';

$ae_contact_faqs = array(
	array(
		'question' => __( 'How quickly will I receive a response to my trip inquiry?', 'assam-explorer' ),
		'answer'   => __( 'Our Guwahati travel desk responds to all inquiries within 2–4 hours during working hours (Mon–Sat, 9:00 AM – 7:00 PM IST). For urgent travel or active bookings, our WhatsApp and phone support operate 24/7.', 'assam-explorer' ),
	),
	array(
		'question' => __( 'Do you provide customized Assam and Northeast India itineraries?', 'assam-explorer' ),
		'answer'   => __( 'Yes. Every itinerary is tailored to your travel dates, group size, pace, and budget—whether you want a Kaziranga & Majuli wildlife-heritage circuit, a Meghalaya waterfall trail, or an Arunachal Pradesh mountain expedition.', 'assam-explorer' ),
	),
	array(
		'question' => __( 'Do you handle Kaziranga safari permits and Inner Line Permits (ILP)?', 'assam-explorer' ),
		'answer'   => __( 'Yes, our local operations team arranges Kaziranga National Park jeep and elephant safari permits in advance, along with Inner Line Permits (ILP) required for Arunachal Pradesh, Nagaland, and Mizoram.', 'assam-explorer' ),
	),
	array(
		'question' => __( 'Can you arrange Guwahati Airport (GAU) pickup and local cabs?', 'assam-explorer' ),
		'answer'   => __( 'Absolutely. We provide verified local drivers experienced in Assam and Northeast hill routes, with seamless pickup and drop-off from Lokpriya Gopinath Bordoloi International Airport (GAU) and Guwahati Railway Station.', 'assam-explorer' ),
	),
	array(
		'question' => __( 'What is your booking, rescheduling, and cancellation policy?', 'assam-explorer' ),
		'answer'   => __( 'You can lock in your custom itinerary with a transparent advance deposit. We offer flexible date rescheduling for weather or flight disruptions and share clear, itemized cancellation terms before you confirm.', 'assam-explorer' ),
	),
);

$ae_faq_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array(),
);

foreach ( $ae_contact_faqs as $ae_faq_item ) {
	$ae_faq_schema['mainEntity'][] = array(
		'@type'          => 'Question',
		'name'           => $ae_faq_item['question'],
		'acceptedAnswer' => array(
			'@type' => 'Answer',
			'text'  => $ae_faq_item['answer'],
		),
	);
}

get_header();
?>

<main id="primary" class="site-main ae-contact-page">

	<!-- 1. Hero Banner -->
	<section class="ae-contact-hero" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/brahmaputra.jpg' ); ?>');">
		<div class="ae-contact-hero__overlay" aria-hidden="true"></div>
		<div class="ae-container ae-contact-hero__inner">
			<span class="ae-eyebrow ae-eyebrow--gold"><?php esc_html_e( 'GUWAHATI TRAVEL DESK • ASSAM & NORTHEAST INDIA', 'assam-explorer' ); ?></span>
			<h1 class="ae-contact-hero__title"><?php esc_html_e( 'Start Planning Your Assam & Northeast Journey', 'assam-explorer' ); ?></h1>
			<p class="ae-contact-hero__subtitle"><?php esc_html_e( 'Speak directly with our Guwahati-based local experts for custom itineraries, Kaziranga safari permits, verified tea-estate stays, and Inner Line Permit (ILP) assistance.', 'assam-explorer' ); ?></p>
			<div class="ae-contact-hero__actions">
				<a href="tel:+919127825344" class="ae-btn ae-btn-outline">
					<i class="fa-solid fa-phone" aria-hidden="true"></i>
					<span><?php esc_html_e( 'Call +91 9127825344', 'assam-explorer' ); ?></span>
				</a>
			</div>
		</div>
	</section>

	<!-- 2. Floating Quick Contact Cards -->
	<section class="ae-quick-contact" aria-label="<?php esc_attr_e( 'Quick Contact Channels', 'assam-explorer' ); ?>">
		<div class="ae-container">
			<div class="ae-quick-contact__grid">
				<a href="tel:+919127825344" class="ae-quick-card">
					<div class="ae-quick-card__icon">
						<i class="fa-solid fa-phone-volume" aria-hidden="true"></i>
					</div>
					<div class="ae-quick-card__body">
						<span class="ae-quick-card__label"><?php esc_html_e( 'Call Travel Experts', 'assam-explorer' ); ?></span>
						<strong class="ae-quick-card__value">+91 9127825344</strong>
						<span class="ae-quick-card__meta"><?php esc_html_e( 'Mon–Sat, 9 AM – 7 PM IST', 'assam-explorer' ); ?></span>
					</div>
				</a>

				<a href="mailto:info@assamexplorer.com" class="ae-quick-card">
					<div class="ae-quick-card__icon">
						<i class="fa-solid fa-envelope" aria-hidden="true"></i>
					</div>
					<div class="ae-quick-card__body">
						<span class="ae-quick-card__label"><?php esc_html_e( 'Email Inquiries', 'assam-explorer' ); ?></span>
						<strong class="ae-quick-card__value">info@assamexplorer.com</strong>
						<span class="ae-quick-card__meta"><?php esc_html_e( '2–4 hour response SLA', 'assam-explorer' ); ?></span>
					</div>
				</a>

				<a href="<?php echo esc_url( $ae_maps_url ); ?>" target="_blank" rel="noopener noreferrer" class="ae-quick-card">
					<div class="ae-quick-card__icon ae-quick-card__icon--gold">
						<i class="fa-solid fa-location-dot" aria-hidden="true"></i>
					</div>
					<div class="ae-quick-card__body">
						<span class="ae-quick-card__label"><?php esc_html_e( 'Guwahati Hub Office', 'assam-explorer' ); ?></span>
						<strong class="ae-quick-card__value"><?php esc_html_e( 'GS Road, Guwahati', 'assam-explorer' ); ?></strong>
						<span class="ae-quick-card__meta"><?php esc_html_e( 'Assam 781005 • Get Directions', 'assam-explorer' ); ?></span>
					</div>
				</a>
			</div>
		</div>
	</section>

	<!-- 3. 2-Column Inquiry Section -->
	<section class="ae-contact-main" id="inquiry-form">
		<div class="ae-container">
			<div class="ae-contact-grid">

				<!-- Left Column: Inquiry Form (CF7 Auto-Detection + Styled Fallback) -->
				<div class="ae-contact-form-card">
					<div class="ae-contact-form-card__head">
						<span class="ae-eyebrow"><?php esc_html_e( 'CUSTOM TRIP INQUIRY', 'assam-explorer' ); ?></span>
						<h2 class="ae-section-title"><?php esc_html_e( 'Tell Us About Your Dream Trip', 'assam-explorer' ); ?></h2>
						<p class="ae-contact-sla-note">
							<i class="fa-regular fa-clock" aria-hidden="true"></i>
							<span><?php esc_html_e( 'We reply with a custom itinerary within 2–4 hours — zero obligation.', 'assam-explorer' ); ?></span>
						</p>
					</div>

					<?php
					$ae_cf7_rendered = false;

					if ( have_posts() ) {
						while ( have_posts() ) {
							the_post();
							$ae_raw_content = get_the_content();
							if ( ! empty( $ae_raw_content ) && has_shortcode( $ae_raw_content, 'contact-form-7' ) ) {
								echo '<div class="ae-cf7-wrap">';
								the_content();
								echo '</div>';
								$ae_cf7_rendered = true;
							}
						}
					}

					if ( ! $ae_cf7_rendered ) :
						?>
						<?php if ( ! empty( $ae_form_message ) ) : ?>
							<div class="ae-form-alert ae-form-alert--<?php echo esc_attr( $ae_form_status ); ?>" role="status">
								<?php echo esc_html( $ae_form_message ); ?>
							</div>
						<?php endif; ?>

						<form class="ae-inquiry-form" action="<?php echo esc_url( get_permalink() ); ?>#inquiry-form" method="post">
							<?php wp_nonce_field( 'ae_contact_inquiry', 'ae_contact_nonce' ); ?>

							<div class="ae-form-row">
								<div class="ae-form-field">
									<label for="ae-name" class="ae-form-label"><?php esc_html_e( 'Name', 'assam-explorer' ); ?> <span aria-hidden="true">*</span></label>
									<input type="text" id="ae-name" name="ae_name" placeholder="<?php esc_attr_e( 'e.g. Ananya Sharma', 'assam-explorer' ); ?>" required>
								</div>
								<div class="ae-form-field">
									<label for="ae-email" class="ae-form-label"><?php esc_html_e( 'Email', 'assam-explorer' ); ?> <span aria-hidden="true">*</span></label>
									<input type="email" id="ae-email" name="ae_email" placeholder="<?php esc_attr_e( 'you@example.com', 'assam-explorer' ); ?>" required>
								</div>
							</div>

							<div class="ae-form-field">
								<label for="ae-subject" class="ae-form-label"><?php esc_html_e( 'Subject', 'assam-explorer' ); ?></label>
								<input type="text" id="ae-subject" name="ae_subject" placeholder="<?php esc_attr_e( 'e.g. Kaziranga & Majuli Trip Inquiry', 'assam-explorer' ); ?>">
							</div>

							<div class="ae-form-field">
								<label for="ae-message" class="ae-form-label"><?php esc_html_e( 'Description', 'assam-explorer' ); ?></label>
								<textarea id="ae-message" name="ae_message" rows="4" placeholder="<?php esc_attr_e( 'Tell us about your preferred destinations, travel dates, group size, or special requests...', 'assam-explorer' ); ?>"></textarea>
							</div>

							<button type="submit" class="ae-btn ae-btn-primary ae-form-submit">
								<span><?php esc_html_e( 'Request Custom Itinerary', 'assam-explorer' ); ?></span>
								<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
							</button>
						</form>
					<?php endif; ?>
				</div>

				<!-- Right Column: Guwahati Travel Desk, Office Hours & Map -->
				<aside class="ae-contact-sidebar" aria-label="<?php esc_attr_e( 'Guwahati Travel Desk Details', 'assam-explorer' ); ?>">
					<div class="ae-desk-card">
						<span class="ae-eyebrow"><?php esc_html_e( 'ASSAM TRAVEL DESK', 'assam-explorer' ); ?></span>
						<h3 class="ae-desk-card__title"><?php esc_html_e( 'Direct Local Support in Guwahati', 'assam-explorer' ); ?></h3>
						<p class="ae-desk-card__desc"><?php esc_html_e( 'Prefer a quick voice call or WhatsApp chat? Connect straight with our trip planners—never an outsourced call center.', 'assam-explorer' ); ?></p>

						<ul class="ae-desk-list">
							<li>
								<i class="fa-solid fa-building" aria-hidden="true"></i>
								<div>
									<strong><?php esc_html_e( 'Guwahati Operations Hub', 'assam-explorer' ); ?></strong>
									<span><?php esc_html_e( 'GS Road, Christian Basti, Guwahati, Assam 781005', 'assam-explorer' ); ?></span>
								</div>
							</li>
							<li>
								<i class="fa-regular fa-clock" aria-hidden="true"></i>
								<div>
									<strong><?php esc_html_e( 'Office Hours', 'assam-explorer' ); ?></strong>
									<span><?php esc_html_e( 'Mon – Sat: 9:00 AM – 7:00 PM IST', 'assam-explorer' ); ?></span>
									<span class="ae-desk-badge"><?php esc_html_e( '24/7 Active On-Trip Support', 'assam-explorer' ); ?></span>
								</div>
							</li>
							<li>
								<i class="fa-solid fa-phone" aria-hidden="true"></i>
								<div>
									<strong><?php esc_html_e( 'Phone &amp; WhatsApp', 'assam-explorer' ); ?></strong>
									<a href="tel:+919127825344">+91 9127825344</a>
								</div>
							</li>
							<li>
								<i class="fa-solid fa-envelope" aria-hidden="true"></i>
								<div>
									<strong><?php esc_html_e( 'Email Desk', 'assam-explorer' ); ?></strong>
									<a href="mailto:info@assamexplorer.com">info@assamexplorer.com</a>
								</div>
							</li>
						</ul>

						<div class="ae-desk-trust">
							<span><i class="fa-solid fa-circle-check" aria-hidden="true"></i> <?php esc_html_e( 'Local Guwahati Fleet', 'assam-explorer' ); ?></span>
							<span><i class="fa-solid fa-circle-check" aria-hidden="true"></i> <?php esc_html_e( 'No Hidden Permit / Toll Costs', 'assam-explorer' ); ?></span>
						</div>
					</div>
				</aside>

			</div>
		</div>
	</section>

	<!-- 4. Why Book With Us / Response SLA Strip -->
	<section class="ae-contact-sla" aria-labelledby="ae-sla-heading">
		<div class="ae-container">
			<div class="ae-section-head">
				<span class="ae-eyebrow"><?php esc_html_e( 'OUR SERVICE PROMISE', 'assam-explorer' ); ?></span>
				<h2 id="ae-sla-heading" class="ae-section-title"><?php esc_html_e( 'Why Travelers Trust Assam Explorer', 'assam-explorer' ); ?></h2>
				<p class="ae-section-sub"><?php esc_html_e( 'Local expertise, rapid response times, and transparent pricing from your first message to your return flight.', 'assam-explorer' ); ?></p>
			</div>

			<div class="ae-sla-grid">
				<article class="ae-sla-card">
					<div class="ae-sla-card__icon">
						<i class="fa-solid fa-bolt" aria-hidden="true"></i>
					</div>
					<h3><?php esc_html_e( '2–4 Hour Response SLA', 'assam-explorer' ); ?></h3>
					<p><?php esc_html_e( 'Receive a tailored day-by-day route and transparent quote from our Guwahati planners within hours.', 'assam-explorer' ); ?></p>
				</article>

				<article class="ae-sla-card">
					<div class="ae-sla-card__icon">
						<i class="fa-solid fa-headset" aria-hidden="true"></i>
					</div>
					<h3><?php esc_html_e( '24/7 On-Trip Support', 'assam-explorer' ); ?></h3>
					<p><?php esc_html_e( 'Dedicated local coordinator on call throughout your journey for ferry timings, safaris, and route updates.', 'assam-explorer' ); ?></p>
				</article>

				<article class="ae-sla-card">
					<div class="ae-sla-card__icon">
						<i class="fa-solid fa-indian-rupee-sign" aria-hidden="true"></i>
					</div>
					<h3><?php esc_html_e( 'Zero Hidden Costs', 'assam-explorer' ); ?></h3>
					<p><?php esc_html_e( 'Clear itemized quotes covering verified stays, driver allowances, state tolls, and parking upfront.', 'assam-explorer' ); ?></p>
				</article>
			</div>
		</div>
	</section>

	<!-- 5. Contact FAQs + FAQPage JSON-LD -->
	<section class="ae-section ae-faq" aria-labelledby="ae-contact-faq-heading">
		<div class="ae-container">
			<div class="ae-section-head">
				<span class="ae-eyebrow"><?php esc_html_e( 'CONTACT &amp; BOOKING FAQS', 'assam-explorer' ); ?></span>
				<h2 id="ae-contact-faq-heading" class="ae-section-title"><?php esc_html_e( 'Frequently Asked Questions', 'assam-explorer' ); ?></h2>
				<p class="ae-section-sub"><?php esc_html_e( 'Everything you need to know before reaching out to plan your Assam &amp; Northeast trip.', 'assam-explorer' ); ?></p>
			</div>

			<div class="ae-faq-list ae-faq-list--single">
				<?php foreach ( $ae_contact_faqs as $ae_idx => $ae_faq ) : ?>
					<?php $ae_is_first = ( 0 === $ae_idx ); ?>
					<div class="ae-faq-item<?php echo $ae_is_first ? ' active' : ''; ?>">
						<button type="button" class="ae-faq-question<?php echo $ae_is_first ? ' active' : ''; ?>" aria-expanded="<?php echo $ae_is_first ? 'true' : 'false'; ?>">
							<span><?php echo esc_html( $ae_faq['question'] ); ?></span>
							<span class="ae-faq-icon" aria-hidden="true">+</span>
						</button>
						<div class="ae-faq-answer<?php echo $ae_is_first ? ' active' : ''; ?>">
							<p><?php echo esc_html( $ae_faq['answer'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

</main>

<script type="application/ld+json"><?php echo wp_json_encode( $ae_faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

<?php
get_footer();
