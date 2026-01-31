# Cannabis Warehouse — Landing Page (Recovery)

This is a lightweight, framework-free landing page you can deploy as a static site.

## Local preview (quick)
1) Open [index.html](/Users/dimagouralnikmacpr/Documents/cwa-landing/index.html) in your browser.

If your browser blocks some features when opened as a file, run a tiny local server:

```bash
cd /Users/dimagouralnikmacpr/Documents/cwa-landing
python3 -m http.server 5173
```

Then open: http://localhost:5173

## Contact form
The form is currently marked up for **Netlify Forms** (`data-netlify="true"`).
- If you deploy on **Netlify**, submissions will appear in the Netlify dashboard.
- If you deploy on **WordPress hosting**, we’ll switch the form to a WordPress form plugin (e.g., Contact Form 7 / WPForms) that emails `hello@cannabiswarehouse.com.au`.
- If you deploy on **Laravel**, we can post the form to a Laravel endpoint and send email from your server.

