<?php
session_start();
$activeNav = 'home';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Reefcoating.com — The Closed-Loop Paint Economy</title>
  <meta name="description" content="Reefcoating.com turns surplus, off-specification and overstock paint into quality reprocessed products through a controlled, closed-loop recovery pathway." />
  <meta name="theme-color" content="#0a0a0f" />
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%2329e0c6' d='M12 2C8 8 4 11.5 4 15a8 8 0 0 0 16 0c0-3.5-4-7-8-13z'/%3E%3C/svg%3E" />
  <link rel="stylesheet" href="css/style.css?v=<?php echo @filemtime(__DIR__ . '/css/style.css'); ?>" />
</head>
<body>

  <div id="preloader"><div class="preloader-mark"></div></div>
  <div id="ambient-bg" aria-hidden="true"></div>
  <div id="ambient-fade" aria-hidden="true"></div>
  <div id="grain"></div>
  <div id="scroll-progress"></div>

  <nav class="dot-nav" id="dot-nav" aria-label="Section navigation">
    <button data-target="home" class="active" aria-label="Home"></button>
    <button data-target="values" aria-label="Values"></button>
    <button data-target="mixer" aria-label="Colour mixer"></button>
    <button data-target="process" aria-label="Process"></button>
    <button data-target="narrative" aria-label="Why it works"></button>
    <button data-target="portal" aria-label="Manufacturer portal"></button>
  </nav>

  <?php require __DIR__ . '/header.php'; ?>

  <main>
    <section class="hero" id="home" data-dot-section>
      <canvas id="paint-trail" aria-hidden="true"></canvas>
      <div class="container hero-inner">
        <span class="eyebrow">Circular Economy · Industrial Paint</span>
        <h1 class="word-reveal">
          <span class="word" style="--i:0"><span>From</span></span> <span class="word" style="--i:1"><span>unwanted</span></span> <span class="word" style="--i:2"><span class="gradient-text">stock</span></span><br />
          <span class="word" style="--i:3"><span>to</span></span> <span class="word" style="--i:4"><span>a</span></span> <span class="word" style="--i:5"><span>closed-loop</span></span> <span class="word" style="--i:6"><span>outcome.</span></span>
        </h1>
        <p class="lead">A controlled recovery pathway turns surplus and off-specification paint into products with renewed purpose. Move your cursor through the canvas above — that's the paint.</p>
        <div class="hero-actions">
          <span class="magnetic"><a class="btn btn-primary" href="#process">See how it works</a></span>
          <span class="magnetic"><a class="btn btn-ghost" href="contact.php">Request Manufacturer Access</a></span>
        </div>
      </div>
      <div class="scroll-cue"><span class="line"></span>Scroll</div>
    </section>

    <div class="ticker" aria-hidden="true">
      <div class="ticker-track">
        <span>We Buy</span><span class="dot">•</span><span>We Rework</span><span class="dot">•</span><span>We Add Value</span><span class="dot">•</span><span>We Deliver</span><span class="dot">•</span>
        <span>We Buy</span><span class="dot">•</span><span>We Rework</span><span class="dot">•</span><span>We Add Value</span><span class="dot">•</span><span>We Deliver</span><span class="dot">•</span>
      </div>
    </div>

    <section class="values" id="values" data-dot-section>
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">Why Reefcoating</span>
          <h2>Circularity, built into every batch.</h2>
        </div>
        <div class="value-grid tilt-wrap">
          <div class="value-card tilt reveal accent-4">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21c-4-1-7-4.5-7-9 0-5 4-8 7-9 3 1 7 4 7 9 0 4.5-3 8-7 9z"/><path d="M12 21V9"/></svg></div>
            <h3>Sustainable</h3>
            <p>Minimizing waste and promoting resource circularity.</p>
          </div>
          <div class="value-card tilt reveal accent-3">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M9.5 9.5c0-1.4 1.1-2 2.5-2s2.5.7 2.5 2-1 1.6-2.5 2-2.5.7-2.5 2 1.1 2 2.5 2 2.5-.6 2.5-2"/></svg></div>
            <h3>Cost-Effective</h3>
            <p>Delivering quality paint solutions at affordable prices.</p>
          </div>
          <div class="value-card tilt reveal accent-7">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="8" cy="9" r="3"/><circle cx="17" cy="10" r="2.4"/><path d="M2.5 20c0-3 2.5-5.2 5.5-5.2s5.5 2.2 5.5 5.2M14.5 20c0-2.2 1.7-4 4-4s4 1.8 4 4"/></svg></div>
            <h3>Social Impact</h3>
            <p>Supporting communities by making paint accessible to all.</p>
          </div>
          <div class="value-card tilt reveal accent-6">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.4 2.6 3.7 5.8 3.7 9s-1.3 6.4-3.7 9c-2.4-2.6-3.7-5.8-3.7-9s1.3-6.4 3.7-9z"/></svg></div>
            <h3>Global Reach</h3>
            <p>Connecting value across borders for a better tomorrow.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="mixer" id="mixer" data-dot-section>
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">Try It Yourself</span>
          <h2>This is what rework looks like.</h2>
          <p>Drag the two blobs together — watch surplus stock and additive become a new, usable shade in real time.</p>
        </div>
        <div class="mixer-panel reveal">
          <div class="mixer-head">
            <h3>Colour Rework Lab</h3>
            <div class="mixer-readout">
              <div class="mixer-swatch" id="mixer-swatch"></div>
              <span id="mixer-readout">Drag the two colours together</span>
            </div>
          </div>
          <canvas id="mixer-canvas"></canvas>
          <p class="mixer-hint">Pointer &amp; touch supported — no plugins, pure canvas.</p>
        </div>
      </div>
    </section>

    <section class="process-carousel" id="process" data-dot-section>
      <div class="container">
        <div class="process-head section-head reveal">
          <span class="eyebrow">Our Process Map</span>
          <h2>We buy. We rework. We add value. We deliver.</h2>
        </div>
      </div>

      <div class="carousel-viewport reveal">
        <button class="carousel-arrow prev" id="carousel-prev" aria-label="Previous step">‹</button>

        <div class="carousel-track" id="carousel-track">
          <div class="carousel-slide accent-1 has-photo slide-1">
            <div class="slide-scene" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V11l5 3v-3l5 3v-3l5 3v7H3z"/><path d="M3 21h18"/></svg></div>
            <div class="panel-card">
              <div class="panel-num">01</div>
              <div class="panel-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V11l5 3v-3l5 3v-3l5 3v7H3z"/><path d="M3 21h18"/></svg></div>
              <h3>Paint Production at Factory</h3>
              <p>Unwanted stock including off-spec, surplus and overstock paint is generated.</p>
            </div>
          </div>
          <div class="carousel-slide accent-2 has-photo slide-2">
            <div class="slide-scene" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="9" width="6" height="10" rx="1"/><rect x="14" y="6" width="6" height="13" rx="1"/><path d="M4 9c0-1 1-2 3-2s3 1 3 2M14 6c0-1 1-2 3-2s3 1 3 2"/></svg></div>
            <div class="panel-card">
              <div class="panel-num">02</div>
              <div class="panel-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="9" width="6" height="10" rx="1"/><rect x="14" y="6" width="6" height="13" rx="1"/><path d="M4 9c0-1 1-2 3-2s3 1 3 2M14 6c0-1 1-2 3-2s3 1 3 2"/></svg></div>
              <h3>Surplus &amp; Overstock Paint</h3>
              <p>We purchase unwanted stock for responsible recovery.</p>
            </div>
          </div>
          <div class="carousel-slide accent-3 has-photo slide-3">
            <div class="slide-scene" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 15l2 5h14l2-5"/><path d="M5 15l1-7h12l1 7"/><path d="M12 8V3M9 5h6"/></svg></div>
            <div class="panel-card">
              <div class="panel-num">03</div>
              <div class="panel-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 15l2 5h14l2-5"/><path d="M5 15l1-7h12l1 7"/><path d="M12 8V3M9 5h6"/></svg></div>
              <h3>Shipped to Reprocess Centre</h3>
              <p>Collected paint is shipped to reprocess centres across key locations.</p>
            </div>
          </div>
          <div class="carousel-slide accent-4 has-photo slide-4">
            <div class="slide-scene" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M4.2 7l2.6 1.5M17.2 15.5l2.6 1.5M4.2 17l2.6-1.5M17.2 8.5l2.6-1.5"/></svg></div>
            <div class="panel-card">
              <div class="panel-num">04</div>
              <div class="panel-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M4.2 7l2.6 1.5M17.2 15.5l2.6 1.5M4.2 17l2.6-1.5M17.2 8.5l2.6-1.5"/></svg></div>
              <h3>Additive Added &amp; Reworked</h3>
              <p>Additives are added and paint is reworked to meet quality standards.</p>
            </div>
          </div>
          <div class="carousel-slide accent-5 has-photo slide-5">
            <div class="slide-scene" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 8h14l-1.5 12h-11z"/><path d="M8 8V6a4 4 0 0 1 8 0v2"/><rect x="9" y="11" width="6" height="4" rx="0.5"/></svg></div>
            <div class="panel-card">
              <div class="panel-num">05</div>
              <div class="panel-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 8h14l-1.5 12h-11z"/><path d="M8 8V6a4 4 0 0 1 8 0v2"/><rect x="9" y="11" width="6" height="4" rx="0.5"/></svg></div>
              <h3>Refilled with Private Labels</h3>
              <p>Reprocessed paint is refilled in private labels for partners and customers.</p>
            </div>
          </div>
          <div class="carousel-slide accent-6 has-photo slide-6">
            <div class="slide-scene" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.4 2.6 3.7 5.8 3.7 9s-1.3 6.4-3.7 9c-2.4-2.6-3.7-5.8-3.7-9s1.3-6.4 3.7-9z"/></svg></div>
            <div class="panel-card">
              <div class="panel-num">06</div>
              <div class="panel-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.4 2.6 3.7 5.8 3.7 9s-1.3 6.4-3.7 9c-2.4-2.6-3.7-5.8-3.7-9s1.3-6.4 3.7-9z"/></svg></div>
              <h3>Shipped to LEDC</h3>
              <p>Refilled products are shipped overseas to Less Economically Developed Countries.</p>
            </div>
          </div>
          <div class="carousel-slide accent-7 has-photo slide-7">
            <div class="slide-scene" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9l1-5h14l1 5"/><path d="M4 9v11h16V9"/><path d="M9 20v-6h6v6"/></svg></div>
            <div class="panel-card">
              <div class="panel-num">07</div>
              <div class="panel-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9l1-5h14l1 5"/><path d="M4 9v11h16V9"/><path d="M9 20v-6h6v6"/></svg></div>
              <h3>Sold in Retail Paint Shops</h3>
              <p>Sold locally at affordable prices, closing the loop for a sustainable future.</p>
            </div>
          </div>
        </div>

        <button class="carousel-arrow next" id="carousel-next" aria-label="Next step">›</button>
      </div>

      <div class="carousel-dots" id="carousel-dots">
        <button class="active" data-index="0" aria-label="Go to step 1"></button>
        <button data-index="1" aria-label="Go to step 2"></button>
        <button data-index="2" aria-label="Go to step 3"></button>
        <button data-index="3" aria-label="Go to step 4"></button>
        <button data-index="4" aria-label="Go to step 5"></button>
        <button data-index="5" aria-label="Go to step 6"></button>
        <button data-index="6" aria-label="Go to step 7"></button>
      </div>
    </section>

    <section class="narrative" id="narrative" data-dot-section>
      <div class="container narrative-inner">
        <div class="reveal">
          <span class="eyebrow">Why It Works</span>
          <h2>A more sustainable, cost-effective and globally connected paint economy.</h2>
          <p>Collection, reprocessing, private-label refilling and distribution are coordinated to reduce waste and preserve material value.</p>
          <p class="tag-line">We create value from unwanted paint. We reduce waste. We support communities.</p>
        </div>
        <div class="reveal">
          <div class="compare" id="compare">
            <div class="compare-after"><span class="compare-tag">Reworked &amp; Ready</span></div>
            <div class="compare-before" id="compare-before"><span class="compare-tag">Off-Spec Surplus</span></div>
            <div class="compare-handle" id="compare-handle"></div>
          </div>
          <p class="compare-caption">Drag the divider — that's the whole business model in one motion.</p>
        </div>
      </div>
    </section>

    <section class="teasers" id="portal" data-dot-section>
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">Manufacturer Portal</span>
          <h2>About, Services &amp; Contact</h2>
          <p>These sections are being onboarded for verified manufacturing partners only.</p>
        </div>
        <div class="teaser-grid tilt-wrap">
          <?php if ($loggedIn): ?>
            <a href="about.php" class="teaser-card tilt reveal unlocked">
              <span class="lock-chip unlocked"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span>
              <h3>About Us</h3>
              <p>Our story, facilities and quality standards.</p>
              <span class="status-tag unlocked"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg> Access granted</span>
            </a>
            <a href="services.php" class="teaser-card tilt reveal unlocked">
              <span class="lock-chip unlocked"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg></span>
              <h3>Our Services</h3>
              <p>Collection, reprocessing and private-label programs.</p>
              <span class="status-tag unlocked"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg> Access granted</span>
            </a>
          <?php else: ?>
            <a href="#" class="teaser-card tilt reveal" data-locked="true">
              <span class="lock-chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"></rect><path d="M8 11V7a4 4 0 0 1 8 0v4"></path></svg></span>
              <h3>About Us</h3>
              <p>Our story, facilities and quality standards.</p>
              <span class="status-tag"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"></rect><path d="M8 11V7a4 4 0 0 1 8 0v4"></path></svg> Registered manufacturers only</span>
            </a>
            <a href="#" class="teaser-card tilt reveal" data-locked="true">
              <span class="lock-chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"></rect><path d="M8 11V7a4 4 0 0 1 8 0v4"></path></svg></span>
              <h3>Our Services</h3>
              <p>Collection, reprocessing and private-label programs.</p>
              <span class="status-tag"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="11" width="16" height="10" rx="2"></rect><path d="M8 11V7a4 4 0 0 1 8 0v4"></path></svg> Registered manufacturers only</span>
            </a>
          <?php endif; ?>
          <a href="contact.php" class="teaser-card tilt reveal">
            <span class="lock-chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z" opacity="0"></path><path d="M22 6l-10 7L2 6"></path><rect x="2" y="4" width="20" height="16" rx="2"></rect></svg></span>
            <h3>Contact</h3>
            <p>Get in touch with our partnerships team.</p>
            <span class="status-tag">Open — request access</span>
          </a>
        </div>
      </div>
    </section>

    <section class="final-cta">
      <div class="container reveal">
        <h2>Are you a registered paint manufacturer?</h2>
        <p>Access to About and Services is limited to eligible manufacturers and authorized users. Request access below and we'll get you set up.</p>
        <span class="magnetic"><a class="btn btn-ghost" href="contact.php">Request Access</a></span>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
