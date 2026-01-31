# Cannabis Warehouse Australia — Landing Page Recovery Progress

**Project folder:** `/Users/dimagouralnikmacpr/Documents/cwa-landing`
**Source reference (Wayback capture):** https://web.archive.org/web/20250811081038/https://cannabiswarehouse.com.au/

## Goals (from brief)
- Modern, responsive design
- Clear call-to-action (CTA) sections
- Contact form
- Mobile-friendly layout

## High-level approach
- Start with a **single-page static site** (fastest, easiest to deploy)
- Use a small **design system** (CSS variables + reusable classes)
- Keep copy aligned to the archived site (recovery parity first)
- Use **Netlify-compatible form markup** by default (works without backend). We can swap later.

---

## Phase 1 — Foundation (core structure + design system)
**Status:** ✅ Complete (v1)

### Tasks
- [x] Create project folder + structure
- [x] Create `index.html` with section structure
- [x] Create `css/styles.css` design system (tokens, typography, buttons, grid)
- [x] Add primary CTAs ("Pharmacy Sign Up", "Book Discovery Call")
- [x] Add contact form section (name/email/phone/message)
- [x] Add basic accessibility (skip link, focus styles, landmarks)
- [x] Add basic SEO (title, description, OG tags)

### Notes / Decisions
- Deployment target not chosen yet (Netlify / Cloudflare Pages / Vercel).
- Form handling will default to Netlify Forms; if you choose a different host we’ll switch to Formspree or a small serverless function.

---

## Phase 2 — Enhancement (advanced features + optimization)
**Status:** ⏳ Not started

### Tasks
- [ ] Replace placeholder imagery with recovered assets (logos, feature images)
- [ ] Add responsive image handling (WebP/AVIF, `srcset`, width/height)
- [ ] Performance pass (minify CSS, reduce unused styles, defer JS)
- [ ] Add subtle motion (reduced-motion safe)
- [ ] Add structured data (Organization + LocalBusiness if desired)
- [ ] Add sitemap + robots
- [ ] Add spam protection (honeypot, optional CAPTCHA)

---

## Phase 3 — Deployment (hosting + SSL + production setup)
**Status:** ⏳ Not started

### Tasks
- [ ] Choose hosting (Netlify / Cloudflare Pages / Vercel)
- [ ] Connect domain (DNS)
- [ ] Enable SSL (automatic on most providers)
- [ ] Configure redirects (old `www` → apex, HTTP → HTTPS)
- [ ] Add basic monitoring (uptime check) + analytics (optional)
- [ ] Final QA checklist (mobile, forms, links, Lighthouse)

---

## Open questions (answer when you can)
1) Confirm form submission destination: `hello@cannabiswarehouse.com.au` (and/or CRM?)
2) Hosting decision: you mentioned **Laravel** and also **WordPress hosting** — where should this landing page live?
   - Option A: as a **WordPress page/template** on `cannabiswarehouse.com.au`
   - Option B: inside your **Laravel app** (served as a Blade view)
3) Any compliance/legal copy needed (privacy/terms links, TGA disclaimers, etc.)?
