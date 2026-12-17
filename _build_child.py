#!/usr/bin/env python3
"""Build ccjsite-blocks child theme of twentytwentyfive from old ccjsite theme."""
import json, os, shutil

ROOT = os.getcwd()
OLD = os.path.join(ROOT, "wordpress/wp-content/themes/ccjsite")
NEW = os.path.join(ROOT, "wordpress/wp-content/themes/ccjsite-blocks")
T = "%THEMEURI%"  # replaced with real theme URI when seeding the page
THEME_URI = os.environ.get("CCJ_THEME_URI", "http://localhost/ccjsite/wp-content/themes/ccjsite-blocks")

def w(path, content):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, "w", encoding="utf-8") as f:
        f.write(content)
    print("wrote", path.replace(ROOT + os.sep, ""))

def b(name, attrs=None, inner=""):
    """Block comment pair."""
    a = (" " + json.dumps(attrs, ensure_ascii=False, separators=(",", ":"))) if attrs else ""
    return f"<!-- wp:{name}{a} -->\n{inner}\n<!-- /wp:{name} -->"

def esc_attr(s):
    return (s.replace("&", "&amp;").replace('"', "&quot;")
             .replace("<", "&lt;").replace(">", "&gt;"))

def group_div_open(attrs):
    """Saved-HTML opening tag for a group block, mirroring what the editor
    writes (WordPress adds its own layout classes on render)."""
    classes = ["wp-block-group"]
    if attrs.get("align"):
        # the editor saves the align class right after wp-block-group;
        # omitting it makes the block invalid in the Site Editor
        classes.append("align" + attrs["align"])
    if attrs.get("className"):
        classes += attrs["className"].split()
    style_parts = []
    bg = (attrs.get("style") or {}).get("background") or {}
    bgimg = bg.get("backgroundImage") or {}
    url = bgimg.get("url")
    if url:
        style_parts.append("background-image:url(%s)" % url)
        if bg.get("backgroundSize"):
            style_parts.append("background-size:%s" % bg["backgroundSize"])
    tag = attrs.get("tagName") or "div"
    out = "<%s" % tag
    if attrs.get("anchor"):
        out += ' id="%s"' % esc_attr(attrs["anchor"])
    out += ' class="%s"' % esc_attr(" ".join(classes))
    if style_parts:
        out += ' style="%s"' % esc_attr(";".join(style_parts))
    return out + ">"

def group_close_tag(attrs):
    return "</%s>" % (attrs.get("tagName") or "div")

def group(attrs, html):
    # A group block saves its wrapper element around the children. Without
    # the opening tag (and its closer) WordPress renders the children with
    # no element, so classes/anchors never reach the page.
    return b("group", attrs, group_div_open(attrs) + "\n" + html + "\n" + group_close_tag(attrs))

def para(html, cls=None, attrs_extra=None):
    attrs = {}
    if cls: attrs["className"] = cls
    if attrs_extra: attrs.update(attrs_extra)
    return b("paragraph", attrs if attrs else None, f'<p class="{"wp-block-paragraph " + (cls or "")}">{html}</p>')

def heading(html, level=2, cls=None):
    attrs = {"level": level}
    if cls: attrs["className"] = cls
    return b("heading", attrs, f'<h{level} class="wp-block-heading{(" " + cls) if cls else ""}">{html}</h{level}>')

def columns(attrs, html):
    """Columns block: saves its wrapper div (with the align class)."""
    classes = ["wp-block-columns"]
    if attrs.get("className"):
        classes += attrs["className"].split()
    if attrs.get("align"):
        classes.append("align" + attrs["align"])
    open_tag = '<div class="%s">' % " ".join(classes)
    return b("columns", attrs, open_tag + "\n" + html + "\n</div>")

def column(attrs, html):
    classes = ["wp-block-column"]
    if attrs and attrs.get("className"):
        classes += attrs["className"].split()
    style = ""
    if attrs and attrs.get("width"):
        style = ' style="flex-basis:%s"' % attrs["width"]
    open_tag = '<div class="%s"%s>' % (" ".join(classes), style)
    return b("column", attrs, open_tag + "\n" + html + "\n</div>")

def buttons_wrap(attrs, link_html, url=""):
    """Buttons + Button blocks with their saved wrapper divs."""
    bclasses = ["wp-block-buttons"]
    if attrs and attrs.get("className"):
        bclasses += attrs["className"].split()
    if attrs and attrs.get("align"):
        bclasses.append("align" + attrs["align"])
    inner = ('<div class="wp-block-button">\n'
             + link_html + '\n</div>')
    return b("buttons", attrs,
             '<div class="%s">\n' % " ".join(bclasses)
             + b("button", None, inner) + "\n</div>")

# ------------------------------------------------------------------ folders
os.makedirs(os.path.join(NEW, "assets"), exist_ok=True)
os.makedirs(os.path.join(NEW, "parts"), exist_ok=True)
os.makedirs(os.path.join(NEW, "templates"), exist_ok=True)
for f in os.listdir(os.path.join(OLD, "assets")):
    shutil.copy2(os.path.join(OLD, "assets", f), os.path.join(NEW, "assets", f))

# ------------------------------------------------------------------ style.css (child header) + ccj.css (copy + overrides)
w(os.path.join(NEW, "style.css"), """/*
Theme Name: CCJ Site Blocks (child of Twenty Twenty-Five)
Theme URI: https://ccjsite.com/
Author: CCJ Information Technology
Description: Child of Twenty Twenty-Five. Your old design, rebuilt with standard blocks so you can edit everything in the block editor and the Site Editor.
Template: twentytwentyfive
Version: 1.0.0
License: GNU General Public License v2 or later
Text Domain: ccjsite-blocks
*/

/* All design styles live in assets/ccj.css (your original stylesheet,
   loaded by functions.php after the parent theme). */
""")

old_css = open(os.path.join(OLD, "style.css"), encoding="utf-8-sig").read()
# drop the old theme header comment block (first /* ... */)
end = old_css.find("*/")
old_css_body = old_css[end + 2:].lstrip("\n")

