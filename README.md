# Cemova website

Customer-facing site for [cemova.eu](https://cemova.eu). Single self-contained page.

- `index.html` — the built site (all CSS, JS and images inlined). Upload this file as-is.
- `contact.php` — handler for the "Book a demo" form; emails info@cemova.eu. Needs PHP `mail()` on the host (Strato supports this).
- `src/` — editable source. `index.src.html` plus the section parts and `style.part.css`; `python3 build.py` (run inside `src/`) writes `../index.html`.

The product video is loaded from `https://cemova.eu/Cemova-Product.mp4`, so it must be uploaded to the web root separately.
