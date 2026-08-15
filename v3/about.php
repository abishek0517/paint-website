<?php
session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

require_login(db());

$activeNav = 'about';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>About Us — Reefcoating.com</title>
  <meta name="description" content="Lakshmi Impex Limited, trading as Reef Coatings — a UK-established recycling and management company specialising in the recovery and reprocessing of paint and paint-related raw materials." />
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
      <span class="eyebrow">About Reef Coatings</span>
      <h1>Recover. <span class="gradient-text">Reprocess.</span> Reuse.</h1>
      <p class="lead">Lakshmi Impex Limited (LIL), trading as Reef Coatings, is a UK-established, family-owned recycling and management company specialising in sustainable solutions for the paint and coatings industry.</p>
    </section>

    <section class="page-section">
      <div class="container">
        <div class="philosophy reveal">
          <h2>Established in the UK in 2008</h2>
          <p>We have developed extensive experience in the recovery, reprocessing and responsible management of obsolete paint stocks and paint-related raw materials.</p>
          <p>We work with manufacturers and suppliers to recover value from surplus, obsolete, off-specification and returned products, providing practical alternatives to conventional disposal. Our capabilities cover decorative paints, industrial coatings and a wide range of paint-related raw materials, including mill bases and semi-processed products.</p>
          <p>Our approach is based on the principles of the circular economy — recovering suitable materials, reprocessing them and giving them a new life wherever technically, commercially and responsibly possible. Our mission is to help the coatings industry transition towards a more circular model by repurposing raw materials and reprocessing waste paints.</p>
        </div>
      </div>
    </section>

    <section class="page-section alt">
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">Track Record</span>
          <h2>Recovery at scale, over the years.</h2>
        </div>
        <div class="stats-grid tilt-wrap">
          <div class="stat-card tilt reveal accent-4">
            <div class="stat-number" data-count-to="7" data-count-suffix="M+ L">0</div>
            <div class="stat-label">Decorative paint reprocessed</div>
          </div>
          <div class="stat-card tilt reveal accent-2">
            <div class="stat-number" data-count-to="500000" data-count-suffix=" kg">0</div>
            <div class="stat-label">Paint-related raw materials reworked</div>
          </div>
          <div class="stat-card tilt reveal accent-6">
            <div class="stat-number" data-count-to="1" data-count-suffix="M+ L">0</div>
            <div class="stat-label">Industrial coatings remanufactured</div>
          </div>
          <div class="stat-card tilt reveal accent-7">
            <div class="stat-number" data-count-to="500" data-count-suffix=" t">0</div>
            <div class="stat-label">Packaging materials recycled</div>
          </div>
        </div>
      </div>
    </section>

    <section class="page-section">
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">Global Network</span>
          <h2>An international footprint for recovery and reprocessing.</h2>
          <p>Our international network includes offices and warehouses across the UK, Netherlands, UAE and India, supported by rework centres across several key markets.</p>
        </div>
        <div class="reveal" style="max-width:640px;margin:0 auto;">
          <div class="chip-group">
            <h4>Offices &amp; Warehouses</h4>
            <div class="chip-list">
              <span class="chip">United Kingdom</span>
              <span class="chip">Netherlands</span>
              <span class="chip">UAE</span>
              <span class="chip">India</span>
            </div>
          </div>
          <div class="chip-group">
            <h4>Rework Centres</h4>
            <div class="chip-list">
              <span class="chip">India</span>
              <span class="chip">Malaysia</span>
              <span class="chip">Ghana</span>
              <span class="chip">Senegal</span>
              <span class="chip">Iraq</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="page-section alt">
      <div class="container">
        <div class="philosophy reveal">
          <span class="eyebrow" style="margin-bottom:16px;">Our Philosophy</span>
          <h2>We believe materials no longer fit for their original purpose can still hold significant value.</h2>
          <p>By combining technical knowledge, international logistics, controlled reprocessing and traceable handling, we aim to reduce waste while creating practical and commercially viable solutions for the coatings industry.</p>
          <p class="tag-line" style="font-weight:700;color:var(--c5);">Our goal is simple: to turn unwanted paint and raw materials into opportunities for recovery, reuse and a more sustainable coatings industry.</p>
        </div>
      </div>
    </section>

    <section class="final-cta">
      <div class="container reveal">
        <h2>Want to know more about our operations?</h2>
        <p>Reach out directly — our team can walk you through our facilities, capabilities and current recovery programs.</p>
        <span class="magnetic"><a class="btn btn-ghost" href="mailto:b.sankar.uk@gmail.com">Email b.sankar.uk@gmail.com</a></span>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