overrides = """
/* ===== ccjsite-blocks: block-theme adaptations ===== */
/* The sections are now block Groups/Paragraphs/Lists. These rules map the
   block output onto the original classes, so the design stays the same. */

body .entry-content, .wp-site-blocks { margin: 0; }
.wp-block-group { margin-top: 0; }
p.wp-block-paragraph { margin: 0; }
h2.wp-block-heading, h3.wp-block-heading, h4.wp-block-heading { margin: 0; }

.wp-block-template-part { margin: 0; }

/* header */
.site-header.wp-block-group { margin: 0; }
.utility p.wp-block-paragraph { margin: 0; }
.utility-inner.wp-block-group { display: flex; }
.bar-inner.wp-block-group { flex-wrap: nowrap; }
.brand.wp-block-group { gap: 10px; align-items: center; }
.brand .wp-block-site-logo img { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; }
.brand p.brand-name, .brand p.brand-sub { margin: 0; }
/* keep “Information Technology” on two clean lines; parent theme word-break split it mid-word */
.brand p.brand-sub { max-width: 116px; overflow-wrap: normal; }
.brand--footer .wp-block-site-logo img { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; }
.brand--footer p.brand-name { margin: 0; }

.nav.wp-block-navigation { flex: 1; }
.nav .wp-block-navigation__container { gap: 4px; justify-content: center; align-items: center; }
.nav .wp-block-navigation-item__content { padding: 10px; color: var(--ink); font-size: 14px; font-weight: 600; text-decoration: none; }
.nav .wp-block-navigation__responsive-container-open { display: none !important; }
.nav .wp-block-navigation__responsive-container { display: contents; }
.bar-actions.wp-block-group { flex: none; gap: 12px; align-items: center; }
.call.wp-block-group { padding-right: 14px; margin-right: 2px; border-right: 1px solid var(--line); gap: 0; }
.call p.call-label { margin: 0; }
.call p.call-value { margin: 0; }
.call p.call-value a { color: var(--ink); font-family: var(--font-display); font-size: 14px; font-weight: 700; letter-spacing: -0.01em; text-decoration: none; }
.call:hover p.call-value a { color: var(--accent-text); }
.ccj-toggles.wp-block-group { gap: 12px; align-items: center; margin: 0; }

/* hero */
.hero.wp-block-group { margin: 0; }

/* services cards are Groups now (click opens the modal; see script.js) */
.service-card.wp-block-group { margin: 0; }
.service-card .service-media.wp-block-group { margin: 0; }
/* photo surfaces are Image blocks now (group backgrounds never validate);
   the image fills the same surface, and hover still zooms it */
.service-card .service-media.wp-block-image { margin: 0; position: absolute; inset: 0; }
.service-card .service-media img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.8s cubic-bezier(0.2, 0.7, 0.2, 1), filter 0.5s ease; }
.service-card:hover .service-media img, .service-card:focus-visible .service-media img { transform: scale(1.06); }
.service-modal-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
.service-card p.service-num { margin: 0; }
.service-card p.service-name { margin: 0; }
.service-card p.service-cta { margin: 0; }
.service-desc { display: none; } /* popup text: hidden on the site, visible in the editor */
.service-card--end p.service-card--end-title, .service-card--end p.service-card--end-copy { margin: 0; }
.services-head.wp-block-group { display: flex; }
.services-viewport.wp-block-group { margin: 0; }
.services-track.wp-block-group { margin: 0; }
/* keep the sideways scrollbar visible so the row is discoverable */
.services-viewport { scrollbar-width: auto; }
.services-viewport::-webkit-scrollbar { display: block; }
.services-progress.wp-block-group { margin-top: 14px; }

/* buttons block -> original .btn look */
.wp-block-buttons { margin: 0; }
.btn-row .wp-block-button__link, .price .wp-block-button__link, .service-card--end .wp-block-button__link {
  display: inline-flex; align-items: center; justify-content: center; gap: 8px;
  min-height: 50px; padding: 14px 24px; border: 1px solid transparent; border-radius: var(--radius);
  font-family: var(--font-display); font-size: 14px; font-weight: 700; letter-spacing: 0.01em;
  text-decoration: none; cursor: pointer;
}
.btn-row .wp-block-button__link { background: var(--accent); color: var(--accent-ink); border-color: transparent; }
.btn-row .wp-block-button__link:hover { background: var(--accent-text); color: #ffffff; }
.price .wp-block-button__link { background: transparent; border-color: var(--line-strong); color: var(--ink); width: 100%; }
.price .wp-block-button__link:hover { background: var(--ink); border-color: var(--ink); color: var(--bg); }
.price--featured .wp-block-button__link { background: var(--accent); border-color: var(--accent); color: var(--accent-ink); }
.price--featured .wp-block-button__link:hover { background: var(--accent-text); border-color: var(--accent-text); color: #ffffff; }
.price .wp-block-buttons { margin-top: auto; }
.price .wp-block-button { width: 100%; }
.service-card--end .wp-block-button__link { background: #ffffff; color: #111417; border-color: transparent; }
.service-card--end .wp-block-button__link:hover { background: #111417; color: #ffffff; }
.service-card--end .wp-block-buttons { margin-top: 10px; }

/* about columns block -> original .split grid */
div.wp-block-columns.split { display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr); gap: clamp(32px, 5vw, 64px); align-items: center; }
div.wp-block-columns.split .wp-block-column { min-width: 0; }
.split-media.wp-block-column { overflow: hidden; border-radius: var(--radius); background: var(--surface); }
.split-media .wp-block-image { margin: 0; }
.split-media .wp-block-image img { width: 100%; aspect-ratio: 5 / 4; object-fit: cover; }
.how-steps.wp-block-list { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 28px; margin: 0; padding: 0; list-style: none; }
.how-steps li { list-style: none; }
.how-steps p { margin: 0; }
.how-steps .wp-block-heading { margin: 0 0 6px; }

/* videos */
.video-card.wp-block-group { margin: 0; }
.video-card p.video-title { margin: 0; }
.video-card p.video-title a { color: var(--ink); text-decoration: none; }
.video-card p.video-meta { margin: 0; }
.video-card p.video-meta a { color: inherit; text-decoration: none; }
.video-card p.video-duration { margin: 0; }
.video-card p.video-play { margin: 0; }
.video-thumb.wp-block-group { margin: 0; }
.video-thumb .wp-block-image { margin: 0; position: absolute; inset: 0; }
.video-thumb .wp-block-image img { width: 100%; height: 100%; object-fit: cover; }

/* team */
.person.wp-block-group { margin: 0; }
.person p.avatar { margin: 0; }
.person p { margin: 0; }

/* prices */
.price.wp-block-group { margin: 0; }
.price p.badge { margin: 0; }
.price p.price-kicker, .price p.amount, .price p.period { margin: 0; }
.price p.period { padding-bottom: 18px; margin-bottom: 18px; }
.price .tick-list.wp-block-list { margin: 0 0 24px; }

/* faq / legal details blocks */
.faq-list details.wp-block-details, .legal-grid details.wp-block-details { margin: 0; }
.faq-list .faq-answer.wp-block-group, .legal-grid .faq-answer.wp-block-group { margin: 0; }
.faq-answer p.wp-block-paragraph { margin: 0 0 12px; }

/* contact list (labels/values are paragraphs now) */
.contact-list.wp-block-group { display: grid; }
.contact-list .cl-label { margin: 0; color: var(--accent-bright); font-size: 11px; font-weight: 700; letter-spacing: 0.13em; text-transform: uppercase; }
.contact-list .cl-value { margin: 0; color: #ffffff; font-size: 16px; }
.contact-list .cl-value a { color: #ffffff; text-decoration: none; border-bottom: 1px solid rgba(255,255,255,0.35); padding-bottom: 2px; }
.contact-list .cl-value a:hover { color: var(--accent-bright); border-color: var(--accent); }
.contact-split.wp-block-group { display: grid; }
.contact-card.wp-block-group { margin: 0; }
.contact-copy p.intro-copy { margin-top: 18px; }

/* statement is a Cover block now; its photo has no dim overlay, and the
   .statement section style (dark band + gradient) stays on the parent */
.statement.wp-block-group { margin: 0; }
.wp-block-cover.statement, .statement.wp-block-group { margin: 0; }
.statement .wp-block-cover__image-background { opacity: 0.3; filter: saturate(0.55); }
.wp-block-cover__inner-container { width: 100%; }

/* footer */
.site-footer.wp-block-group { margin: 0; }
div.wp-block-columns.footer-grid { display: grid; grid-template-columns: 1.7fr 1fr 1fr 1fr; gap: 40px; padding-bottom: 56px; }
div.wp-block-columns.footer-grid .wp-block-column { min-width: 0; }
.footer-list.wp-block-list { display: grid; gap: 10px; margin: 0; padding: 0; list-style: none; font-size: 15px; line-height: 1.55; }
.footer-list li { list-style: none; }
.footer-list p { margin: 0; }
.footer-list a { color: var(--inverse-muted); text-decoration: none; }
.footer-list a:hover { color: #ffffff; }
.footer-nav .wp-block-navigation__container { display: grid; gap: 10px; margin: 0; padding: 0; list-style: none; font-size: 15px; line-height: 1.55; }
.footer-nav .wp-block-navigation-item__content { color: var(--inverse-muted); text-decoration: none; }
.footer-nav .wp-block-navigation-item__content:hover { color: #ffffff; }
/* header/footer menus are now plain list groups (editable links) */
.nav-list.wp-block-list, .footer-nav-list.wp-block-list { display: flex; flex-wrap: wrap; align-items: center; gap: 4px; margin: 0; padding: 0; list-style: none; }
.nav-list li { list-style: none; }
.nav-list a { position: relative; padding: 10px; color: var(--ink); font-size: 14px; font-weight: 600; text-decoration: none; transition: color 0.15s ease; }
.nav-list a:hover { color: var(--accent-text); }
.footer-nav-list.wp-block-list { display: grid; gap: 10px; }
.footer-nav-list li { list-style: none; }
.footer-nav-list a { color: var(--inverse-muted); text-decoration: none; }
.footer-nav-list a:hover { color: #ffffff; }
.footer-bottom.wp-block-group { display: flex; }
.footer-bottom p { margin: 0; }
.footer-desc.wp-block-paragraph { margin: 18px 0 0; }
h3.footer-heading.wp-block-heading { margin: 0 0 16px; }
.footer-brand-col .wp-block-group { gap: 10px; align-items: center; }

/* keep the design's spacing: the html prefix beats WordPress' block
   layout margin reset in the editor, and gives the same value on the
   live page */
html .eyebrow { margin: 0 0 14px; }
html .intro-copy { margin-top: 18px; }
html .text-link { margin-top: 22px; }
html .btn-row { margin-top: 28px; }
html .services-head { margin-bottom: 34px; }
html .tick-list { margin: 24px 0 0; }
html .how { margin-top: clamp(48px, 6vw, 80px); }
html .how-title { margin-bottom: 26px; }
html .video-grid { margin-top: 40px; }
html .team-grid { margin-top: 40px; }
html .price-grid { margin-top: 40px; }
html .contact-list { margin: 36px 0 0; }
html .legal-grid { margin-top: 36px; }
html .legal-note { margin-top: 26px; }

/* While the services row is pinned it must cover the page behind it. On a
   fast scroll the pin can start just before the hero video has left the
   screen; the section has no background of its own, so the video showed
   through. Give it a solid backdrop and lift it above the page content. */
html.services-is-pinned .services-h { background: var(--bg); z-index: 30; }
html.services-is-pinned .services-h::before {
  content: "";
  position: fixed;
  inset: 0;
  z-index: -1;
  background: var(--bg);
}

@media (max-width: 980px) {
  div.wp-block-columns.split { grid-template-columns: minmax(0, 1fr); }
  div.wp-block-columns.footer-grid { grid-template-columns: 1fr 1fr; gap: 36px; }
  .how-steps.wp-block-list { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; }
}
@media (max-width: 720px) {
  .how-steps.wp-block-list { grid-template-columns: minmax(0, 1fr); }
  div.wp-block-columns.footer-grid { grid-template-columns: minmax(0, 1fr); gap: 30px; }
}

/* floating chat button */
.ccj-chat { position: fixed; right: 20px; bottom: 20px; z-index: 60; display: inline-flex; align-items: center; gap: 8px; padding: 12px 16px; border-radius: 999px; background: #0084ff; color: #ffffff; font-family: var(--font-display); font-size: 14px; font-weight: 700; text-decoration: none; box-shadow: 0 8px 24px rgba(0,0,0,0.18); }
.ccj-chat:hover { background: #006fd6; }
.ccj-chat svg { display: block; }
@media (max-width: 520px) { .ccj-chat-label { display: none; } .ccj-chat { padding: 14px; } }
"""
w(os.path.join(NEW, "assets/ccj.css"), old_css_body + overrides)

