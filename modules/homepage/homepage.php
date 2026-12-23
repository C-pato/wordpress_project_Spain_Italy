<?php
/**
 * Erasmus+ homepage module — Team 1, Sprint 1.
 *
 * Registers the [erasmus_homepage] shortcode, which renders the whole homepage.
 * Put the shortcode in the content of the existing WordPress "Home" page.
 *
 * FILES OF THIS MODULE
 *   homepage.php  (Student 1) -> shortcode + HTML structure (this file)
 *   homepage.css  (Student 2) -> all the styling
 *   homepage.js   (Student 3) -> all the interactions
 *
 * The CSS and JS files are enqueued ONLY on pages where the shortcode is
 * rendered, so they cannot affect (or conflict with) the rest of the site.
 *
 * ---------------------------------------------------------------------------
 * HTML CONTRACT FOR STUDENT 2 (CSS) AND STUDENT 3 (JS)
 * ---------------------------------------------------------------------------
 * Everything lives inside <div class="erasmus-home">. Naming is BEM with the
 * prefix "erasmus-home", so scope your CSS selectors under .erasmus-home.
 *
 *   section#hero          .erasmus-home__hero
 *   section#about         .erasmus-home__about       (Erasmus+ introduction)
 *   section#open-calls    .erasmus-home__calls       (3 calls + "all calls" button)
 *   section#how-to-apply  .erasmus-home__apply       (3 ordered steps)
 *   section#faq           .erasmus-home__faq         (accordion)
 *   section#contact       .erasmus-home__contact
 *
 * Reusable classes:
 *   .erasmus-home__container   width-limited wrapper inside every section
 *   .erasmus-home__title       section heading (h2)
 *   .erasmus-home__lead        intro paragraph under a heading
 *   .erasmus-home__btn         button/link; modifiers: --primary, --secondary
 *
 * JS hooks (data attributes, do not style them, do not rename them):
 *   [data-erasmus-home]        root element of the homepage
 *   [data-erasmus-faq]         FAQ container
 *   [data-erasmus-faq-item]    each FAQ item (a <details> element)
 *   [data-erasmus-calls]       container where the calls shortcode is printed
 *
 * Classes ADDED BY homepage.js (Student 3). Student 2: style them in the CSS.
 *   .erasmus-home--js   put on [data-erasmus-home] only when animations are active
 *                       (use it to hide the sections at the start)
 *   .is-visible         put on each <section> when the visitor scrolls to it
 *                       (use it to show the section with a fade-in)
 *
 * The FAQ uses native <details>/<summary>, so it works even without JS.
 * homepage.js keeps only one FAQ item open at a time, makes the "#how-to-apply"
 * link scroll smoothly and fades the sections in while scrolling.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Direct access is not allowed.
}

/**
 * Text domain used by this module. Change it here if the main plugin uses
 * a different one.
 */
if ( ! defined( 'ERASMUS_HOMEPAGE_TEXTDOMAIN' ) ) {
	define( 'ERASMUS_HOMEPAGE_TEXTDOMAIN', 'erasmus' );
}

/**
 * Name of the shortcode (WITHOUT square brackets) built by Team 2 that prints
 * the "3 open calls" preview. Team 2 has not told us the final name yet:
 * change it here, or from any file with
 *   add_filter( 'erasmus_homepage_calls_shortcode', fn() => 'real_name' );
 */
function erasmus_homepage_calls_shortcode_tag() {
	return sanitize_key( apply_filters( 'erasmus_homepage_calls_shortcode', 'erasmus_open_calls' ) );
}

/**
 * Register the shortcode.
 */
function erasmus_homepage_register_shortcode() {
	add_shortcode( 'erasmus_homepage', 'erasmus_homepage_shortcode' );
}
add_action( 'init', 'erasmus_homepage_register_shortcode' );

/**
 * Enqueue the module assets. Called only from the shortcode callback, so the
 * files are loaded only when the homepage is actually displayed.
 */
