<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

require_login(db());

$activeNav = 'services';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Services — Reefcoating.com</title>
  <meta name="description" content="Specialist recovery and reprocessing solutions for off-specification, obsolete and surplus paint and paint-related raw materials." />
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

  <?php require __DIR__ . '/header.php'; ?>

  <main>
    <div class="container">
      <a href="index.php" class="back-link" style="margin-top:110px;">← Back to Home</a>
    </div>

    <section class="page-hero reveal">
      <span class="eyebrow">Our Services</span>
      <h1>Turning non-standard inventory into <span class="gradient-text">commercial value.</span></h1>
      <p class="lead">Paint and raw-material manufacturers regularly face off-specification batches, obsolete products, discontinued grades, customer returns, excess inventory and slow-moving stock. These materials may no longer fit your normal sales channel — but they can still have significant technical and commercial value. We provide a specialist recovery and reprocessing solution for exactly that.</p>
    </section>

    <section class="page-section">
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">The Problem, Solved</span>
          <h2>Five common problems. Five practical solutions.</h2>
        </div>
        <div class="ps-grid reveal">
          <div class="ps-row">
            <div class="ps-problem">Off-spec material</div>
            <div class="ps-arrow">→</div>
            <div class="ps-solution">Technical evaluation &amp; reprocessing</div>
          </div>
          <div class="ps-row">
            <div class="ps-problem">Obsolete products</div>
            <div class="ps-arrow">→</div>
            <div class="ps-solution">Alternative applications / markets</div>
          </div>
          <div class="ps-row">
            <div class="ps-problem">Excess inventory</div>
            <div class="ps-arrow">→</div>
            <div class="ps-solution">Bulk purchase</div>
          </div>
          <div class="ps-row">
            <div class="ps-problem">High disposal cost</div>
            <div class="ps-arrow">→</div>
            <div class="ps-solution">Recovery before disposal</div>
          </div>
          <div class="ps-row">
            <div class="ps-problem">Warehouse congestion</div>
            <div class="ps-arrow">→</div>
            <div class="ps-solution">Fast collection &amp; clearance</div>
          </div>
        </div>
      </div>
    </section>

    <section class="page-section alt">
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">What We Offer</span>
          <h2>Seven ways we help manufacturers recover value.</h2>
        </div>
        <div class="offer-grid">
          <div class="offer-card reveal accent-1">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 12a8 8 0 0 1 13-6.2M20 12a8 8 0 0 1-13 6.2"/><path d="M16 2l1 4-4 1M8 22l-1-4 4-1"/></svg></div>
            <div>
              <h3>Recover Value from Off-Spec Material</h3>
              <p>We evaluate suitable off-specification products and raw materials for reprocessing, blending, repacking or alternative applications.</p>
            </div>
          </div>
          <div class="offer-card reveal accent-3">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M9.5 9.5c0-1.4 1.1-2 2.5-2s2.5.7 2.5 2-1 1.6-2.5 2-2.5.7-2.5 2 1.1 2 2.5 2 2.5-.6 2.5-2"/></svg></div>
            <div>
              <h3>Reduce Disposal Costs</h3>
              <p>Where technically and commercially viable, we provide an alternative to costly destruction and disposal.</p>
            </div>
          </div>
          <div class="offer-card reveal accent-2">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 9l1-5h14l1 5"/><path d="M4 9v11h16V9"/><path d="M9 20v-6h6v6"/></svg></div>
            <div>
              <h3>Clear Obsolete &amp; Slow-Moving Inventory</h3>
              <p>We can purchase complete lots, helping manufacturers recover cash and release valuable warehouse space.</p>
            </div>
          </div>
          <div class="offer-card reveal accent-7">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="11" width="16" height="10" rx="2"></rect><path d="M8 11V7a4 4 0 0 1 8 0v4"></path></svg></div>
            <div>
              <h3>Protect Your Brand &amp; Distribution Network</h3>
              <p>Materials are handled through controlled reprocessing and secondary-market channels without disrupting your normal distribution network.</p>
            </div>
          </div>
          <div class="offer-card reveal accent-4">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M4.2 7l2.6 1.5M17.2 15.5l2.6 1.5M4.2 17l2.6-1.5M17.2 8.5l2.6-1.5"/></svg></div>
            <div>
              <h3>Specialist Paint &amp; Coatings Knowledge</h3>
              <p>Our experience covers industrial coatings, decorative paints, pigments, binders, additives, fillers and other paint raw materials — allowing us to identify recovery opportunities others overlook.</p>
            </div>
          </div>
          <div class="offer-card reveal accent-6">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.4 2.6 3.7 5.8 3.7 9s-1.3 6.4-3.7 9c-2.4-2.6-3.7-5.8-3.7-9s1.3-6.4 3.7-9z"/></svg></div>
            <div>
              <h3>International Reprocessing Network</h3>
              <p>Suitable materials can be directed to our reprocessing operations and partner facilities in selected international markets, subject to technical, regulatory and commercial requirements.</p>
            </div>
          </div>
          <div class="offer-card reveal accent-5" style="grid-column: 1 / -1;">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg></div>
            <div>
              <h3>Responsible &amp; Traceable Handling</h3>
              <p>We aim to maximise recovery and reuse before considering disposal. Material movements, quantities and destinations can be documented to provide a controlled and transparent process.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="page-section">
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">Materials We Consider</span>
          <h2>If it's paint, or made for paint, we want to hear about it.</h2>
        </div>
        <div class="reveal" style="max-width:720px;margin:0 auto;">
          <div class="chip-group">
            <h4>Finished Products</h4>
            <div class="chip-list">
              <span class="chip">Off-Specification Paint &amp; Coatings</span>
              <span class="chip">Obsolete &amp; Discontinued Products</span>
              <span class="chip">Customer Returns</span>
              <span class="chip">Slow-Moving / Excess Inventory</span>
              <span class="chip">Expired or Near-Expiry Products</span>
            </div>
          </div>
          <div class="chip-group">
            <h4>Raw Materials</h4>
            <div class="chip-list">
              <span class="chip">Pigments &amp; Fillers</span>
              <span class="chip">Binders &amp; Resins</span>
              <span class="chip">Additives &amp; Rheology Modifiers</span>
              <span class="chip">Mill Bases &amp; Semi-Processed Products</span>
              <span class="chip">Incorrectly Formulated / Wrong-Recipe Batches</span>
              <span class="chip">Other Materials with Potential for Recovery</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="ticker" aria-hidden="true">
      <div class="ticker-track">
        <span>Value Recovery</span><span class="dot">•</span><span>Warehouse Clearance</span><span class="dot">•</span><span>Lower Disposal Cost</span><span class="dot">•</span><span>Reprocessing</span><span class="dot">•</span><span>Circular Economy</span><span class="dot">•</span>
        <span>Value Recovery</span><span class="dot">•</span><span>Warehouse Clearance</span><span class="dot">•</span><span>Lower Disposal Cost</span><span class="dot">•</span><span>Reprocessing</span><span class="dot">•</span><span>Circular Economy</span><span class="dot">•</span>
      </div>
    </div>

    <section class="page-section alt">
      <div class="container">
        <div class="pull-quote reveal">
          <span class="quote-mark">"</span>
          <p>Before a product becomes waste, we look for a way to give it a second commercial life.</p>
        </div>
      </div>
    </section>

    <section class="final-cta">
      <div class="container reveal">
        <h2>Let us evaluate your stock.</h2>
        <p>Send us the product details and our technical and commercial team will assess the opportunity and provide a practical solution.</p>
        <span class="magnetic"><a class="btn btn-ghost" href="mailto:b.sankar.uk@gmail.com">Email b.sankar.uk@gmail.com</a></span>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