# editor-only stylesheet: show the hidden helper texts while editing
w(os.path.join(NEW, "assets/ccj-editor.css"), """/* Editor only. These rules shape the editing canvas only; the live
   site is untouched.

   In the editor there is no data-mode attribute, so without this the
   canvas falls back to dark header/footer text on light bands. Force
   the light tokens in the editor so it matches the live light site,
   and stop the fixed header from covering content while editing. */
html { --bg:#ffffff; --bg-alt:#f6f7f9; --card:#ffffff; --surface:#f2f3f5; --surface-2:#eceef2; --ink:#12161c; --ink-2:#4a525e; --muted:#6a727e; --faint:#99a1af; --line:rgba(12,16,22,0.09); --accent:#d4202f; --accent-text:#b21a27; --inverse-bg:#0b0f14; --inverse-ink:#ffffff; --inverse-muted:#a2a9b4; color-scheme:light; }
body { color:var(--ink-2); }
.site-header { position:static !important; }
main { padding-top:0 !important; }
.site-header.is-scrolled .utility { max-height:none; opacity:1; }
/* reveal animations stay off while editing so nothing hides */
html.animate-on .reveal { opacity:1 !important; transform:none !important; }
/* helper texts that are hidden on the live site */
.service-desc { display:block !important; color:#8a919c; font-size:12px; border-top:1px dashed #c6ccd4; padding-top:4px; }
/* In the editor, show every card at once (no horizontal scroll) so the
   blocks stay clickable and easy to edit. */
.services-viewport { overflow: visible !important; }
.services-track { flex-wrap: wrap !important; gap: 12px !important; }
/* the editor makes every block position:relative; restore the absolute
   layout the cards use (number badge, card text, price badge, duration) */
.editor-styles-wrapper .service-num,
.editor-styles-wrapper .service-body,
.editor-styles-wrapper .video-duration,
.editor-styles-wrapper .badge { position:absolute !important; }
/* the raw HTML block holding the play circle is a positioned wrapper in
   the editor; let the circle centre on the thumbnail instead */
.editor-styles-wrapper .video-thumb .wp-block-html { position:static !important; }
/* the parent theme's base type loads after the theme CSS in the editor;
   put the site's own base type back (html prefix beats the theme rule,
   but stays weaker than the theme's class rules) */
html body { font-family:var(--font-body); font-size:17px; font-weight:300; line-height:1.64; }
html h1, html h2, html h3, html h4 { margin:0; color:var(--ink); font-family:var(--font-display); font-weight:700; line-height:1.2; letter-spacing:-0.02em; text-wrap:balance; }
html h2 { font-size:clamp(26px, 3.2vw, 40px); line-height:1.18; max-width:20ch; }
html h3 { font-size:22px; }
""")

# ------------------------------------------------------------------ script.js (copy + patches)
js = open(os.path.join(OLD, "script.js"), encoding="utf-8").read()

old_modal = """    var media = button.querySelector(".service-media");

    modalTitle.textContent = button.getAttribute("data-service") || "";
    modalDesc.textContent = button.getAttribute("data-desc") || "";

    if (modalMedia) {
      modalMedia.style.backgroundImage = media ? media.style.backgroundImage : "";
    }"""
new_modal = """    var media = button.querySelector(".service-media");
    var nameEl = button.querySelector(".service-name");
    var descEl = button.querySelector(".service-desc");

    modalTitle.textContent = nameEl ? nameEl.textContent.trim() : "";
    modalDesc.textContent = descEl ? descEl.textContent.trim() : "";

    if (modalMedia) {
      var mediaImg = media ? (media.tagName === "IMG" ? media : media.querySelector("img")) : null;
      modalMedia.innerHTML = mediaImg ? '<img src="' + mediaImg.src + '" alt="" />' : "";
    }"""
assert old_modal in js; js = js.replace(old_modal, new_modal)

old_bind = """  document.querySelectorAll(".service-card").forEach(function (card) {
    card.addEventListener("click", function (event) {
      if (window.__ccjServicesDragged) {
        event.preventDefault();
        event.stopPropagation();
        return;
      }
      openModal(card);
    });
  });"""
new_bind = """  document.querySelectorAll(".service-card").forEach(function (card) {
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
  });"""
assert old_bind in js; js = js.replace(old_bind, new_bind)

old_pin = """          onUpdate: function (self) {
            paintServicesProgress(self.progress);
            gsap.set(servicesTrack, { x: readX(self.progress) });
          },"""
new_pin = """          onToggle: function (self) {
            root.classList.toggle("services-is-pinned", self.isActive);
          },
          onUpdate: function (self) {
            paintServicesProgress(self.progress);
            gsap.set(servicesTrack, { x: readX(self.progress) });
          },"""
assert old_pin in js; js = js.replace(old_pin, new_pin)

old_pin_cleanup = """        servicesTrigger = null;
        root.classList.remove("services-pinned");"""
new_pin_cleanup = """        servicesTrigger = null;
        root.classList.remove("services-pinned");
        root.classList.remove("services-is-pinned");"""
assert old_pin_cleanup in js; js = js.replace(old_pin_cleanup, new_pin_cleanup)

w(os.path.join(NEW, "script.js"), js)