function erasmus_homepage_enqueue_assets() {
	$dir = plugin_dir_path( __FILE__ );
	$url = plugin_dir_url( __FILE__ );

	if ( file_exists( $dir . 'homepage.css' ) ) {
		wp_enqueue_style(
			'erasmus-homepage',
			$url . 'homepage.css',
			array(),
			(string) filemtime( $dir . 'homepage.css' )
		);
	}

	if ( file_exists( $dir . 'homepage.js' ) ) {
		wp_enqueue_script(
			'erasmus-homepage',
			$url . 'homepage.js',
			array(),
			(string) filemtime( $dir . 'homepage.js' ),
			true // Load in the footer.
		);
	}
}

/**
 * Load CSS and JS in the <head>, BEFORE the page is drawn.
 *
 * Why: if the files are requested only inside the shortcode, WordPress prints
 * the CSS late (in the footer) and the visitor sees the page without style for
 * a moment. Here we check if the current page contains [erasmus_homepage]
 * and, if so, we load the files early.
 *
 * The enqueue inside the shortcode stays as a backup (for example when the
 * shortcode is printed by a widget or a template). WordPress never loads the
 * same file twice, so it is safe.
 */
function erasmus_homepage_enqueue_assets_early() {
	if ( ! is_singular() ) {
		return;
	}

	$current_post = get_post();
	if ( $current_post && has_shortcode( $current_post->post_content, 'erasmus_homepage' ) ) {
		erasmus_homepage_enqueue_assets();
	}
}
add_action( 'wp_enqueue_scripts', 'erasmus_homepage_enqueue_assets_early' );

/**
 * Shortcode callback: [erasmus_homepage]
 *
 * @return string The homepage HTML.
 */
