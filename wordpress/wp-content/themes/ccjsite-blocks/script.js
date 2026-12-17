/* ccjsite — small site scripts (no dependencies) */

(function () {
  "use strict";

  var root = document.documentElement;

  /* ------------------------------------------------------------- theme */

  var THEME_KEY = "ccj-theme";
  var themeToggle = document.getElementById("themeToggle");
  var themeColor = document.querySelector('meta[name="theme-color"]');

  function readTheme() {
    var mode = root.getAttribute("data-mode");
    return mode === "dark" ? "dark" : "light";
  }

  function paintTheme(mode) {
    root.setAttribute("data-mode", mode);

    if (themeColor) {
      themeColor.setAttribute("content", mode === "dark" ? "#0a0c0e" : "#ffffff");
    }

    if (themeToggle) {
      var next = mode === "dark" ? "light" : "dark";
      themeToggle.setAttribute("aria-label", "Switch to " + next + " mode");
      themeToggle.setAttribute("title", "Switch to " + next + " mode");
      themeToggle.setAttribute("aria-pressed", String(mode === "dark"));
    }
  }

  paintTheme(readTheme());

  if (themeToggle) {
    themeToggle.addEventListener("click", function () {
      var next = readTheme() === "dark" ? "light" : "dark";
      paintTheme(next);
      try {
        window.localStorage.setItem(THEME_KEY, next);
      } catch (e) {}
    });
  }

  /* -------------------------------------------------------- mobile menu */

  var nav = document.getElementById("nav");
  var navToggle = document.getElementById("navToggle");

  function closeMenu() {
    if (!nav || !navToggle) {
      return;
    }
    nav.classList.remove("is-open");
    navToggle.setAttribute("aria-expanded", "false");
    navToggle.setAttribute("aria-label", "Open menu");
  }

  if (nav && navToggle) {
    navToggle.addEventListener("click", function () {
      var open = nav.classList.toggle("is-open");
      navToggle.setAttribute("aria-expanded", String(open));
      navToggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
    });

    nav.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", closeMenu);
    });

    window.addEventListener("resize", function () {
      if (window.innerWidth > 980) {
        closeMenu();
      }
    });
  }

  /* ------------------------------- header state, progress, current link */

  var header = document.getElementById("siteHeader");
  var progressBar = document.getElementById("scrollProgress");
  var navLinks = nav ? Array.prototype.slice.call(nav.querySelectorAll("a[href^='#']")) : [];
  var watched = navLinks
    .map(function (link) {
      return document.querySelector(link.getAttribute("href"));
    })
    .filter(Boolean);

  function markCurrent() {
    if (!navLinks.length) {
      return;
    }

    var line = window.innerHeight * 0.4;
    var current = null;

    watched.forEach(function (section) {
      var box = section.getBoundingClientRect();
      if (box.top <= line && box.bottom > line) {
        current = section;
      }
    });

    navLinks.forEach(function (link) {
      var on = current && link.getAttribute("href") === "#" + current.id;
      link.classList.toggle("is-active", Boolean(on));
      if (on) {
        link.setAttribute("aria-current", "true");
      } else {
        link.removeAttribute("aria-current");
      }
    });
  }

  function onScroll() {
    var top = window.scrollY || window.pageYOffset;

    if (header) {
      header.classList.toggle("is-scrolled", top > 24);
    }

    if (progressBar) {
      var max = document.documentElement.scrollHeight - window.innerHeight;
      var ratio = max > 0 ? Math.min(1, Math.max(0, top / max)) : 0;
      progressBar.style.transform = "scaleX(" + ratio + ")";
    }

    markCurrent();
  }

  var ticking = false;

  window.addEventListener(
    "scroll",
    function () {
      if (ticking) {
        return;
      }
      ticking = true;
      window.requestAnimationFrame(function () {
        onScroll();
        ticking = false;
      });
    },
    { passive: true }
  );

  onScroll();

  /* --------------------------------------------------------- hero video */

  var heroPlayer = document.getElementById("heroPlayer");
  var heroScreen = document.getElementById("heroScreen");
  var heroPlay = document.getElementById("heroPlay");

  if (heroPlayer && heroScreen) {
    /* Put the YouTube video id here once you have it (or in data-video-id). */
    var PLACEHOLDER_ID = "VIDEO_ID";
    var videoId = (heroPlayer.getAttribute("data-video-id") || "").trim();
    if ((!videoId || videoId === PLACEHOLDER_ID) && window.ccjb && window.ccjb.heroVideo) {
      videoId = window.ccjb.heroVideo;
      heroPlayer.setAttribute("data-video-id", videoId);
    }
    var hasVideo = videoId && videoId !== PLACEHOLDER_ID;

    /* With no real id yet, YouTube serves a blank grey thumbnail, so use the dark backdrop. */
    var heroThumb = heroScreen.querySelector(".yt-thumb");
    if (!hasVideo) {
      if (heroThumb) {
        heroThumb.classList.add("yt-thumb-hide");
      }
    } else if (heroThumb) {
      /* Build the poster from the id, so only data-video-id has to change. */
      heroThumb.src =
        "https://i.ytimg.com/vi/" + encodeURIComponent(videoId) + "/maxresdefault.jpg";
    }

    function loadHeroVideo() {
      if (heroScreen.classList.contains("is-playing")) {
        return;
      }

      if (!hasVideo) {
        if (heroScreen.querySelector(".yt-notice")) {
          return;
        }
        var notice = document.createElement("p");
        notice.className = "yt-notice";
        notice.textContent =
          "Video coming soon. Set data-video-id on #heroPlayer in index.html to your YouTube video id.";
        heroScreen.appendChild(notice);
        return;
      }

      /* mute=1 lets browsers autoplay; loop=1 only works with playlist set to the same id. */
      var frame = document.createElement("iframe");
      frame.src =
        "https://www.youtube-nocookie.com/embed/" +
        encodeURIComponent(videoId) +
        "?autoplay=1&mute=1&loop=1&playlist=" +
        encodeURIComponent(videoId) +
        "&rel=0&modestbranding=1&playsinline=1";
      frame.title = "CCJ Information Technology showreel";
      frame.allow =
        "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share";
      frame.allowFullscreen = true;
      frame.setAttribute("referrerpolicy", "strict-origin-when-cross-origin");

      heroScreen.classList.add("is-playing");
      heroScreen.appendChild(frame);
    }

    if (hasVideo) {
      /* Start playing straight away; the muted parameter is what makes this allowed. */
      loadHeroVideo();
    } else if (heroPlay) {
      heroPlay.addEventListener("click", function (event) {
        event.stopPropagation();
        loadHeroVideo();
      });
    }

    heroScreen.addEventListener("click", loadHeroVideo);
  }

  /* ------------------------------------------------------ service modal */

  var modal = document.getElementById("serviceModal");
  var modalPanel = document.getElementById("serviceContent");
  var modalOverlay = document.getElementById("serviceOverlay");
  var modalClose = document.getElementById("serviceClose");
  var modalMedia = modal ? modal.querySelector(".service-modal-media") : null;
  var modalTitle = document.getElementById("serviceModalTitle");
  var modalDesc = modal ? modal.querySelector(".service-modal-desc") : null;
  var modalCta = document.getElementById("serviceModalCta");
  var lastTrigger = null;

  function closeModal() {
    if (!modal || modal.getAttribute("aria-hidden") === "true") {
      return;
    }

    modal.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";

    if (lastTrigger) {
      lastTrigger.focus({ preventScroll: true });
      lastTrigger = null;
    }
  }

  function openModal(button) {
    if (!modal || !modalTitle || !modalDesc) {
      return;
    }

    var media = button.querySelector(".service-media");
    var nameEl = button.querySelector(".service-name");
    var descEl = button.querySelector(".service-desc");

    modalTitle.textContent = nameEl ? nameEl.textContent.trim() : "";
    modalDesc.textContent = descEl ? descEl.textContent.trim() : "";

    if (modalMedia) {
      var mediaImg = media ? (media.tagName === "IMG" ? media : media.querySelector("img")) : null;
      modalMedia.innerHTML = mediaImg ? '<img src="' + mediaImg.src + '" alt="" />' : "";
    }

    lastTrigger = button;
    modal.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";

    if (modalPanel) {
      modalPanel.focus({ preventScroll: true });
    }
  }

  document.querySelectorAll(".service-card").forEach(function (card) {
    if (card.classList.contains("service-card--end")) {
      card.addEventListener("click", function (event) {
        if (!event.target.closest("a")) {
          event.preventDefault();
          var contactEl = document.getElementById("contact");
          if (contactEl) contactEl.scrollIntoView({ behavior: "smooth" });
        }
      });
      return;
    }
    card.setAttribute("tabindex", "0");
    card.addEventListener("click", function (event) {
      if (window.__ccjServicesDragged) {
        event.preventDefault();
        event.stopPropagation();
        return;
      }
      openModal(card);
    });
    card.addEventListener("keydown", function (event) {
      if (event.key === "Enter" || event.key === " ") {
        event.preventDefault();
        openModal(card);
      }
    });
  });

  if (modal) {
    if (modalOverlay) {
      modalOverlay.addEventListener("click", closeModal);
    }

    if (modalClose) {
      modalClose.addEventListener("click", closeModal);
    }

    if (modalCta) {
      modalCta.addEventListener("click", closeModal);
    }

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape") {
        closeModal();
      }
    });
  }

  /* ------------------------------------------------------- contact form */

  var form = document.getElementById("contactForm");
  var note = document.getElementById("formNote");

  if (form) {
    form.addEventListener("submit", function (event) {
      event.preventDefault();

      var name = form.elements.name.value.trim();
      var phone = form.elements.phone ? form.elements.phone.value.trim() : "";
      var email = form.elements.email.value.trim();
      var service = form.elements.service.value;
      var message = form.elements.message.value.trim();

      var subject = "Project enquiry: " + service;
      var body =
        "Name: " + name + "\n" +
        (phone ? "Phone: " + phone + "\n" : "") +
        "Email: " + email + "\n" +
        "Service: " + service + "\n\n" +
        message;

      var defaultEmail = (window.ccjb && window.ccjb.email) ? window.ccjb.email : "hello@ccjsite.com";
      var mailto =
        "mailto:" + defaultEmail +
        "?subject=" + encodeURIComponent(subject) +
        "&body=" + encodeURIComponent(body);

      window.location.href = mailto;

      if (note) {
        note.textContent =
          "Your email app is opening. If nothing happens, write to hello@ccjsite.com.";
      }
    });
  }

  /* ------------------------------------------- services horizontal scroll */
  /* Featured-projects pattern: on wide screens the section pins and the
     card track slides sideways while you scroll down. On narrow screens,
     with reduced motion, or without GSAP, the row scrolls sideways on
     its own (native overflow), so every card stays reachable. */

  var servicesSection = document.getElementById("services");
  var servicesPin = document.getElementById("servicesPin");
  var servicesTrack = document.getElementById("servicesTrack");
  var servicesViewport = document.getElementById("servicesViewport");
  var servicesBar = document.getElementById("servicesProgressBar");

  function paintServicesProgress(ratio) {
    if (!servicesBar) return;
    var r = Math.min(1, Math.max(0, ratio || 0));
    servicesBar.style.transform = "scaleX(" + (0.12 + r * 0.88) + ")";
  }

  function paintNativeProgress() {
    if (!servicesViewport || root.classList.contains("services-pinned")) return;
    var max = servicesViewport.scrollWidth - servicesViewport.clientWidth;
    paintServicesProgress(max > 0 ? servicesViewport.scrollLeft / max : 0);
  }

  if (servicesViewport) {
    servicesViewport.addEventListener("scroll", paintNativeProgress, { passive: true });
    paintNativeProgress();

    /* Let a mouse wheel move the row sideways when hovering it, and let
       the user click-drag to swipe on desktop (touch already scrolls). */
    servicesViewport.addEventListener("wheel", function (event) {
      if (Math.abs(event.deltaY) <= Math.abs(event.deltaX)) {
        return;
      }
      event.preventDefault();
      servicesViewport.scrollLeft += event.deltaY;
    }, { passive: false });

    var dragStartX = 0;
    var dragStartScroll = 0;
    var dragged = false;
    window.__ccjServicesDragged = false;

    servicesViewport.addEventListener("mousedown", function (event) {
      dragged = false;
      window.__ccjServicesDragged = false;
      dragStartX = event.pageX;
      dragStartScroll = servicesViewport.scrollLeft;
      servicesViewport.classList.add("is-dragging");
    });

    window.addEventListener("mousemove", function (event) {
      if (!servicesViewport.classList.contains("is-dragging")) {
        return;
      }
      var walk = event.pageX - dragStartX;
      if (Math.abs(walk) > 5) {
        dragged = true;
        window.__ccjServicesDragged = true;
      }
      servicesViewport.scrollLeft = dragStartScroll - walk;
    });

    function endDrag() {
      if (servicesViewport.classList.contains("is-dragging")) {
        servicesViewport.classList.remove("is-dragging");
        if (dragged) {
          window.setTimeout(function () {
            window.__ccjServicesDragged = false;
          }, 50);
        } else {
          window.__ccjServicesDragged = false;
        }
      }
    }

    window.addEventListener("mouseup", endDrag);
    servicesViewport.addEventListener("mouseleave", endDrag);
  }

  var servicesTrigger = null; // set while the pinned scroll is active

  if (
    window.gsap &&
    window.ScrollTrigger &&
    servicesSection &&
    servicesPin &&
    servicesTrack &&
    servicesViewport &&
    root.classList.contains("animate-on")
  ) {
    gsap.registerPlugin(ScrollTrigger);

    var mm = gsap.matchMedia();
    mm.add("(min-width: 981px)", function () {
      root.classList.add("services-pinned");
      // Reset any native scroll position left over from a resize.
      servicesViewport.scrollLeft = 0;

      function amount() {
        return Math.max(0, servicesTrack.scrollWidth - servicesViewport.clientWidth);
      }

      /* Reading pace: first rest, then the slide, so each card name stays
         in view long enough to read. The first segment is a rest: the
         section pins, the heading and first card sit still, then the
         track slides. The scroll distance is the slide distance stretched
         to 1.35x, plus a dwell of 250px at each end of the slide, so every
         card moves slowly. The same ease:none is kept. */
      var REST_SHARE = 0.25; // first quarter of the scroll: no movement
      var DWELL = 250; // px of rest at the start and end of the slide
      var STRETCH = 1.35; // longer scroll for the same slide = slower cards
      var READ_END = REST_SHARE / (REST_SHARE + ((1 - REST_SHARE) / STRETCH));

      function restLength() {
        return Math.round((amount() / STRETCH) * (REST_SHARE / (1 - REST_SHARE)));
      }

      function readX(progress) {
        var p = Math.min(1, Math.max(0, progress || 0));
        if (p <= READ_END) {
          return 0; // rest: heading and first cards stay on screen
        }
        var q = (p - READ_END) / (1 - READ_END);
        var dist = amount();
        if (q <= 0) return 0;
        if (q <= DWELL / dist) return 0;
        if (q >= 1 - DWELL / dist) return -dist;
        return -(q * dist - DWELL);
      }

      var tween = gsap.to({}, {
        ease: "none",
        scrollTrigger: {
          trigger: servicesSection,
          start: "top top",
          end: function () { return "+=" + (restLength() + Math.round(amount() / STRETCH)); },
          pin: true,
          scrub: 1,
          anticipatePin: 1,
          invalidateOnRefresh: true,
          onToggle: function (self) {
            root.classList.toggle("services-is-pinned", self.isActive);
          },
          onUpdate: function (self) {
            paintServicesProgress(self.progress);
            gsap.set(servicesTrack, { x: readX(self.progress) });
          },
        },
      });

      servicesTrigger = tween.scrollTrigger;
      ScrollTrigger.refresh();
      return function () {
        servicesTrigger = null;
        root.classList.remove("services-pinned");
        root.classList.remove("services-is-pinned");
        gsap.set(servicesTrack, { x: 0 });
        if (tween.scrollTrigger) tween.scrollTrigger.kill();
        tween.kill();
        paintNativeProgress();
      };
    });
  }

  /* Menu links: go to the pinned Services start, not the top of the section.
     The native jump lands partway through the pin, so names flash by. */
  document.querySelectorAll("a[href='#services']").forEach(function (link) {
    link.addEventListener("click", function (event) {
      if (servicesTrigger) {
        event.preventDefault();
        window.scrollTo({ top: servicesTrigger.start + 1, behavior: "smooth" });
      }
    });
  });

  /* ------------------------------------------------------ scroll reveals */

  var revealNodes = Array.prototype.slice.call(document.querySelectorAll(".reveal"));

  if (!("IntersectionObserver" in window) || !root.classList.contains("animate-on")) {
    revealNodes.forEach(function (el) {
      el.classList.add("in");
    });
  } else {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) {
            return;
          }
          entry.target.classList.add("in");
          observer.unobserve(entry.target);
        });
      },
      { rootMargin: "0px 0px -40px 0px", threshold: 0 }
    );

    revealNodes.forEach(function (el, index) {
      var siblings = el.parentElement
        ? Array.prototype.slice.call(el.parentElement.querySelectorAll(":scope > .reveal"))
        : [];
      var slot = siblings.indexOf(el);
      if (slot > 0) {
        el.style.transitionDelay = Math.min(slot, 4) * 55 + "ms";
      }
      observer.observe(el);
    });
  }
})();