# ------------------------------------------------------------------ functions.php
w(os.path.join(NEW, "functions.php"), r"""<?php
/**
 * CCJ Site Blocks: child of Twenty Twenty-Five.
 *
 * The parent theme provides the block system (Site Editor, styles,
 * templates). This file only adds: your original stylesheet and
 * scripts (loaded after the parent, in the original order), the
 * pre-paint light/dark picker, and site logo support.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ccjb_setup() {
	add_theme_support( 'custom-logo', array( 'width' => 76, 'height' => 76, 'flex-width' => true, 'flex-height' => true ) );
}
add_action( 'after_setup_theme', 'ccjb_setup' );

function ccjb_editor_styles() {
	add_editor_style( get_stylesheet_directory_uri() . '/assets/ccj.css' );
	add_editor_style( get_stylesheet_directory_uri() . '/assets/ccj-editor.css' );
}
add_action( 'after_setup_theme', 'ccjb_editor_styles' );

function ccjb_enqueue_assets() {
	$uri = get_stylesheet_directory_uri();
	$dir = get_stylesheet_directory();

	wp_enqueue_style(
		'ccjb-style',
		$uri . '/assets/ccj.css',
		array( 'twentytwentyfive-style' ),
		file_exists( $dir . '/assets/ccj.css' ) ? filemtime( $dir . '/assets/ccj.css' ) : '1.0.0'
	);

	wp_enqueue_script(
		'ccjb-script',
		$uri . '/script.js',
		array(),
		file_exists( $dir . '/script.js' ) ? filemtime( $dir . '/script.js' ) : '1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ccjb_enqueue_assets' );

/** Pick the saved colour mode before first paint, so nothing flashes. */
function ccjb_prepaint_script() {
	?>
<script>
(function () {
	var mode = "light";
	try {
		var saved = window.localStorage.getItem("ccj-theme");
		if (saved === "dark" || saved === "light") { mode = saved; }
	} catch (e) {}
	document.documentElement.setAttribute("data-mode", mode);
	if (!window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
		document.documentElement.classList.add("animate-on");
	}
})();
</script>
	<?php
}
add_action( 'wp_head', 'ccjb_prepaint_script', 0 );

/** Fonts and social meta, same as before. */
function ccjb_head_extras() {
	$preview = get_stylesheet_directory_uri() . '/assets/preview.jpg';
	?>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet" />
<meta name="theme-color" content="#ffffff" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="ccjsite" />
<meta property="og:image" content="<?php echo esc_url( $preview ); ?>" />
<meta property="og:image:width" content="1200" />
<meta property="og:image:height" content="630" />
<meta property="og:image:alt" content="ccjsite — websites, video and marketing" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:image" content="<?php echo esc_url( $preview ); ?>" />
	<?php
}
add_action( 'wp_head', 'ccjb_head_extras', 1 );

/** Schema.org markup for the studio. */
function ccjb_schema() {
	$schema = array(
		'@context' => 'https://schema.org',
		'@type'    => 'ProfessionalService',
		'name'     => 'CCJ Information Technology',
		'url'      => home_url( '/' ),
		'email'    => 'hello@ccjsite.com',
		'areaServed' => 'Philippines',
		'description' => 'Websites, online stores, brand videos and SEO campaigns for small and growing businesses.',
	);
	printf( '<script type="application/ld+json">%s</script>' . "\n", wp_json_encode( $schema ) );
}
add_action( 'wp_head', 'ccjb_schema', 2 );

/** Site-wide editable values (Appearance > Customize). */
function ccjb_customize_register( $wp_customize ) {
	$fields = array(
		array( 'ccj_hero_video', 'Hero video ID (YouTube)', 'hero', 'VIDEO_ID', 'text' ),
		array( 'ccj_email', 'Email address', 'contact', 'hello@ccjsite.com', 'text' ),
		array( 'ccj_phone', 'Phone', 'contact', '', 'text' ),
		array( 'ccj_facebook', 'Facebook URL', 'contact', 'https://www.facebook.com/profile.php?id=61573673918257', 'text' ),
		array( 'ccj_hours', 'Hours', 'contact', 'Monday to Saturday, 9:00–18:00', 'text' ),
	);
	$wp_customize->add_section( 'ccjb_site', array( 'title' => 'Site details', 'priority' => 30 ) );
	foreach ( $fields as $f ) {
		list( $id, $label, $section, $default, $type ) = $f;
		$wp_customize->add_setting( $id, array( 'default' => $default, 'type' => 'theme_mod', 'transport' => 'refresh', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $id, array( 'label' => $label, 'section' => 'ccjb_site', 'type' => $type ) );
	}
}
add_action( 'customize_register', 'ccjb_customize_register' );

/** Expose the editable values to the front-end script. */
function ccjb_site_vars() {
	$vars = array(
		'heroVideo' => get_theme_mod( 'ccj_hero_video', 'VIDEO_ID' ),
		'email'     => get_theme_mod( 'ccj_email', 'hello@ccjsite.com' ),
		'facebook'  => get_theme_mod( 'ccj_facebook', 'https://www.facebook.com/profile.php?id=61573673918257' ),
		'hours'     => get_theme_mod( 'ccj_hours', 'Monday to Saturday, 9:00–18:00' ),
	);
	echo "<script>window.ccjb = " . wp_json_encode( $vars ) . ";</script>\n";
}
add_action( 'wp_head', 'ccjb_site_vars', 3 );

""")

# ------------------------------------------------------------------ theme.json (partial override, merges with parent)
w(os.path.join(NEW, "theme.json"), json.dumps({
    "$schema": "https://schemas.wp.org/wp/6.7/theme.json",
    "version": 3,
    "settings": {
        "appearanceTools": True,
        "layout": {"contentSize": "1150px", "wideSize": "1150px"},
        "color": {"defaultPalette": False, "palette": [
            {"slug": "base", "name": "Base (white)", "color": "#ffffff"},
            {"slug": "contrast", "name": "Contrast (ink)", "color": "#12161c"},
            {"slug": "accent", "name": "Accent (red)", "color": "#d4202f"},
            {"slug": "ink-2", "name": "Body text", "color": "#4a525e"},
            {"slug": "muted", "name": "Muted", "color": "#6a727e"},
            {"slug": "alt", "name": "Alt background", "color": "#f6f7f9"},
            {"slug": "surface", "name": "Surface", "color": "#f2f3f5"},
            {"slug": "inverse", "name": "Dark band", "color": "#0b0f14"},
        ]},
        "typography": {"fontFamilies": [
            {"fontFamily": "Montserrat, sans-serif", "slug": "display", "name": "Display (Montserrat)"},
            {"fontFamily": "'Source Sans 3', sans-serif", "slug": "body", "name": "Body (Source Sans)"},
        ]},
    },
    "styles": {
        "spacing": {"blockGap": "0px"},
        "elements": {"heading": {"typography": {"fontFamily": "var(--wp--preset--font-family--display)"}}},
    },
}, indent=1))

# ------------------------------------------------------------------ header template part
FB = "https://www.facebook.com/profile.php?id=61573673918257"
toggles = """<div class="ccj-toggles">
<button type="button" class="theme-toggle" id="themeToggle" aria-label="Switch to dark mode" title="Switch colour mode"><svg class="icon-sun" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4.2"></circle><path d="M12 2.4v2.2M12 19.4v2.2M2.4 12h2.2M19.4 12h2.2M5.2 5.2l1.6 1.6M17.2 17.2l1.6 1.6M18.8 5.2l-1.6 1.6M6.8 17.2l-1.6 1.6"></path></svg><svg class="icon-moon" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M20.6 14.6A8.6 8.6 0 0 1 9.4 3.4a1 1 0 0 0-1.2-1.2 10.6 10.6 0 1 0 13.6 13.6 1 1 0 0 0 1.2-1.2Z"></path></svg></button>
<button type="button" class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="nav" aria-label="Open menu"><span class="nav-toggle-bar"></span><span class="nav-toggle-bar"></span><span class="nav-toggle-bar"></span></button>
</div>"""

nav_items = "".join(
    b("list-item", None,
      f'<li><a href="{url}">{label}</a></li>')
    for label, url in [("Services", "#services"), ("About", "#about"), ("Videos", "#reels"),
                       ("Team", "#team"), ("Prices", "#pricing"), ("Blog", "/blog/"), ("FAQ", "#faq"), ("Contact", "#contact")]
)

