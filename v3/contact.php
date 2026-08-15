<?php
session_start();
$activeNav = 'contact';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact — Reefcoating.com</title>
  <meta name="description" content="Send us your product details and our technical and commercial team will assess the opportunity and provide a practical solution." />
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
      <span class="eyebrow">Get In Touch</span>
      <h1>Let us <span class="gradient-text">evaluate</span> your stock.</h1>
      <p class="lead">Send us the details below and our technical and commercial team will assess the opportunity and provide a practical solution.</p>
    </section>

    <section class="page-section">
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">What To Send Us</span>
          <h2>Six details that help us move fast.</h2>
        </div>
        <ul class="checklist reveal">
          <li><span class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg></span><span><span class="label">Product name</span> — what it's called and what it is</span></li>
          <li><span class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg></span><span><span class="label">Quantity</span> — volume, weight or unit count available</span></li>
          <li><span class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg></span><span><span class="label">Batch / production date</span> — for traceability</span></li>
          <li><span class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg></span><span><span class="label">Specification or SDS / TDS</span> — technical data sheets if available</span></li>
          <li><span class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg></span><span><span class="label">Packaging condition</span> — sealed, opened, damaged, etc.</span></li>
          <li><span class="check-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg></span><span><span class="label">Reason for disposal / sale</span> — off-spec, obsolete, excess, returned, etc.</span></li>
        </ul>
        <div class="contact-cta reveal">
          <p>Once we have these details, our team can assess the opportunity within days.</p>
          <span class="magnetic"><a class="btn btn-primary" href="mailto:b.sankar.uk@gmail.com">Email b.sankar.uk@gmail.com</a></span>
        </div>
      </div>
    </section>

    <section class="page-section alt">
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">Manufacturer Portal</span>
          <h2>Request ongoing access.</h2>
          <p>Want a login for the manufacturer portal instead of a one-off evaluation? Submit your details below — once approved, you'll receive a username and password by email.</p>
        </div>

        <div id="form-status"></div>

        <form class="form-card reveal" method="POST" action="submit_request.php" novalidate>
          <input type="text" name="website" class="form-honeypot" tabindex="-1" autocomplete="off" />
          <div class="form-group">
            <label for="company_name">Company name</label>
            <input type="text" id="company_name" name="company_name" required />
          </div>
          <div class="form-group">
            <label for="contact_name">Your name</label>
            <input type="text" id="contact_name" name="contact_name" required />
          </div>
          <div class="form-group">
            <label for="email">Work email</label>
            <input type="email" id="email" name="email" autocomplete="email" required />
          </div>
          <div class="form-group">
            <label for="phone">Phone <span class="form-hint" style="display:inline;">(optional)</span></label>
            <input type="tel" id="phone" name="phone" autocomplete="tel" />
          </div>
          <div class="form-group">
            <label for="message">What are you looking to send us? <span class="form-hint" style="display:inline;">(optional)</span></label>
            <textarea id="message" name="message"></textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Request Access</button>
          <p class="auth-links">Already have an account? <a href="login.php">Log in</a></p>
        </form>
      </div>
    </section>

    <section class="page-section">
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">Why It Matters</span>
          <h2>Our approach helps to:</h2>
        </div>
        <div class="value-grid cols-5 tilt-wrap">
          <div class="value-card tilt reveal accent-4">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 12a8 8 0 0 1 13-6.2M20 12a8 8 0 0 1-13 6.2"/><path d="M16 2l1 4-4 1M8 22l-1-4 4-1"/></svg></div>
            <h3>Reduce Waste</h3>
            <p>Prevent usable products from becoming environmental burdens.</p>
          </div>
          <div class="value-card tilt reveal accent-5">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21c-4-1-7-4.5-7-9 0-5 4-8 7-9 3 1 7 4 7 9 0 4.5-3 8-7 9z"/><path d="M12 21V9"/></svg></div>
            <h3>Circular Economy</h3>
            <p>Extend the life of existing coating materials.</p>
          </div>
          <div class="value-card tilt reveal accent-3">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v10M9.5 9.5c0-1.4 1.1-2 2.5-2s2.5.7 2.5 2-1 1.6-2.5 2-2.5.7-2.5 2 1.1 2 2.5 2 2.5-.6 2.5-2"/></svg></div>
            <h3>Affordability</h3>
            <p>Make quality coatings more affordable for price-sensitive consumers.</p>
          </div>
          <div class="value-card tilt reveal accent-6">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.4 2.6 3.7 5.8 3.7 9s-1.3 6.4-3.7 9c-2.4-2.6-3.7-5.8-3.7-9s1.3-6.4 3.7-9z"/></svg></div>
            <h3>Lower Impact</h3>
            <p>Reduce the environmental impact of manufacturing new coatings.</p>
          </div>
          <div class="value-card tilt reveal accent-7">
            <div class="icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="8" cy="9" r="3"/><circle cx="17" cy="10" r="2.4"/><path d="M2.5 20c0-3 2.5-5.2 5.5-5.2s5.5 2.2 5.5 5.2M14.5 20c0-2.2 1.7-4 4-4s4 1.8 4 4"/></svg></div>
            <h3>Shared Value</h3>
            <p>Create value from surplus inventory while supporting responsible business.</p>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/footer.php'; ?>
</body>
</html>
