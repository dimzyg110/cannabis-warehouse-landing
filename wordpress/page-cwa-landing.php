<?php
/**
 * Template Name: CWA Landing (Recovery)
 *
 * How to use:
 * 1) Copy the whole `/cwa-landing` folder into your (child) theme directory, e.g.
 *    /wp-content/themes/your-child-theme/cwa-landing/
 * 2) Copy this file into the theme root, e.g.
 *    /wp-content/themes/your-child-theme/page-cwa-landing.php
 * 3) In WP Admin, create a new Page and choose template: "CWA Landing (Recovery)"
 *
 * Notes:
 * - We intentionally output a standalone layout (no theme header/footer) for styling parity.
 * - We still call wp_head/wp_footer to keep plugin compatibility.
 */

// Ensure WordPress context.
if (!defined('ABSPATH')) {
  exit;
}

$asset_base = get_stylesheet_directory_uri() . '/cwa-landing';

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo esc_html(get_bloginfo('name')); ?> | Supply & Dispense Medicinal Cannabis with Ease</title>
  <meta name="description" content="Tools to help pharmacies supply, order and dispense medicinal cannabis, streamline reporting, and reduce operational costs." />

  <link rel="icon" href="<?php echo esc_url($asset_base . '/assets/logo.svg'); ?>" type="image/svg+xml" />
  <link rel="stylesheet" href="<?php echo esc_url($asset_base . '/css/styles.css'); ?>" />

  <?php wp_head(); ?>
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <div class="topbar">
    <div class="container topbar__inner">
      <div>
        <a href="mailto:hello@cannabiswarehouse.com.au">hello@cannabiswarehouse.com.au</a>
        <span aria-hidden="true"> · </span>
        <a href="tel:+61390692077">+61 3 9069 2077</a>
      </div>
      <div>
        <a href="#contact">Book a call</a>
      </div>
    </div>
  </div>

  <header class="header">
    <div class="container header__inner">
      <a class="brand" href="#top">
        <img src="<?php echo esc_url($asset_base . '/assets/logo.svg'); ?>" alt="Cannabis Warehouse" />
      </a>

      <nav class="nav" aria-label="Primary">
        <a href="#partners">Partners</a>
        <a href="#features">Operations</a>
        <a href="#benefits">Benefits</a>
        <a href="#industry">Industry</a>
        <a href="#contact">Contact</a>
      </nav>

      <a class="btn btn--primary" href="#contact">Talk to us</a>
      <button class="btn nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="mobile-nav">
        Menu
      </button>
    </div>

    <div id="mobile-nav" class="container mobile-nav" data-mobile-nav data-open="false">
      <a href="#partners">Partners</a>
      <a href="#features">Operations</a>
      <a href="#benefits">Benefits</a>
      <a href="#industry">Industry</a>
      <a href="#contact">Contact</a>
    </div>
  </header>

  <main id="main">
    <section class="hero" id="top">
      <div class="container hero__wrap">
        <div>
          <div class="badge" aria-label="Your trusted source">
            <span aria-hidden="true">●</span> Your trusted source for everything cannabis
          </div>
          <h1 class="h1">Supply &amp; Dispense Medicinal Cannabis with Ease</h1>
          <p class="lede">
            We give our customers the tools they need to supply, order and dispense medicinal cannabis,
            reduce operational costs, streamline automated reporting and scale their businesses.
          </p>
          <div class="hero__cta">
            <a class="btn btn--primary" href="https://orders.cannabiswarehouse.com.au/pharmacy-registration" rel="noopener" target="_blank">Pharmacy Sign Up</a>
            <a class="btn btn--ghost" href="#contact">Book a discovery call</a>
          </div>
          <p class="helper" style="margin-top: 0.9rem;">
            Note: the ordering portal is a separate app. This page helps customers understand the offering and contact you.
          </p>
        </div>

        <div class="hero__media" aria-hidden="true">
          <img src="<?php echo esc_url($asset_base . '/assets/hero-illustration.svg'); ?>" alt="" width="800" height="600" loading="eager" />
        </div>
      </div>
    </section>

    <section class="section section--tight" id="partners">
      <div class="container">
        <div class="section__header">
          <div class="kicker">Collaboration</div>
          <h2 class="h2">Patient-centric community built on collaboration, values &amp; ethics</h2>
          <p class="lede">Our trusted partners are global leaders and innovators in the cannabis industry.</p>
        </div>

        <div class="logo-grid" aria-label="Partner logos">
          <div class="logo"><span>Humacology</span></div>
          <div class="logo"><span>ANTG</span></div>
          <div class="logo"><span>Motherplant</span></div>
          <div class="logo"><span>Alma</span></div>
          <div class="logo"><span>Chemovar</span></div>
          <div class="logo"><span>Tasmanian Botanics</span></div>
        </div>

        <p class="helper" style="margin-top: 1rem;">Replace placeholders with recovered logo images once available.</p>
      </div>
    </section>

    <section class="section" id="features">
      <div class="container">
        <div class="section__header">
          <div class="kicker">Operations</div>
          <h2 class="h2">Streamlined and efficient operations for simplicity &amp; access</h2>
        </div>

        <div class="feature-grid">
          <article class="card feature"><div class="card__body">
            <div class="feature__icon" aria-hidden="true">🏥</div>
            <h3>Pharmacy Order</h3>
            <p>Order, track, and report more effectively and efficiently when dispensing medicinal cannabis.</p>
          </div></article>
          <article class="card feature"><div class="card__body">
            <div class="feature__icon" aria-hidden="true">🎓</div>
            <h3>Education &amp; Support</h3>
            <p>Education, product information, end-to-end logistics, and support for medical professionals.</p>
          </div></article>
          <article class="card feature"><div class="card__body">
            <div class="feature__icon" aria-hidden="true">📈</div>
            <h3>Industry Growth</h3>
            <p>Committed to adherence of evolving regulations and compliance in the medicinal cannabis industry.</p>
          </div></article>
        </div>
      </div>
    </section>

    <section class="section section--tight" id="benefits">
      <div class="container">
        <div class="grid two-col">
          <div>
            <h2 class="h2">When pharmacies succeed, communities improve.</h2>
            <ul class="checklist">
              <li>Reduced operational costs</li>
              <li>Better dispensing margins</li>
              <li>Easy ordering &amp; fulfilment</li>
              <li>Free overnight EXPRESS delivery</li>
              <li>Simplified compliance &amp; reporting</li>
            </ul>
          </div>
          <div class="card"><div class="card__body">
            <h3 style="margin-top:0;">Ready to get access?</h3>
            <p class="lede" style="margin:0.5rem 0 1rem;">Create an account to start ordering and managing dispensing workflows.</p>
            <a class="btn btn--primary" href="https://orders.cannabiswarehouse.com.au/pharmacy-registration" rel="noopener" target="_blank">Sign up here</a>
            <a class="btn" href="https://orders.cannabiswarehouse.com.au/login" rel="noopener" target="_blank" style="margin-left:0.6rem;">Sign in</a>
          </div></div>
        </div>
      </div>
    </section>

    <section class="section" id="contact">
      <div class="container">
        <div class="grid two-col">
          <div>
            <div class="kicker">Contact</div>
            <h2 class="h2">Let’s talk</h2>
            <p class="lede">Send an enquiry and we’ll get back to you promptly.</p>
            <p class="helper">Email: hello@cannabiswarehouse.com.au · Phone: +61 3 9069 2077</p>
          </div>

          <div class="card"><div class="card__body">
            <strong>Contact form</strong>
            <p class="helper" style="margin-top:0.5rem;">
              No code needed: paste your WPForms shortcode into the WordPress page content (WP Admin → Pages → edit this page).
            </p>
            <div style="margin-top:1rem;">
              <?php
                // Render the page content here so you can paste a shortcode like: [wpforms id="123"]
                // This avoids editing PHP every time you update the form.
                while (have_posts()) : the_post();
                  $content = trim(get_the_content(''));
                  if ($content) {
                    echo apply_filters('the_content', $content);
                  } else {
                    echo '<div class="helper">Add a WPForms shortcode to this page (example: <code>[wpforms id="123"]</code>).</div>';
                  }
                endwhile;
              ?>
            </div>
          </div></div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container">
      <div style="display:flex; justify-content:space-between; gap:1.25rem; flex-wrap:wrap;">
        <div>
          <strong style="color:var(--text);">Cannabis Warehouse Australia</strong>
          <div>Supply &amp; Dispense Medicinal Cannabis with Ease</div>
        </div>
        <div>
          <div><a href="mailto:hello@cannabiswarehouse.com.au">hello@cannabiswarehouse.com.au</a></div>
          <div><a href="tel:+61390692077">+61 3 9069 2077</a></div>
        </div>
      </div>
      <div class="helper" style="margin-top:1rem;">© <?php echo esc_html(date('Y')); ?> Cannabis Warehouse Australia. All rights reserved.</div>
    </div>
  </footer>

  <script src="<?php echo esc_url($asset_base . '/js/main.js'); ?>" defer></script>
  <?php wp_footer(); ?>
</body>
</html>