header_html = "\n".join([
    b("html", None, '<div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>'),
    para('<a href="#main">Skip to content</a>', "skip-link"),
    group({"align": "full", "className": "site-header", "layout": {"type": "default"}}, "\n".join([
        group({"className": "utility", "layout": {"type": "default"}}, "\n".join([
            group({"className": "container utility-inner", "layout": {"type": "flex", "flexWrap": "wrap", "justifyContent": "space-between"}}, "\n".join([
                group({"className": "utility-left", "layout": {"type": "flex", "flexWrap": "nowrap"}}, "\n".join([
                    para('<a href="mailto:hello@ccjsite.com">hello@ccjsite.com</a>', "utility-item"),
                    para("Philippines &middot; Mon&ndash;Sat, 9:00&ndash;18:00", "utility-item"),
                ])),
                group({"className": "utility-right", "layout": {"type": "flex", "flexWrap": "nowrap"}}, "\n".join([
                    para(f'<a href="{FB}" target="_blank" rel="noopener noreferrer">Facebook</a>'),
                    para('<a href="#contact">Start a project</a>'),
                ])),
            ])),
        ])),
        group({"className": "bar", "layout": {"type": "default"}}, "\n".join([
            group({"className": "container bar-inner", "layout": {"type": "flex", "flexWrap": "nowrap", "justifyContent": "space-between"}}, "\n".join([
                group({"className": "brand", "layout": {"type": "flex", "flexWrap": "nowrap"}}, "\n".join([
                    b("site-logo", {"width": 38}),
                    para("ccj<em>site</em>", "brand-name"),
                    para("Information Technology", "brand-sub"),
                ])),
                group({"anchor": "nav", "className": "nav", "layout": {"type": "default"}},
                      b("list", {"className": "nav-list", "layout": {"type": "flex", "flexWrap": "nowrap"}},
                        f'<ul class="wp-block-list nav-list">{nav_items}</ul>')),
                group({"className": "bar-actions", "layout": {"type": "flex", "flexWrap": "nowrap"}}, "\n".join([
                    group({"className": "call", "layout": {"type": "default"}}, "\n".join([
                        para("Email us", "call-label"),
                        para('<a href="mailto:hello@ccjsite.com">hello@ccjsite.com</a>', "call-value"),
                    ])),
                    b("html", None, toggles),
                ])),
            ])),
        ])),
    ])),
])
w(os.path.join(NEW, "parts/header.html"), header_html + "\n")

# ------------------------------------------------------------------ footer template part
modal = """<div class="service-modal" id="serviceModal" aria-hidden="true">
<div class="service-modal-overlay" id="serviceOverlay"></div>
<div class="service-modal-panel" role="dialog" aria-modal="true" aria-labelledby="serviceModalTitle" tabindex="-1" id="serviceContent">
<button type="button" class="service-modal-close" id="serviceClose" aria-label="Close"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M18.3 5.7 12 12l6.3 6.3-1.4 1.4L10.6 13.4 4.3 19.7 2.9 18.3 9.2 12 2.9 5.7 4.3 4.3l6.3 6.3 6.3 6.3-6.3z"/></svg></button>
<div class="service-modal-media"></div>
<div class="service-modal-body">
<p class="eyebrow">Service</p>
<h3 id="serviceModalTitle"></h3>
<p class="service-modal-desc"></p>
<a href="#contact" class="btn btn-primary" id="serviceModalCta">Start a project <span class="btn-arrow" aria-hidden="true">&rarr;</span></a>
</div>
</div>
</div>"""

def list_block(items, cls=None):
    attrs = {}
    if cls: attrs["className"] = cls
    lis = "".join(b("list-item", None, f"<li>{i}</li>") for i in items)
    clsattr = f' class="wp-block-list{(" " + cls) if cls else ""}"'
    return b("list", attrs if attrs else None, f"<ul{clsattr}>{lis}</ul>")

def button_link(text, url="#contact"):
    return buttons_wrap({"layout": {"type": "flex"}},
                        f'<a class="wp-block-button__link wp-element-button" href="{url}">{text}</a>')

footer_nav = "".join(
    b("list-item", None, f'<li><a href="{u}">{l}</a></li>')
    for l, u in [("About", "#about"), ("Videos", "#reels"), ("Team", "#team"), ("Blog", "/blog/"), ("FAQ", "#faq"), ("Privacy &amp; terms", "#legal")]
)

chat_btn = """<a class="ccj-chat" href="https://m.me/61573673918257" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on Messenger">
<svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="M12 2C6.48 2 2 6.14 2 11.26c0 2.93 1.45 5.54 3.73 7.27V22l3.4-1.87c.92.26 1.9.4 2.87.4 5.52 0 10-4.14 10-9.27S17.52 2 12 2zm1.1 12.46-2.55-2.73-4.98 2.73 5.48-5.83 2.62 2.73 4.9-2.73-5.47 5.83z"/></svg>
<span class="ccj-chat-label">Chat</span>
</a>"""

footer_html = "\n".join([
    b("html", None, modal),
    b("html", None, chat_btn),
    group({"align": "full", "className": "site-footer", "layout": {"type": "default"}}, "\n".join([
                group({"align": "wide", "className": "container", "layout": {"type": "default"}}, "\n".join([
            columns({"className": "footer-grid"}, "\n".join([
                column(None, "\n".join([
                    group({"className": "brand brand--footer", "layout": {"type": "flex", "flexWrap": "nowrap"}}, "\n".join([
                        b("site-logo", {"width": 38}),
                        para("ccj<em>site</em>", "brand-name"),
                    ])),
                    para("CCJ Information Technology builds websites, online stores, brand films and search campaigns for small and growing businesses in the Philippines.", "footer-desc"),
                ])),
                column(None, "\n".join([
                    heading("Contact", 3, "footer-heading"),
                    list_block([
                        '<a href="mailto:hello@ccjsite.com">hello@ccjsite.com</a>',
                        "Monday to Saturday, 9:00&ndash;18:00",
                        f'<a href="{FB}" target="_blank" rel="noopener noreferrer">Facebook page</a>',
                    ], "footer-list"),
                ])),
                column(None, "\n".join([
                    heading("Services", 3, "footer-heading"),
                    list_block([
                        '<a href="#services">Website development</a>',
                        '<a href="#services">Online stores</a>',
                        '<a href="#services">Video &amp; motion</a>',
                        '<a href="#services">SEO &amp; marketing</a>',
                        '<a href="#pricing">Packages</a>',
                    ], "footer-list"),
                ])),
                column(None, "\n".join([
                    heading("Company", 3, "footer-heading"),
                    b("list", {"className": "footer-list"},
                      f'<ul class="wp-block-list footer-list">{footer_nav}</ul>'),
                ])),
            ])),
            group({"align": "wide", "className": "container footer-bottom", "layout": {"type": "flex", "flexWrap": "wrap", "justifyContent": "space-between"}}, "\n".join([
                para("&copy; 2026 CCJ Information Technology. All rights reserved."),
                para("Built and maintained in the Philippines.", "footer-note"),
            ])),
        ])),
    ])),
])
w(os.path.join(NEW, "parts/footer.html"), footer_html + "\n")
tpl_main = """<!-- wp:template-part {"slug":"header"} /-->

<!-- wp:group {"tagName":"main","layout":{"type":"default"}} -->
<main class="wp-block-group">
<!-- wp:post-content {"layout":{"type":"default"}} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer"} /-->
"""
for name in ["page.html", "single.html", "404.html"]:
    w(os.path.join(NEW, "templates", name), tpl_main)

