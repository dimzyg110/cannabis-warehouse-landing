# Install on WordPress hosting (recommended for your setup)

You said you use Laravel *and* host the marketing site with WordPress. For the fastest recovery, put this landing page on WordPress, and keep the ordering portal on your separate app domain.

## What you’ll end up with
- A WordPress Page that uses a custom template (this landing page)
- A WordPress form plugin that emails submissions to `hello@cannabiswarehouse.com.au`
- SSL handled by your WordPress host (usually Let’s Encrypt)

## Step 1 — Copy files into your (child) theme
1. Create (or use) a child theme.
2. Copy the entire folder:
   `/Users/dimagouralnikmacpr/Documents/cwa-landing`
   into your theme as:
   `wp-content/themes/YOUR-CHILD-THEME/cwa-landing/`

3. Copy the template file:
   `wordpress/page-cwa-landing.php`
   into:
   `wp-content/themes/YOUR-CHILD-THEME/page-cwa-landing.php`

## Step 2 — Create the page in WordPress
1. WP Admin → **Pages → Add New**
2. Title it (e.g.) **Home** or **Landing**
3. In Page settings → **Template** → choose **CWA Landing (Recovery)**
4. Publish

## Step 3 — Make the contact form work on WordPress
Because Netlify forms won’t run on WordPress hosting, use a WP form plugin (recommended: **WPForms**).

1) Install WPForms (Lite is fine)
2) Create a contact form
3) Set Notifications → Send To Email Address: `hello@cannabiswarehouse.com.au`
4) Copy the shortcode (looks like: `[wpforms id="123"]`)
5) Edit your WordPress landing page and paste that shortcode into the **page content**

This template is set up to render the page content inside the Contact section, so you don’t have to edit PHP.

## Step 4 — SSL + domain
- Most WordPress hosts provide free SSL. Turn it on in the host control panel.
- Ensure HTTP → HTTPS redirect is enabled.
- If you want `www` → non-`www` (or vice versa), set that in your host + WordPress settings.

## Question (important)
Where do you want this landing page to live?
- Option A: the site root: `https://cannabiswarehouse.com.au/`
- Option B: a path like: `https://cannabiswarehouse.com.au/supply/`
