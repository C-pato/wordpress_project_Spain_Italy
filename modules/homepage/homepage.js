/**
 * Erasmus+ homepage module - Team 1, Sprint 1 - STUDENT 3 (JavaScript).
 *
 * WHAT THIS FILE DOES (3 simple interactions):
 *   1. FAQ        -> only ONE question can be open at a time.
 *   2. Scrolling  -> clicking a link like "How to apply" scrolls smoothly.
 *   3. Animation  -> each section fades in when it appears on the screen.
 *
 * HOW IT WORKS WITH THE OTHER FILES:
 *   - homepage.php (Student 1) creates the HTML and the "data-erasmus-..." hooks.
 *   - homepage.css (Student 2) styles the page and the two classes we add here.
 *   - homepage.js  (this file) only adds behaviour. It does NOT change any text.
 *
 * IMPORTANT SAFETY RULES:
 *   - The whole file is wrapped in a "private box" (see the first and last lines
 *     of code) so our variables never mix with other modules.
 *   - Everything starts only if the homepage exists on the page, so this file
 *     does nothing on other pages (Calls, Creators, ...).
 *
 * CLASSES THAT THIS FILE ADDS (Student 2: please style them in the CSS):
 *   .erasmus-home--js   added to the homepage root when animations are active.
 *                       Use it to hide sections at the start, for example:
 *                       .erasmus-home--js section { opacity: 0; transform: translateY(24px); }
 *   .is-visible         added to a section when the visitor can see it.
 *                       Example: .erasmus-home--js section.is-visible { opacity: 1; transform: none; }
 *
 * The FAQ works even without this file, because it uses <details> and <summary>.
 */