tpl_blog = """<!-- wp:template-part {"slug":"header"} /-->

<!-- wp:group {"tagName":"main","layout":{"type":"default"}} -->
<main class="wp-block-group">
<!-- wp:group {"className":"container","layout":{"type":"default"}} -->
<div class="wp-block-group container" style="padding:48px 0">
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Blog</h1>
<!-- /wp:heading -->
<!-- wp:query {"queryId":0,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"displayLayout":{"type":"list"}} -->
<div class="wp-block-query">
<!-- wp:post-template -->
<!-- wp:group {"className":"blog-post","layout":{"type":"default"}} -->
<div class="wp-block-group blog-post" style="margin-bottom:32px">
<!-- wp:post-title {"level":2,"isLink":true} /-->
<!-- wp:post-date {"format":"F j, Y"} /-->
<!-- wp:post-excerpt {"moreText":"Read more"} /-->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p class="wp-block-paragraph">No posts yet. Check back soon.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
</div>
<!-- /wp:query -->
</div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer"} /-->
"""
w(os.path.join(NEW, "templates", "index.html"), tpl_blog)

# ------------------------------------------------------------------ front page block content
SERVICES = [
    ("Website Development", "Fast, mobile-friendly business websites built to your brand, with clean code you can hand to any developer later.", "service-web.jpg"),
    ("E-Commerce Solutions", "Online stores with secure payments, simple order tracking and a checkout that works on a phone.", "service-ecommerce.jpg"),
    ("SEO &amp; Marketing", "Search setup and campaigns that bring in real enquiries, with a monthly report you can actually read.", "service-seo.jpg"),
    ("Video Editing &amp; Motion", "Commercial edits, reels and motion graphics cut for social media, delivered in the formats each platform wants.", "service-video.jpg"),
    ("Brand Trailers", "Short cinematic trailers for product launches and openings, scripted, shot and graded as one piece.", "service-trailer.jpg"),
    ("Canva Design", "Social graphics and editable brand templates your team can reuse without waiting on a designer.", "service-canva.jpg"),
    ("Hosting &amp; Maintenance", "Cloud hosting, SSL, backups and security updates, monitored so problems are fixed before you notice them.", "service-hosting.jpg"),
    ("Strategy Consultation", "A clear plan for your website, media and marketing spend, with priorities in order and a budget attached.", "service-strategy.jpg"),
]
VIDEOS = [("Product launch reel", "4:32", "service-video.jpg"), ("Social ad edit", "6:45", "service-trailer.jpg"),
          ("Store opening trailer", "4:36", "preview.jpg"), ("Spring promo pack", "6:20", "service-canva.jpg")]
MEMBERS = [("C. J. Cruz", "Founder &amp; Web Architect", "CJ"), ("Mika Santos", "Lead Developer, Web &amp; Hosting", "MS"),
           ("Rafael Mendoza", "Creative &amp; Motion Director", "RM"), ("Elena Reyes", "SEO &amp; Growth Strategist", "ER"),
           ("Liam Tan", "Storefront &amp; Cloud Engineer", "LT"), ("Noah Bautista", "Video Editor", "NB"),
           ("Chloe Villanueva", "Graphic Designer, Client Care", "CV")]
PRICES = [
    ("Starter", "One-time build", "&#8369;14,900", "$290", "5&ndash;7 days",
     ["Responsive business website", "10 editable Canva templates", "Basic SEO and SSL setup"], "Choose Starter", "", False),
    ("Business Pro", "Complete launch", "&#8369;34,900", "$650", "2&ndash;3 weeks",
     ["Custom website or online store", "Brand trailer or motion edit", "SEO and marketing setup", "Managed hosting and support"], "Choose Business Pro", "Best value", True),
    ("Growth &amp; Care", "Monthly care", "&#8369;18,500", "$350", "Per month, cancel anytime",
     ["Hosting, backups and updates", "Monthly video edits and Canva assets", "SEO report and strategy call"], "Choose Care Plan", "", False),
]
FAQS = [
    ("Can I bundle a website with video and design?", "Yes, and most clients do. Business Pro exists for exactly that: the site, the trailer and the social graphics launch together, with one person accountable for the whole thing."),
    ("Do you handle domain, SSL and hosting?", "Yes. We set up the domain, SSL and backups, and monitor the site after launch. You keep ownership of the domain and the account, so nothing is locked to us."),
    ("How do I book a consultation?", "Send the form below or message us on Facebook. We reply within one business day with a time, and the first call is free."),
    ("How long does a project take?", "A Starter site is usually live in five to seven days. Business Pro runs two to three weeks, depending on how quickly we get your photos, copy and brand files."),
    ("What do you need from me to start?", "Your logo, any photos you already have, and a rough idea of the pages you want. If something is missing we write the copy and source the images, quoted up front."),
]
LEGALS = [
    ("Privacy Policy", "We collect only your name, email, phone number and the files you send. We use them to answer you and build your website. We do not sell your data. Ask us to correct or delete your details at any time."),
    ("Terms of Service", "A quote is valid for 30 days. A 50% deposit starts the work. The balance is due before launch. You own your domain and your website after full payment."),
    ("Refunds and Cancellation", "Cancel before work starts and get your deposit back in full. After that we keep the cost of the hours already spent. Care plans stop at the end of the paid month."),
    ("Company Details", "CCJ Information Technology, web, video and marketing studio. Based in the Philippines. Email hello@ccjsite.com for invoices or legal requests."),
]
STEPS = [
    ("01", "Talk", "We review your goals, market and budget, then say what we would spend it on."),
    ("02", "Design", "We plan the layout, graphics and video scripts, and show you the direction first."),
    ("03", "Build", "We code the site, add payments and test it on real phones before it goes anywhere."),
    ("04", "Launch", "We publish, monitor and support the site, with backups and updates handled for you."),
]

def bg_group(url, cls, extra_attrs=None, inner=""):
    # NOTE: group background-image styles are never valid content; WordPress
    # renders them from attrs and rewrites the served HTML, so the editor
    # flags them invalid. Use img_block() instead for photo surfaces.
    attrs = {"className": cls, "style": {"background": {"backgroundImage": {"url": url, "id": 0, "source": "file"}, "backgroundSize": "cover"}}}
    if extra_attrs: attrs.update(extra_attrs)
    divstyle = f' style="background-image:url({url});background-size:cover"'
    return b("group", attrs, f'<div class="wp-block-group {cls}"{divstyle}>{inner}</div>')

def img_block(url, ratio, alt="", cls=None):
    """core/image saved exactly as the editor saves it (see the parent
    theme's services block pattern). The editor puts className after
    size-full, with NO inline style on the figure; any other order is
    flagged invalid."""
    attrs = {"aspectRatio": ratio, "scale": "cover", "sizeSlug": "full", "linkDestination": "none"}
    if cls: attrs["className"] = cls
    clsattr = f" {cls}" if cls else ""
    return b("image", attrs,
             f'<figure class="wp-block-image size-full{clsattr}">'
             f'<img src="{url}" alt="{esc_attr(alt)}" style="aspect-ratio:{ratio};object-fit:cover"/></figure>')

def cover_block(url, alt, inner, dim=0, cls=None):
    """core/cover saved exactly as the editor saves it (see the parent
    theme's banner pattern). The editor emits img BEFORE the background
    span, dimension styles on the img, and NO padding/min-height when
    none is set. Any other order is flagged invalid."""
    attrs = {"url": url, "id": 0, "dimRatio": dim}
    if alt: attrs["alt"] = alt
    if cls: attrs["className"] = cls
    dimcls = " has-background-dim has-background-dim-0" if dim == 0 else f" has-background-dim has-background-dim-{dim}"
    clsattr = f" {cls}" if cls else ""
    return b("cover", attrs,
             f'<div class="wp-block-cover{clsattr}">'
             f'<img class="wp-block-cover__image-background" alt="{esc_attr(alt)}" src="{url}" data-object-fit="cover"/>'
             f'<span aria-hidden="true" class="wp-block-cover__background{dimcls}"></span>'
             f'<div class="wp-block-cover__inner-container">\n{inner}\n</div></div>')

