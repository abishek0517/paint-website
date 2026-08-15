(function () {
  "use strict";

  var reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var finePointer = window.matchMedia("(pointer: fine)").matches;

  /* ---------------- Preloader ---------------- */
  var preloader = document.getElementById("preloader");
  if (preloader) {
    var alreadySeen = sessionStorage.getItem("reef_preloaded");
    var minDelay = alreadySeen ? 0 : 700;
    window.addEventListener("load", function () {
      setTimeout(function () {
        preloader.classList.add("hidden");
        sessionStorage.setItem("reef_preloaded", "1");
      }, minDelay);
    });
    setTimeout(function () { preloader.classList.add("hidden"); }, 3000);
  }

  /* ---------------- Contact form status (reads redirect query params) ---------------- */
  var formStatus = document.getElementById("form-status");
  if (formStatus) {
    var params = new URLSearchParams(window.location.search);
    var statusMessages = {
      sent: { text: "Thanks — your request has been received. We'll email you once it's reviewed.", type: "success" },
      error: { text: "Please fill in your company name, your name and a valid email address.", type: "alert" }
    };
    var shownKeys = ["sent", "error"].filter(function (key) { return params.has(key); });

    shownKeys.forEach(function (key) {
      var info = statusMessages[key];
      var toast = document.createElement("div");
      toast.className = "form-toast " + info.type;
      toast.setAttribute("role", "status");
      toast.textContent = info.text;
      formStatus.appendChild(toast);

      setTimeout(function () {
        toast.classList.add("leaving");
        setTimeout(function () { toast.remove(); }, 250);
      }, 5000);
    });

    if (shownKeys.length) {
      var cleanUrl = new URL(window.location.href);
      shownKeys.forEach(function (key) { cleanUrl.searchParams.delete(key); });
      window.history.replaceState({}, "", cleanUrl.toString());
    }
  }

  /* ---------------- Password visibility toggles ---------------- */
  var EYE_OPEN = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"></circle></svg>';
  var EYE_CLOSED = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a18.4 18.4 0 0 1 4.22-5.06"></path><path d="M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 7 11 7a18.5 18.5 0 0 1-2.16 3.19"></path><path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>';

  document.querySelectorAll(".password-toggle").forEach(function (btn) {
    btn.innerHTML = EYE_OPEN;
    var input = document.getElementById(btn.dataset.target);
    if (!input) return;
    btn.addEventListener("click", function () {
      var showing = input.type === "text";
      input.type = showing ? "password" : "text";
      btn.innerHTML = showing ? EYE_OPEN : EYE_CLOSED;
      btn.setAttribute("aria-label", showing ? "Show password" : "Hide password");
    });
  });

  /* ---------------- Lock modal ---------------- */
  var overlay = document.getElementById("lock-modal");
  var modalCloseBtn = overlay ? overlay.querySelector(".modal-close") : null;
  var modalDismissBtn = overlay ? overlay.querySelector(".modal-dismiss") : null;
  var lastFocused = null;

  function openModal() {
    if (!overlay) return;
    lastFocused = document.activeElement;
    overlay.classList.add("open");
    document.body.style.overflow = "hidden";
    if (modalCloseBtn) modalCloseBtn.focus();
    document.addEventListener("keydown", onModalKeydown);
  }

  function closeModal() {
    if (!overlay) return;
    overlay.classList.remove("open");
    document.body.style.overflow = "";
    document.removeEventListener("keydown", onModalKeydown);
    if (lastFocused && typeof lastFocused.focus === "function") lastFocused.focus();
  }

  function onModalKeydown(e) {
    if (e.key === "Escape") closeModal();
  }

  if (overlay) {
    overlay.addEventListener("click", function (e) {
      if (e.target === overlay) closeModal();
    });
  }
  if (modalCloseBtn) modalCloseBtn.addEventListener("click", closeModal);
  if (modalDismissBtn) modalDismissBtn.addEventListener("click", closeModal);

  document.querySelectorAll('[data-locked="true"]').forEach(function (el) {
    el.addEventListener("click", function (e) {
      e.preventDefault();
      openModal();
    });
  });

  /* ---------------- Mobile nav ---------------- */
  var navToggle = document.querySelector(".nav-toggle");
  var nav = document.querySelector(".nav");
  if (navToggle && nav) {
    navToggle.addEventListener("click", function () {
      var open = nav.classList.toggle("open");
      navToggle.classList.toggle("open", open);
      navToggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
    nav.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        if (window.innerWidth <= 760) {
          nav.classList.remove("open");
          navToggle.classList.remove("open");
          navToggle.setAttribute("aria-expanded", "false");
        }
      });
    });
  }

  /* ---------------- Header + scroll progress ---------------- */
  var header = document.querySelector(".site-header");
  var progressBar = document.getElementById("scroll-progress");

  /* ---------------- Ambient colour wash ----------------
     The background sweeps through the same 7-colour recovery palette used
     in the process timeline, mapped to overall page-scroll position. */
  var ambientBg = document.getElementById("ambient-bg");
  var ambientColors = [
    [239, 68, 68], [249, 115, 22], [234, 179, 8], [34, 197, 94],
    [20, 184, 166], [59, 130, 246], [139, 92, 246]
  ];

  function updateAmbient() {
    if (!ambientBg) return;
    var max = document.documentElement.scrollHeight - window.innerHeight;
    var frac = max > 0 ? window.scrollY / max : 0;
    var pos = frac * (ambientColors.length - 1);
    var idx = Math.floor(pos);
    var t = pos - idx;
    var a = ambientColors[Math.min(idx, ambientColors.length - 1)];
    var b = ambientColors[Math.min(idx + 1, ambientColors.length - 1)];
    var r = Math.round(a[0] + (b[0] - a[0]) * t);
    var g = Math.round(a[1] + (b[1] - a[1]) * t);
    var bl = Math.round(a[2] + (b[2] - a[2]) * t);
    ambientBg.style.background = "rgb(" + r + ", " + g + ", " + bl + ")";
  }

  function onScroll() {
    if (header) header.classList.toggle("scrolled", window.scrollY > 8);
    if (progressBar) {
      var max = document.documentElement.scrollHeight - window.innerHeight;
      progressBar.style.width = (max > 0 ? (window.scrollY / max) * 100 : 0) + "%";
    }
    updateAmbient();
  }
  window.addEventListener("scroll", onScroll, { passive: true });
  window.addEventListener("resize", updateAmbient);
  onScroll();

  /* ---------------- Reveal on scroll ---------------- */
  var revealTargets = document.querySelectorAll(".reveal, .word-reveal");
  if ("IntersectionObserver" in window) {
    var revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("in-view");
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: "0px 0px -40px 0px" });
    revealTargets.forEach(function (el) { revealObserver.observe(el); });
  } else {
    revealTargets.forEach(function (el) { el.classList.add("in-view"); });
  }

  /* ---------------- Animated count-up stats ---------------- */
  var countTargets = document.querySelectorAll("[data-count-to]");
  if (countTargets.length) {
    var animateCount = function (el) {
      var target = parseFloat(el.dataset.countTo) || 0;
      var suffix = el.dataset.countSuffix || "";

      if (reducedMotion) {
        el.textContent = target.toLocaleString() + suffix;
        return;
      }

      var duration = 1600;
      var start = null;

      function step(timestamp) {
        if (start === null) start = timestamp;
        var progress = Math.min((timestamp - start) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3); // ease-out cubic
        el.textContent = Math.floor(eased * target).toLocaleString() + suffix;
        if (progress < 1) {
          requestAnimationFrame(step);
        } else {
          el.textContent = target.toLocaleString() + suffix;
        }
      }
      requestAnimationFrame(step);
    };

    if ("IntersectionObserver" in window) {
      var countObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          countObserver.unobserve(entry.target);
          animateCount(entry.target);
        });
      }, { threshold: 0.4 });
      countTargets.forEach(function (el) { countObserver.observe(el); });
    } else {
      countTargets.forEach(animateCount);
    }
  }

  /* ---------------- Dot nav ---------------- */
  var dotNav = document.getElementById("dot-nav");
  if (dotNav) {
    var sections = Array.prototype.slice.call(document.querySelectorAll("[data-dot-section]"));
    var dotButtons = Array.prototype.slice.call(dotNav.querySelectorAll("button"));

    dotButtons.forEach(function (btn) {
      btn.addEventListener("click", function () {
        var target = document.getElementById(btn.dataset.target);
        if (target) target.scrollIntoView({ behavior: reducedMotion ? "auto" : "smooth" });
      });
    });

    if ("IntersectionObserver" in window) {
      var dotObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            var id = entry.target.id;
            dotButtons.forEach(function (btn) {
              btn.classList.toggle("active", btn.dataset.target === id);
              if (btn.dataset.target === id) {
                btn.style.setProperty("--accent-dot", getComputedStyle(entry.target).getPropertyValue("--accent") || "");
              }
            });
          }
        });
      }, { threshold: 0.5 });
      sections.forEach(function (s) { dotObserver.observe(s); });
    }
  }

  /* ---------------- Tilt-on-hover cards ---------------- */
  if (finePointer && !reducedMotion) {
    document.querySelectorAll(".tilt").forEach(function (card) {
      card.addEventListener("mousemove", function (e) {
        var rect = card.getBoundingClientRect();
        var x = (e.clientX - rect.left) / rect.width - 0.5;
        var y = (e.clientY - rect.top) / rect.height - 0.5;
        card.style.transform = "rotateX(" + (y * -8) + "deg) rotateY(" + (x * 8) + "deg) translateY(-4px)";
      });
      card.addEventListener("mouseleave", function () { card.style.transform = ""; });
    });
  }

  /* ---------------- Magnetic buttons ---------------- */
  if (finePointer && !reducedMotion) {
    document.querySelectorAll(".magnetic").forEach(function (wrap) {
      var btn = wrap.querySelector(".btn");
      if (!btn) return;
      wrap.addEventListener("mousemove", function (e) {
        var rect = wrap.getBoundingClientRect();
        var x = e.clientX - (rect.left + rect.width / 2);
        var y = e.clientY - (rect.top + rect.height / 2);
        btn.style.transform = "translate(" + (x * 0.25) + "px, " + (y * 0.35) + "px)";
      });
      wrap.addEventListener("mouseleave", function () { btn.style.transform = ""; });
    });
  }

  /* ---------------- Custom cursor ---------------- */
  if (finePointer && !reducedMotion) {
    document.body.classList.add("cursor-enabled");
    var dot = document.createElement("div");
    dot.className = "cursor-dot";
    var ring = document.createElement("div");
    ring.className = "cursor-ring";
    document.body.appendChild(dot);
    document.body.appendChild(ring);

    window.addEventListener("mousemove", function (e) {
      dot.style.left = e.clientX + "px"; dot.style.top = e.clientY + "px";
      ring.style.left = e.clientX + "px"; ring.style.top = e.clientY + "px";
    });
    document.querySelectorAll("a, button, .tilt, #mixer-canvas").forEach(function (el) {
      el.addEventListener("mouseenter", function () { ring.classList.add("hovering"); });
      el.addEventListener("mouseleave", function () { ring.classList.remove("hovering"); });
    });
  }

  /* ---------------- Hero paint-trail canvas ---------------- */
  var trailCanvas = document.getElementById("paint-trail");
  if (trailCanvas && !reducedMotion) {
    var tctx = trailCanvas.getContext("2d");
    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    var trailColors = ["#ef4444", "#f97316", "#eab308", "#22c55e", "#14b8a6", "#3b82f6", "#8b5cf6"];
    var splats = [];
    var heroEl = trailCanvas.closest(".hero");

    function sizeTrailCanvas() {
      var rect = heroEl.getBoundingClientRect();
      trailCanvas.width = rect.width * dpr;
      trailCanvas.height = rect.height * dpr;
      trailCanvas.style.width = rect.width + "px";
      trailCanvas.style.height = rect.height + "px";
      tctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }
    sizeTrailCanvas();
    window.addEventListener("resize", sizeTrailCanvas);

    var lastSplat = 0;
    heroEl.addEventListener("pointermove", function (e) {
      var now = performance.now();
      if (now - lastSplat < 40) return;
      lastSplat = now;
      var rect = heroEl.getBoundingClientRect();
      splats.push({
        x: e.clientX - rect.left,
        y: e.clientY - rect.top,
        r: 6 + Math.random() * 20,
        color: trailColors[Math.floor(Math.random() * trailColors.length)],
        life: 1
      });
      if (splats.length > 60) splats.shift();
    });

    function renderTrail() {
      var rect = heroEl.getBoundingClientRect();
      tctx.clearRect(0, 0, rect.width, rect.height);
      splats.forEach(function (s) {
        tctx.globalAlpha = Math.max(s.life * 0.35, 0);
        tctx.fillStyle = s.color;
        tctx.beginPath();
        tctx.arc(s.x, s.y, s.r * (1.4 - s.life * 0.4), 0, Math.PI * 2);
        tctx.fill();
        s.life -= 0.012;
      });
      tctx.globalAlpha = 1;
      splats = splats.filter(function (s) { return s.life > 0; });
      requestAnimationFrame(renderTrail);
    }
    renderTrail();
  }

  /* ---------------- Process carousel: auto-advance + side arrows ---------------- */
  var carouselTrack = document.getElementById("carousel-track");
  var carouselPrev = document.getElementById("carousel-prev");
  var carouselNext = document.getElementById("carousel-next");
  var carouselDotsWrap = document.getElementById("carousel-dots");

  if (carouselTrack) {
    var carouselSlides = Array.prototype.slice.call(carouselTrack.children);
    var carouselDots = carouselDotsWrap ? Array.prototype.slice.call(carouselDotsWrap.children) : [];
    var carouselCurrent = 0;
    var carouselTimer = null;
    var CAROUSEL_INTERVAL = 3500;

    function goToSlide(index) {
      carouselCurrent = (index + carouselSlides.length) % carouselSlides.length;
      carouselTrack.style.transform = "translateX(-" + (carouselCurrent * (100 / carouselSlides.length)) + "%)";
      carouselDots.forEach(function (dot, i) { dot.classList.toggle("active", i === carouselCurrent); });
    }

    function nextSlide() { goToSlide(carouselCurrent + 1); }
    function prevSlide() { goToSlide(carouselCurrent - 1); }

    function stopCarouselAutoplay() {
      if (carouselTimer) clearInterval(carouselTimer);
    }
    function startCarouselAutoplay() {
      stopCarouselAutoplay();
      if (!reducedMotion) carouselTimer = setInterval(nextSlide, CAROUSEL_INTERVAL);
    }
    function restartCarouselAutoplay() {
      stopCarouselAutoplay();
      startCarouselAutoplay();
    }

    if (carouselNext) carouselNext.addEventListener("click", function () { nextSlide(); restartCarouselAutoplay(); });
    if (carouselPrev) carouselPrev.addEventListener("click", function () { prevSlide(); restartCarouselAutoplay(); });
    carouselDots.forEach(function (dot, i) {
      dot.addEventListener("click", function () { goToSlide(i); restartCarouselAutoplay(); });
    });

    var carouselViewport = carouselTrack.closest(".carousel-viewport");
    if (carouselViewport) {
      carouselViewport.addEventListener("mouseenter", stopCarouselAutoplay);
      carouselViewport.addEventListener("mouseleave", startCarouselAutoplay);

      var swipeStartX = null;
      carouselViewport.addEventListener("pointerdown", function (e) { swipeStartX = e.clientX; });
      carouselViewport.addEventListener("pointerup", function (e) {
        if (swipeStartX === null) return;
        var delta = e.clientX - swipeStartX;
        if (Math.abs(delta) > 50) {
          if (delta < 0) nextSlide(); else prevSlide();
          restartCarouselAutoplay();
        }
        swipeStartX = null;
      });
    }

    goToSlide(0);
    startCarouselAutoplay();
  }

  /* ---------------- Colour mixer canvas ---------------- */
  var mixerCanvas = document.getElementById("mixer-canvas");
  if (mixerCanvas) {
    var mctx = mixerCanvas.getContext("2d");
    var mdpr = Math.min(window.devicePixelRatio || 1, 2);

    function sizeMixer() {
      var rect = mixerCanvas.getBoundingClientRect();
      mixerCanvas.width = rect.width * mdpr;
      mixerCanvas.height = rect.height * mdpr;
      mctx.setTransform(mdpr, 0, 0, mdpr, 0, 0);
      return rect;
    }
    var mRect = sizeMixer();
    window.addEventListener("resize", function () { mRect = sizeMixer(); drawMixer(); });

    var blobs = [
      { x: mRect.width * 0.32, y: mRect.height * 0.5, r: 70, color: "#14b8a6", label: "Surplus Stock" },
      { x: mRect.width * 0.68, y: mRect.height * 0.5, r: 70, color: "#f97316", label: "Additive" }
    ];
    var dragging = null;
    var readout = document.getElementById("mixer-readout");
    var swatch = document.getElementById("mixer-swatch");
    var hasMixed = false;

    function hexToRgb(hex) {
      var v = parseInt(hex.slice(1), 16);
      return [(v >> 16) & 255, (v >> 8) & 255, v & 255];
    }

    function drawMixer() {
      mctx.clearRect(0, 0, mRect.width, mRect.height);
      blobs.forEach(function (b) {
        var grad = mctx.createRadialGradient(b.x, b.y, 0, b.x, b.y, b.r);
        grad.addColorStop(0, b.color);
        grad.addColorStop(1, b.color + "00");
        mctx.globalCompositeOperation = "source-over";
        mctx.globalAlpha = 0.9;
        mctx.fillStyle = grad;
        mctx.beginPath();
        mctx.arc(b.x, b.y, b.r, 0, Math.PI * 2);
        mctx.fill();
      });
      mctx.globalAlpha = 1;

      var dx = blobs[1].x - blobs[0].x, dy = blobs[1].y - blobs[0].y;
      var dist = Math.sqrt(dx * dx + dy * dy);
      var overlapping = dist < blobs[0].r + blobs[1].r - 20;

      if (overlapping && readout && swatch) {
        var mx = (blobs[0].x + blobs[1].x) / 2;
        var my = (blobs[0].y + blobs[1].y) / 2;
        try {
          var px = mctx.getImageData(mx * mdpr, my * mdpr, 1, 1).data;
          var hex = "#" + [px[0], px[1], px[2]].map(function (c) { return c.toString(16).padStart(2, "0"); }).join("");
          readout.textContent = "Reworked shade: " + hex;
          swatch.style.background = hex;
          if (!hasMixed) {
            hasMixed = true;
            spawnConfetti(swatch, hex);
          }
        } catch (err) { /* canvas read blocked, ignore */ }
      } else if (readout && swatch) {
        readout.textContent = "Drag the two colours together";
        swatch.style.background = "var(--bg)";
      }
    }

    function spawnConfetti(anchor, hex) {
      if (reducedMotion) return;
      var panel = anchor.closest(".mixer-panel");
      if (!panel) return;
      var rect = anchor.getBoundingClientRect();
      var panelRect = panel.getBoundingClientRect();
      var originX = rect.left - panelRect.left + rect.width / 2;
      var originY = rect.top - panelRect.top + rect.height / 2;
      var colors = [hex, "#ef4444", "#f97316", "#eab308", "#22c55e", "#14b8a6", "#3b82f6", "#8b5cf6"];

      for (var i = 0; i < 16; i++) {
        var piece = document.createElement("div");
        piece.className = "confetti-piece";
        piece.style.background = colors[i % colors.length];
        piece.style.left = originX + "px";
        piece.style.top = originY + "px";
        panel.appendChild(piece);

        var angle = Math.random() * Math.PI * 2;
        var dist = 60 + Math.random() * 90;
        var dx = Math.cos(angle) * dist;
        var dy = Math.sin(angle) * dist;
        var rot = Math.random() * 360;

        var anim = piece.animate([
          { transform: "translate(0, 0) rotate(0deg)", opacity: 1 },
          { transform: "translate(" + dx + "px, " + dy + "px) rotate(" + rot + "deg)", opacity: 0 }
        ], { duration: 700 + Math.random() * 400, easing: "cubic-bezier(0.16,1,0.3,1)" });
        anim.onfinish = function () { piece.remove(); };
      }
    }
    drawMixer();

    function hit(x, y) {
      for (var i = blobs.length - 1; i >= 0; i--) {
        var b = blobs[i];
        if (Math.hypot(x - b.x, y - b.y) < b.r) return b;
      }
      return null;
    }

    function pointerPos(e) {
      var rect = mixerCanvas.getBoundingClientRect();
      return { x: e.clientX - rect.left, y: e.clientY - rect.top };
    }

    mixerCanvas.addEventListener("pointerdown", function (e) {
      var p = pointerPos(e);
      dragging = hit(p.x, p.y);
      if (dragging) mixerCanvas.style.cursor = "grabbing";
    });
    window.addEventListener("pointermove", function (e) {
      if (!dragging) return;
      var p = pointerPos(e);
      dragging.x = Math.max(dragging.r, Math.min(mRect.width - dragging.r, p.x));
      dragging.y = Math.max(dragging.r, Math.min(mRect.height - dragging.r, p.y));
      drawMixer();
    });
    window.addEventListener("pointerup", function () {
      dragging = null;
      mixerCanvas.style.cursor = "grab";
    });
  }

  /* ---------------- Before / after compare slider ---------------- */
  var compare = document.getElementById("compare");
  var compareBefore = document.getElementById("compare-before");
  var compareHandle = document.getElementById("compare-handle");

  if (compare && compareBefore && compareHandle) {
    var draggingCompare = false;

    function setComparePos(pct) {
      pct = Math.max(0, Math.min(100, pct));
      compareBefore.style.clipPath = "inset(0 " + (100 - pct) + "% 0 0)";
      compareHandle.style.left = pct + "%";
    }

    function updateCompareFromEvent(e) {
      var rect = compare.getBoundingClientRect();
      setComparePos(((e.clientX - rect.left) / rect.width) * 100);
    }

    compare.addEventListener("pointerdown", function (e) {
      draggingCompare = true;
      compare.setPointerCapture(e.pointerId);
      updateCompareFromEvent(e);
    });
    compare.addEventListener("pointermove", function (e) {
      if (draggingCompare) updateCompareFromEvent(e);
    });
    compare.addEventListener("pointerup", function () { draggingCompare = false; });
    compare.addEventListener("pointercancel", function () { draggingCompare = false; });
  }
})();