function erasmus_homepage_shortcode() {
	erasmus_homepage_enqueue_assets();

	$td = ERASMUS_HOMEPAGE_TEXTDOMAIN;

	// Where the "all open calls" button leads. The site already has a /calls/ page.
	$calls_url = apply_filters( 'erasmus_homepage_calls_url', home_url( '/calls/' ) );

	// Official contact data of the school (same data shown in the site footer).
	$contact = apply_filters(
		'erasmus_homepage_contact',
		array(
			'address' => 'Via Giovanni Domenico Cassini, 3, 40133 Bologna BO, Italy',
			'website' => 'https://www.belluzzifioravanti.edu.it',
			'email'   => 'bois02300g@istruzione.it',
		)
	);

	ob_start();
	?>
	<div class="erasmus-home" data-erasmus-home>

		<!-- 1. HERO -->
		<section id="hero" class="erasmus-home__hero" aria-labelledby="erasmus-hero-title">
			<div class="erasmus-home__container erasmus-home__hero-inner">
				<p class="erasmus-home__eyebrow"><?php echo esc_html__( 'IIS Belluzzi-Fioravanti · Bologna', $td ); ?></p>
				<h1 id="erasmus-hero-title" class="erasmus-home__hero-title">
					<?php echo esc_html__( 'Your European adventure starts here', $td ); ?>
				</h1>
				<p class="erasmus-home__hero-subtitle">
					<?php echo esc_html__( 'Erasmus+ gives you the chance to build real professional skills through an internship abroad.', $td ); ?>
				</p>
				<div class="erasmus-home__hero-actions">
					<a class="erasmus-home__btn erasmus-home__btn--primary" href="<?php echo esc_url( $calls_url ); ?>">
						<?php echo esc_html__( 'See open calls', $td ); ?>
					</a>
					<a class="erasmus-home__btn erasmus-home__btn--secondary" href="#how-to-apply">
						<?php echo esc_html__( 'How to apply', $td ); ?>
					</a>
				</div>
			</div>
		</section>

		<!-- 2. ERASMUS+ INTRODUCTION -->
		<section id="about" class="erasmus-home__about" aria-labelledby="erasmus-about-title">
			<div class="erasmus-home__container">
				<h2 id="erasmus-about-title" class="erasmus-home__title">
					<?php echo esc_html__( 'What is Erasmus+?', $td ); ?>
				</h2>
				<p class="erasmus-home__lead">
					<?php echo esc_html__( 'Erasmus+ is the European Union programme that supports education, training, youth and sport across Europe. At IIS Belluzzi-Fioravanti it lets students and staff spend a period of mobility abroad.', $td ); ?>
				</p>
				<ul class="erasmus-home__about-list">
					<li class="erasmus-home__about-item">
						<h3 class="erasmus-home__about-heading"><?php echo esc_html__( 'Student mobility', $td ); ?></h3>
						<p><?php echo esc_html__( '4th and 5th year students do a 4-week internship in a partner company in Europe.', $td ); ?></p>
					</li>
					<li class="erasmus-home__about-item">
						<h3 class="erasmus-home__about-heading"><?php echo esc_html__( 'Staff mobility', $td ); ?></h3>
						<p><?php echo esc_html__( 'School staff can take part in job shadowing and training courses abroad, lasting a few days.', $td ); ?></p>
					</li>
					<li class="erasmus-home__about-item">
						<h3 class="erasmus-home__about-heading"><?php echo esc_html__( 'EU funded', $td ); ?></h3>
						<p><?php echo esc_html__( 'Mobilities are funded by the European Union through the Erasmus+ programme.', $td ); ?></p>
					</li>
				</ul>
			</div>
		</section>

		<!-- 3. OPEN CALLS OVERVIEW -->
		<section id="open-calls" class="erasmus-home__calls" aria-labelledby="erasmus-calls-title">
			<div class="erasmus-home__container">
				<h2 id="erasmus-calls-title" class="erasmus-home__title">
					<?php echo esc_html__( 'Open calls', $td ); ?>
				</h2>
				<p class="erasmus-home__lead">
					<?php echo esc_html__( 'These are the latest opportunities open for application.', $td ); ?>
				</p>

				<div class="erasmus-home__calls-list" data-erasmus-calls>
					<?php
					// The calls preview is built by Team 2 as its own shortcode.
					// We only embed it here, we do not rebuild that feature.
					$calls_tag = erasmus_homepage_calls_shortcode_tag();
					if ( shortcode_exists( $calls_tag ) ) {
						echo do_shortcode( '[' . $calls_tag . ']' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- output of another shortcode.
					} elseif ( current_user_can( 'edit_pages' ) ) {
						// Visible only to editors, to help during development.
						printf(
							'<p class="erasmus-home__notice">%s</p>',
							esc_html(
								sprintf(
									/* translators: %s: shortcode name */
									__( 'The calls preview shortcode [%s] is not available yet (Team 2).', ERASMUS_HOMEPAGE_TEXTDOMAIN ),
									$calls_tag
								)
							)
						);
					}
					?>
				</div>

				<p class="erasmus-home__calls-more">
					<a class="erasmus-home__btn erasmus-home__btn--primary" href="<?php echo esc_url( $calls_url ); ?>">
						<?php echo esc_html__( 'View all open calls', $td ); ?>
					</a>
				</p>
			</div>
		</section>

		<!-- 4. HOW TO APPLY -->
		<section id="how-to-apply" class="erasmus-home__apply" aria-labelledby="erasmus-apply-title">
			<div class="erasmus-home__container">
				<h2 id="erasmus-apply-title" class="erasmus-home__title">
					<?php echo esc_html__( 'How to apply', $td ); ?>
				</h2>
				<ol class="erasmus-home__steps">
					<li class="erasmus-home__step">
						<h3 class="erasmus-home__step-title"><?php echo esc_html__( 'Choose your destination', $td ); ?></h3>
						<p><?php echo esc_html__( 'Browse the open calls and pick the city that fits your field of study.', $td ); ?></p>
					</li>
					<li class="erasmus-home__step">
						<h3 class="erasmus-home__step-title"><?php echo esc_html__( 'Read the call carefully', $td ); ?></h3>
						<p><?php echo esc_html__( 'Check eligibility, deadlines and the documents you need to submit.', $td ); ?></p>
					</li>
					<li class="erasmus-home__step">
						<h3 class="erasmus-home__step-title"><?php echo esc_html__( 'Submit your application', $td ); ?></h3>
						<p><?php echo esc_html__( 'Fill in the online application form linked in the call before the deadline.', $td ); ?></p>
					</li>
				</ol>
			</div>
		</section>

		<!-- 5. FAQ -->
		<section id="faq" class="erasmus-home__faq" aria-labelledby="erasmus-faq-title">
			<div class="erasmus-home__container">
				<h2 id="erasmus-faq-title" class="erasmus-home__title">
					<?php echo esc_html__( 'Frequently asked questions', $td ); ?>
				</h2>

				<div class="erasmus-home__faq-list" data-erasmus-faq>
					<?php
					$faqs = apply_filters(
						'erasmus_homepage_faqs',
						array(
							array(
								__( 'Who can apply?', $td ),
								__( 'Student calls are open to 4th and 5th year students. Each call lists the exact classes and fields of study that are eligible.', $td ),
							),
							array(
								__( 'How long does the internship last?', $td ),
								__( 'Student internships last about four weeks. The exact dates are written in each call.', $td ),
							),
							array(
								__( 'Is the mobility funded?', $td ),
								__( 'Yes, mobilities are funded by the European Union through Erasmus+. The call explains what the grant covers.', $td ),
							),
							array(
								__( 'Where do I find the deadline?', $td ),
								__( 'Every call has its own deadline, shown in the call itself. Read it carefully before applying.', $td ),
							),
							array(
								__( 'Can teachers and staff take part too?', $td ),
								__( 'Yes. The school also publishes teacher calls for job shadowing and training courses abroad.', $td ),
							),
							array(
								__( 'Who do I contact if I have more questions?', $td ),
								__( 'Write to the Erasmus+ contact listed at the bottom of this page.', $td ),
							),
						)
					);

					foreach ( $faqs as $faq ) :
						?>
						<details class="erasmus-home__faq-item" data-erasmus-faq-item>
							<summary class="erasmus-home__faq-question"><?php echo esc_html( $faq[0] ); ?></summary>
							<div class="erasmus-home__faq-answer">
								<p><?php echo esc_html( $faq[1] ); ?></p>
							</div>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- 6. CONTACT INFORMATION -->
		<section id="contact" class="erasmus-home__contact" aria-labelledby="erasmus-contact-title">
			<div class="erasmus-home__container">
				<h2 id="erasmus-contact-title" class="erasmus-home__title">
					<?php echo esc_html__( 'Contact us', $td ); ?>
				</h2>
				<address class="erasmus-home__contact-list">
					<p class="erasmus-home__contact-item">
						<span class="erasmus-home__contact-label"><?php echo esc_html__( 'Address', $td ); ?></span>
						<span class="erasmus-home__contact-value"><?php echo esc_html( $contact['address'] ); ?></span>
					</p>
					<p class="erasmus-home__contact-item">
						<span class="erasmus-home__contact-label"><?php echo esc_html__( 'Website', $td ); ?></span>
						<a class="erasmus-home__contact-value" href="<?php echo esc_url( $contact['website'] ); ?>" target="_blank" rel="noopener">
							<?php echo esc_html( preg_replace( '#^https?://#', '', $contact['website'] ) ); ?>
						</a>
					</p>
					<p class="erasmus-home__contact-item">
						<span class="erasmus-home__contact-label"><?php echo esc_html__( 'Erasmus+ contact', $td ); ?></span>
						<a class="erasmus-home__contact-value" href="mailto:<?php echo esc_attr( antispambot( $contact['email'] ) ); ?>">
							<?php echo esc_html( antispambot( $contact['email'] ) ); ?>
						</a>
					</p>
				</address>
			</div>
		</section>

	</div>
	<?php
	return ob_get_clean();
}