# hero (interactive video frame stays one HTML block; edit its code to set the video id)
hero_html = """<section class="hero" id="top">
<div class="hero-wrap">
<figure class="yt-player" id="heroPlayer" data-video-id="VIDEO_ID">
<div class="yt-screen" id="heroScreen">
<img class="yt-thumb" src="https://i.ytimg.com/vi/VIDEO_ID/maxresdefault.jpg" alt="" onerror="this.classList.add('yt-thumb-hide');" />
<div class="yt-topbar">
<span class="yt-brand" aria-hidden="true"><span class="yt-brand-icon"></span>YouTube</span>
<span class="yt-topbar-title">CCJ Information Technology — showreel</span>
<span class="yt-topbar-actions" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M14 9V6.5a1 1 0 0 1 1.7-.7l5.6 5.5a1 1 0 0 1 0 1.4l-5.6 5.5A1 1 0 0 1 14 17.5V15h-1.5A6.5 6.5 0 0 0 6 21.5a1 1 0 0 1-1.9-.4A9.4 9.4 0 0 1 12.6 9H14Z" /></svg><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><circle cx="12" cy="5" r="1.8" /><circle cx="12" cy="12" r="1.8" /><circle cx="12" cy="19" r="1.8" /></svg></span>
</div>
<span class="yt-duration" aria-hidden="true">3:42</span>
<button type="button" class="yt-play" id="heroPlay" aria-label="Play the CCJ Information Technology showreel"><span class="yt-play-tri" aria-hidden="true"></span></button>
<div class="yt-controls" aria-hidden="true">
<span class="yt-progress"><span class="yt-progress-fill"></span></span>
<span class="yt-controls-row">
<span class="yt-ctrl-play"></span>
<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M3 9v6h4l5 4.5v-15L7 9H3Zm13.2 3a4.6 4.6 0 0 0-2.4-4.1v8.2A4.6 4.6 0 0 0 16.2 12Z" /></svg>
<span class="yt-timecode">0:00 / 3:42</span>
<span class="yt-spacer"></span>
<span class="yt-ctrl-cc">CC</span>
<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M19.14 12.94c.04-.31.06-.63.06-.94s-.02-.63-.06-.94l2.03-1.58a.5.5 0 0 0 .12-.64l-1.92-3.32a.5.5 0 0 0-.61-.22l-2.39.96a7.06 7.06 0 0 0-1.62.94l2.03 1.58.36 2.54a.5.5 0 0 0 1.62-.94l2.39.96c.5.39 1.04.7 1.62.94l.36 2.54c.04.24.25.42.5.42h3.8c.25 0 .46-.18.5-.42l1.92-3.32a.5.5 0 0 0-.12-.64l-2.03-1.58v-2.53l2.03-1.58a.5.5 0 0 0 .12-.64l-1.92-3.32a.5.5 0 0 0-.5-.42h-3.8a.5.5 0 0 0-.5.42l-1.92 3.32A.5.5 0 0 0 12.6 9H14Z" /></svg>
<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M7 14H5v5h5v-2H7v-3Zm-2-4h2V7h3V5H5v5Zm12 7h-3v2h5v-5h-2v3Zm-3-12v2h3v3h2V5h-5Z" /></svg>
</span>
</div>
</div>
</figure>
</div>
</section>"""

# services
cards = []
for i, (title, desc, img) in enumerate(SERVICES, 1):
    cards.append(group({"className": "service-card reveal", "layout": {"type": "default"}}, "\n".join([
        img_block(f"{T}/assets/{img}", "3/4.1", "", "service-media"),
        para(f"{i:02d}", "service-num"),
        group({"className": "service-body", "layout": {"type": "default"}}, "\n".join([
            para(title, "service-name"),
            para("Details &rarr;", "service-cta"),
            para(desc, "service-desc"),
        ])),
    ])))
cards.append(group({"className": "service-card service-card--end", "layout": {"type": "default"}}, "\n".join([
    group({"className": "service-card--end-body", "layout": {"type": "default"}}, "\n".join([
        para("Not sure where to start?", "service-card--end-title"),
        para("Tell us the goal. We will send a plan and a quote.", "service-card--end-copy"),
        button_link("Start a project &rarr;", "#contact"),
    ])),
])))

services_section = group({"anchor": "services", "className": "section services-h", "layout": {"type": "default"}}, "\n".join([
    group({"anchor": "servicesPin", "layout": {"type": "default"}}, "\n".join([
        group({"className": "container services-head reveal", "layout": {"type": "flex", "flexWrap": "wrap", "justifyContent": "space-between"}}, "\n".join([
            group({"className": "services-head-main", "layout": {"type": "default"}}, "\n".join([
                para("What we do", "eyebrow eyebrow--red"),
                heading("Eight services, one team behind them", 2),
                para("Pick a single service or bundle several. We quote per project, so you know the number before anything starts. Open a card for the details.", "intro-copy"),
            ])),
            para('Scroll <span class="services-hint-arrow">&rarr;</span>', "services-hint"),
        ])),
        group({"anchor": "servicesViewport", "className": "services-viewport", "layout": {"type": "default"}}, "\n".join([
            group({"anchor": "servicesTrack", "className": "services-track", "layout": {"type": "default"}}, "\n".join(cards)),
        ])),
        group({"className": "container services-progress", "layout": {"type": "default"}}, b("html", None, '<span class="services-progress-bar" id="servicesProgressBar"></span>')),
    ])),
]))

# statement
statement = cover_block(f"{T}/assets/hero.jpg", "", group({"className": "container statement-inner reveal", "layout": {"type": "default"}},
          heading('Engineering and creative work under one roof, so nothing gets <span class="accent-word">lost between vendors.</span>', 2)), cls="statement")

# about
steps_lis = "".join(b("list-item", {"className": "reveal"}, "\n".join([
    f"<li>",
    para(num, "step-num"),
    heading(title, 4),
    para(text),
    "</li>",
])) for num, title, text in STEPS)
steps_block = b("list", {"className": "how-steps", "ordered": True}, f'<ol class="wp-block-list how-steps">{steps_lis}</ol>')

about = group({"anchor": "about", "className": "section section-alt", "layout": {"type": "default"}},
    group({"className": "container", "layout": {"type": "default"}}, "\n".join([
        columns({"className": "split"}, "\n".join([
            column({"className": "split-media"}, img_block(f"{T}/assets/hero.jpg", "5/4", "The CCJ Information Technology studio at work")),
            column({"className": "split-copy"}, "\n".join([
                para("About us", "eyebrow"),
                heading("One team from the first sketch to launch day", 2),
                para("ccjsite is the trading name of CCJ Information Technology. We handle the technical side of your website and the creative side of your brand, so you do not have to hire three separate teams and introduce them to each other.", "intro-copy"),
                list_block(["Clean, maintainable code", "Design that matches your brand", "Search setup from day one", "Hosting and support after launch"], "tick-list"),
                buttons_wrap({"className": "btn-row", "layout": {"type": "flex"}},
                             '<a class="wp-block-button__link wp-element-button" href="#contact">Start a project <span aria-hidden="true">&rarr;</span></a>'),
            ])),
        ])),
        group({"className": "how", "layout": {"type": "default"}}, "\n".join([
            heading("How we work", 3, "how-title"),
            steps_block,
        ])),
    ])))

def intro(eyebrow, title, copy, center=True):
    cls = "section-intro section-intro--center reveal" if center else "section-intro reveal"
    inner = [para(eyebrow, "eyebrow"), heading(title, 2)]
    # no empty paragraph when a section has no intro copy (it would show
    # the editor's empty-block placeholder on the canvas)
    if copy:
        inner.append(para(copy, "intro-copy"))
    return group({"className": cls, "layout": {"type": "default"}}, "\n".join(inner))

# videos
video_cards = []
for title, dur, img in VIDEOS:
    video_cards.append(group({"className": "video-card reveal", "layout": {"type": "default"}}, "\n".join([
        group({"className": "video-thumb", "layout": {"type": "default"}}, "\n".join([
            img_block(f"{T}/assets/{img}", "16/10", ""),
            # play button: raw HTML so the editor shows the circle, not an
            # empty paragraph with the "Type / to choose a block" placeholder
            b("html", None, '<span class="video-play" aria-hidden="true"></span>'), para(dur, "video-duration"),
        ])),
        group({"className": "video-body", "layout": {"type": "default"}}, "\n".join([
            para(f'<a href="{FB}" target="_blank" rel="noopener noreferrer">{title}</a>', "video-title"),
            para(f'<a href="{FB}" target="_blank" rel="noopener noreferrer">Watch on Facebook &rarr;</a>', "video-meta"),
        ])),
    ])))
