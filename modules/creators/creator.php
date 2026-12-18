
<?php
// Prevent direct access to this file
if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. Load CSS and JS
 */
function erasmus_creators_enqueue_assets() {

    // Get the URL of the current folder
    $module_url = plugin_dir_url(__FILE__);

    // Load CSS file
    wp_enqueue_style(
        'erasmus-creator-css',
        $module_url . 'creator.css',
        array(),
        '1.0.0'
    );

    // Load JavaScript file
    wp_enqueue_script(
        'erasmus-creator-js',
        $module_url . 'creator.js',
        array(),
        '1.0.0',
        true
    );
}

// Connect the function to WordPress
add_action('wp_enqueue_scripts', 'erasmus_creators_enqueue_assets');


/**
 * 2. Main function that displays the page
 */
function erasmus_creators_render_page() {

    // Team members information
    $team_members = [
        [
            'initials' => 'SB',
            'name'     => "Samuil Bryzhko",
            'role'     => 'Leader',
            'group'    => 'Team C',
            'desc'     => 'Team leader responsible for coordinating team members, overseeing project progress, organising information and reviewing the Erasmus+ Creators page.',
            'image'    => ''
        ]
    ];

    // Start output buffering
    ob_start();
    ?>

    <div id="erasmus-creators-wrapper" class="creators-container">

        <!-- SECTION 1: Project Introduction -->
        <section class="creators-hero">

            <span class="creators-badge">
                Erasmus+ International Collaboration
            </span>

            <h1 class="creators-title">
                Made by people who love Europe.
            </h1>

            <p class="creators-intro">
                The original Erasmus+ platform was built by an international team: students and staff from
                <strong>IIS Belluzzi-Fioravanti</strong> (Bologna, Italy) in collaboration with
                <strong>CIFP Camino de la Miranda</strong> (Palencia, Spain).
            </p>

        </section>


        <!-- SECTION 2: Team Filters -->
        <section class="creators-groups-nav">

            <button type="button" class="group-filter-btn active" data-filter="all">
                All Team
            </button>

            <button type="button" class="group-filter-btn" data-filter="teachers">
                Teachers & Coordinators
            </button>

            <button type="button" class="group-filter-btn" data-filter="students">
                Students & Interns
            </button>

        </section>


        <!-- SECTION 3: Team Member Cards -->
        <section class="creators-grid">

            <?php foreach ($team_members as $member) : ?>

                <article
                    class="creator-card card-<?php echo esc_attr($member['group']); ?>"
                    data-category="<?php echo esc_attr($member['group']); ?>"
                >

                    <!-- Profile Image or Initials -->
                    <div class="creator-avatar">

                        <?php if (!empty($member['image'])) : ?>

                            <img
                                src="<?php echo esc_url($member['image']); ?>"
                                alt="<?php echo esc_attr($member['name']); ?>"
                            >

                        <?php else : ?>

                            <span class="creator-initials">
                                <?php echo esc_html($member['initials']); ?>
                            </span>

                        <?php endif; ?>

                    </div>

                    <!-- Member Name -->
                    <h3 class="creator-name">
                        <?php echo esc_html($member['name']); ?>
                    </h3>

                    <!-- Member Role -->
                    <p class="creator-role">
                        <?php echo esc_html($member['role']); ?>
                    </p>

                    <!-- Member Description -->
                    <p class="creator-desc">
                        <?php echo esc_html($member['desc']); ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </section>


        <!-- SECTION 4: Project Timeline -->
        <section class="creators-timeline">

            <h2 class="section-heading">
                Our Project Story
            </h2>

            <div class="timeline-items">

                <!-- Phase 1 -->
                <div class="timeline-step">

                    <span class="timeline-date">
                        Phase 1 · Concept
                    </span>

                    <h4>International Partnership</h4>

                    <p>
                        IIS Belluzzi-Fioravanti and CIFP Camino de la Miranda join forces to digitalize Erasmus+ calls and applications.
                    </p>

                </div>


                <!-- Phase 2 -->
                <div class="timeline-step">

                    <span class="timeline-date">
                        Phase 2 · Internship in Bologna
                    </span>

                    <h4>Cross-Border Development</h4>

                    <p>
                        Spanish and Italian IT students work side-by-side with computer science and English teachers to build the platform.
                    </p>

                </div>


                <!-- Phase 3 -->
                <div class="timeline-step">

                    <span class="timeline-date">
                        Phase 3 · WordPress Integration
                    </span>

                    <h4>Modular Architecture</h4>

                    <p>
                        Migration into a scalable, responsive WordPress module accessible on mobile and desktop devices.
                    </p>

                </div>

            </div>

        </section>

    </div>

    <?php

    // Return the generated HTML
    return ob_get_clean();
}


// 3. Register the shortcode
add_shortcode('erasmus_creators', 'erasmus_creators_render_page');

// Use [erasmus_creators] in a WordPress page to display the module