( function () {
	'use strict';

	/* ------------------------------------------------------------------
	 * SMALL HELPERS
	 * ---------------------------------------------------------------- */

	/**
	 * Does the visitor want less movement? (a setting of their computer/phone)
	 * If yes, we must not use animations.
	 *
	 * @return {boolean} true = no animations please.
	 */
	function visitorWantsLessMotion() {
		return (
			typeof window.matchMedia === 'function' &&
			window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches
		);
	}

	/* ------------------------------------------------------------------
	 * 1. FAQ: ONLY ONE QUESTION OPEN AT A TIME
	 * ---------------------------------------------------------------- */

	/**
	 * Close every FAQ question except the one we pass in.
	 *
	 * @param {NodeList} allFaqItems   All the FAQ questions.
	 * @param {Element}  itemToKeepOpen The question that must stay open.
	 */
	function closeOtherFaqItems( allFaqItems, itemToKeepOpen ) {
		allFaqItems.forEach( function ( oneItem ) {
			if ( oneItem !== itemToKeepOpen ) {
				oneItem.open = false; // "open" is the native property of <details>.
			}
		} );
	}

	/**
	 * Prepare the FAQ: when a question opens, the others close.
	 *
	 * @param {Element} homeElement The homepage root element.
	 */
	function setUpFaqAccordion( homeElement ) {
		var faqBox = homeElement.querySelector( '[data-erasmus-faq]' );
		if ( ! faqBox ) {
			return; // No FAQ on this page: nothing to do.
		}

		var allFaqItems = faqBox.querySelectorAll( '[data-erasmus-faq-item]' );

		allFaqItems.forEach( function ( oneItem ) {
			// The "toggle" event happens every time a <details> opens or closes.
			oneItem.addEventListener( 'toggle', function () {
				if ( oneItem.open ) {
					closeOtherFaqItems( allFaqItems, oneItem );
				}
			} );
		} );
	}

	/* ------------------------------------------------------------------
	 * 2. SMOOTH SCROLL FOR LINKS THAT START WITH "#"
	 * ---------------------------------------------------------------- */

	/**
	 * Scroll to a section in a nice way and move the keyboard focus there,
	 * so people who use the keyboard or a screen reader arrive in the right place.
	 *
	 * @param {Element} sectionToShow The section we want to reach.
	 */
	function scrollToSection( sectionToShow ) {
		sectionToShow.scrollIntoView( {
			behavior: visitorWantsLessMotion() ? 'auto' : 'smooth',
			block: 'start',
		} );

		// A section is not focusable by default, so we allow it only by code.
		sectionToShow.setAttribute( 'tabindex', '-1' );
		sectionToShow.focus( { preventScroll: true } );
	}

	/**
	 * Listen for clicks on internal links (for example href="#how-to-apply").
	 *
	 * @param {Element} homeElement The homepage root element.
	 */
	function setUpSmoothScroll( homeElement ) {
		homeElement.addEventListener( 'click', function ( clickEvent ) {
			// Did the visitor click on (or inside) a link that starts with "#"?
			var clickedLink = clickEvent.target.closest( 'a[href^="#"]' );
			if ( ! clickedLink ) {
				return;
			}

			var sectionId = clickedLink.getAttribute( 'href' ).slice( 1 ); // Remove the "#".
			if ( ! sectionId ) {
				return;
			}

			var sectionToShow = document.getElementById( sectionId );
			if ( ! sectionToShow ) {
				return; // The section does not exist: let the browser do its normal thing.
			}

			clickEvent.preventDefault(); // Stop the sudden jump of the browser.
			scrollToSection( sectionToShow );

			// Update the address bar (example: ...#how-to-apply) without reloading.
			if ( window.history && typeof window.history.pushState === 'function' ) {
				window.history.pushState( null, '', '#' + sectionId );
			}
		} );
	}

	/* ------------------------------------------------------------------
	 * 3. SECTIONS APPEAR WITH A FADE-IN WHEN THE VISITOR SCROLLS
	 * ---------------------------------------------------------------- */

	/**
	 * Mark a section as visible (the CSS does the real animation).
	 *
	 * @param {Element} oneSection The section to show.
	 */
	function showSection( oneSection ) {
		oneSection.classList.add( 'is-visible' );
	}

	/**
	 * Watch the sections: when one enters the screen, we show it.
	 *
	 * @param {Element} homeElement The homepage root element.
	 */
	function setUpFadeInOnScroll( homeElement ) {
		var allSections = homeElement.querySelectorAll( 'section' );

		// Old browsers or "less motion" setting: show everything at once, no animation.
		var canWatchSections = 'IntersectionObserver' in window;
		if ( ! canWatchSections || visitorWantsLessMotion() ) {
			allSections.forEach( showSection );
			return;
		}

		// This class tells the CSS: "JavaScript works, you can hide the sections at the start".
		homeElement.classList.add( 'erasmus-home--js' );

		var sectionWatcher = new IntersectionObserver(
			function ( watchedSections ) {
				watchedSections.forEach( function ( oneWatchedSection ) {
					if ( oneWatchedSection.isIntersecting ) {
						showSection( oneWatchedSection.target );
						sectionWatcher.unobserve( oneWatchedSection.target ); // Animate only once.
					}
				} );
			},
			{ threshold: 0.15 } // The section is "seen" when 15% of it is on the screen.
		);

		allSections.forEach( function ( oneSection ) {
			sectionWatcher.observe( oneSection );
		} );
	}

	/* ------------------------------------------------------------------
	 * START EVERYTHING
	 * ---------------------------------------------------------------- */

	/**
	 * Main function: find the homepage and turn on all the interactions.
	 * If the homepage is not on this page, it stops immediately.
	 */
	function startHomepage() {
		var allHomepages = document.querySelectorAll( '[data-erasmus-home]' );

		allHomepages.forEach( function ( homeElement ) {
			// Safety: never start twice on the same homepage.
			if ( homeElement.getAttribute( 'data-erasmus-started' ) ) {
				return;
			}
			homeElement.setAttribute( 'data-erasmus-started', 'yes' );

			setUpFaqAccordion( homeElement );
			setUpSmoothScroll( homeElement );
			setUpFadeInOnScroll( homeElement );
		} );
	}

	// Wait until the HTML is ready, then start.
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', startHomepage );
	} else {
		startHomepage();
	}
} )();