videos_section = group({"anchor": "reels", "className": "section", "layout": {"type": "default"}},
    group({"className": "container", "layout": {"type": "default"}}, "\n".join([
        intro("Showreel", "Video work that holds attention", "Short previews of recent edits. The full cuts live on our Facebook page."),
        group({"className": "video-grid", "layout": {"type": "default"}}, "\n".join(video_cards)),
    ])))

# team
team_cards = []
for name, role, initials in MEMBERS:
    team_cards.append(group({"className": "person reveal", "layout": {"type": "flex", "flexWrap": "nowrap"}}, "\n".join([
        para(initials, "avatar"),
        group({"className": "person-body", "layout": {"type": "default"}}, "\n".join([heading(name, 3), para(role)])),
    ])))
team_section = group({"anchor": "team", "className": "section section-alt", "layout": {"type": "default"}},
    group({"className": "container", "layout": {"type": "default"}}, "\n".join([
        intro("The team", "The people on your project", "A small studio on purpose. You talk to the person doing the work, not to an account manager."),
        group({"className": "team-grid", "layout": {"type": "default"}}, "\n".join(team_cards)),
    ])))

# prices
price_cards = []
for name, kicker, php, usd, period, feats, btn, badge, featured in PRICES:
    cls = "price price--featured reveal" if featured else "price reveal"
    inner = []
    if badge: inner.append(para(badge, "badge"))
    inner += [
        para(kicker, "price-kicker"),
        heading(name, 3),
        para(usd, "amount"),
        para(period, "period"),
        list_block(feats, "tick-list"),
        button_link(btn, "#contact"),
    ]
    price_cards.append(group({"className": cls, "layout": {"type": "default"}}, "\n".join(inner)))

pricing = group({"anchor": "pricing", "className": "section", "layout": {"type": "default"}},
    group({"className": "container", "layout": {"type": "default"}}, "\n".join([
        group({"className": "section-intro section-intro--row reveal", "layout": {"type": "flex", "flexWrap": "wrap", "justifyContent": "space-between"}}, "\n".join([
            group({"layout": {"type": "default"}}, "\n".join([
                para("Packages", "eyebrow"),
                heading("Fixed prices. No hidden fees.", 2),
                para("Three ways in. Every package includes the design, the build and the handover.", "intro-copy"),
            ])),
        ])),
        group({"className": "price-grid", "layout": {"type": "default"}}, "\n".join(price_cards)),
    ])))

# faq
def details_block(summary, answer, cls=None, open_first=False):
    attrs = {"summary": summary}
    if cls: attrs["className"] = cls
    if open_first: attrs["showContent"] = True
    openattr = " open" if open_first else ""
    html = (f'<details class="wp-block-details{(" " + cls) if cls else ""}"{openattr}><summary>{summary}</summary>\n'
            + group({"className": "faq-answer", "layout": {"type": "default"}}, para(answer))
            + "\n</details>")
    return b("details", attrs, html)

faq_items = [details_block(q, a, open_first=(i == 0)) for i, (q, a) in enumerate(FAQS)]
faq_section = group({"anchor": "faq", "className": "section section-alt", "layout": {"type": "default"}},
    group({"className": "container faq-split", "layout": {"type": "default"}}, "\n".join([
        group({"className": "faq-aside reveal", "layout": {"type": "default"}}, "\n".join([
            para("Questions", "eyebrow"),
            heading("Questions before you commit", 2),
            para("If your question is missing, message us and a real person answers, usually within one business day.", "intro-copy"),
            para(f'<a href="{FB}" target="_blank" rel="noopener noreferrer">Ask on Facebook &rarr;</a>', "text-link"),
        ])),
        group({"className": "faq-list reveal", "layout": {"type": "default"}},
              para("Quick answers", "faq-list-label") + "\n" + "\n".join(faq_items)),
    ])))

# contact
def cl_item(label, value_html):
    return group({"layout": {"type": "default"}}, para(label, "cl-label") + "\n" + para(value_html, "cl-value"))

form_html = """<form class="form" id="contactForm" action="mailto:hello@ccjsite.com" method="post" enctype="text/plain">
<p class="form-kicker">Project enquiry</p>
<h3 class="form-title">Ask for a quote</h3>
<div class="form-row">
<div class="field"><label for="name">Your name</label><input id="name" name="name" type="text" autocomplete="name" placeholder="Juan dela Cruz" required /></div>
<div class="field"><label for="phone">Phone <span class="field-optional">(optional)</span></label><input id="phone" name="phone" type="tel" autocomplete="tel" placeholder="09xx xxx xxxx" /></div>
</div>
<div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="email" placeholder="you@company.com" required /></div>
<div class="field"><label for="service">Service</label><select id="service" name="service">
<option>Website Development</option><option>E-Commerce Solutions</option><option>SEO &amp; Marketing</option><option>Video Editing &amp; Motion</option><option>Brand Trailers</option><option>Canva Design</option><option>Hosting &amp; Maintenance</option><option>Strategy Consultation</option><option>Not sure yet</option>
</select></div>
<div class="field"><label for="message">What are you building?</label><textarea id="message" name="message" rows="4" placeholder="A five-page site for a restaurant, plus a launch video." required></textarea></div>
<button type="submit" class="btn btn-primary btn-wide">Send request <span class="btn-arrow" aria-hidden="true">&rarr;</span></button>
<p class="form-note" id="formNote">This opens your email app with the message ready to send.</p>
</form>"""

contact = group({"anchor": "contact", "className": "contact", "layout": {"type": "default"}},
    group({"className": "container contact-split", "layout": {"type": "default"}}, "\n".join([
        group({"className": "contact-copy reveal", "layout": {"type": "default"}}, "\n".join([
            para("Start here", "eyebrow eyebrow--red"),
            heading('Tell us the project, we will <span class="accent-word">send a plan</span>', 2),
            para("We take a small number of projects each month, so early bookings start first. Send the form and you get a quote, a timeline and the first step, usually within one business day.", "intro-copy"),
            group({"className": "contact-list", "layout": {"type": "default"}}, "\n".join([
                cl_item("Email", '<a href="mailto:hello@ccjsite.com">hello@ccjsite.com</a>'),
                cl_item("Facebook", f'<a href="{FB}" target="_blank" rel="noopener noreferrer">CCJ Information Technology</a>'),
                cl_item("Hours", "Monday to Saturday, 9:00&ndash;18:00"),
                cl_item("Response", "Within one business day"),
            ])),
        ])),
        group({"className": "contact-card reveal", "layout": {"type": "default"}}, b("html", None, form_html)),
    ])))

# legal
legal_items = [details_block(t, body, cls="reveal") for t, body in LEGALS]
legal_section = group({"anchor": "legal", "className": "section section-alt section-legal", "layout": {"type": "default"}},
    group({"className": "container", "layout": {"type": "default"}}, "\n".join([
        intro("Legal", "The small print", ""),
        group({"className": "legal-grid", "layout": {"type": "default"}}, "\n".join(legal_items)),
        para("Last updated: December 2026.", "legal-note"),
    ])))

page_content = "\n\n".join([
    b("html", None, hero_html),
    services_section,
    statement,
    about,
    videos_section,
    team_section,
    pricing,
    faq_section,
    contact,
    legal_section,
]) + "\n"
w(os.path.join(NEW, "page-content.html"), page_content)

# front-page.html holds the home content directly (not a post-content
# placeholder) so the Site Editor shows the real design, block for block,
# and edits made there go straight to the live front page.
w(os.path.join(NEW, "templates/front-page.html"),
  tpl_main.replace('<!-- wp:post-content {"layout":{"type":"default"}} /-->',
                   page_content.replace(T, THEME_URI)))

# screenshot: reuse parent's so the theme looks right in Appearance > Themes
shutil.copy2(os.path.join(ROOT, "wordpress/wp-content/themes/twentytwentyfive/screenshot.png"),
             os.path.join(NEW, "screenshot.png"))
print("done")
