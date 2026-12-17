# CHANGELOG for v2.5.2.0

This changelog consists of the bug & security fixes and new features being included in the releases listed below.

## **v2.5.2.0 (4th of December 2026)** - *Release*

* Compatible with Bagisto v2.5.2.

* Rebuilt the overridden storefront product page, product card, customer order view and wishlist views on the Bagisto v2.5.2 markup, keeping the pre-order additions.

* Pre-order quantity checks now run through the product types, so the 2.5.2 cart update, Buy Now carts and checkout validate pre-order items without copying core cart methods.

* Rebuilt the checkout address step on the v2.5.2 flow (guest sign-in rule, no error without a cart) while still offering only free shipping for a balance payment.

* Applied the v2.5.2 core fixes to the overridden product types, order item inventory reservation and admin product create (SKU length).

* Admin pre-order grid and listing no longer read shop or admin translation keys; the labels live in the module namespace.

+ Added the Swahili (sw) locale, covering all 23 Bagisto locales.

* The admin menu reads the pre-order switch only once the store is installed, instead of catching the database error.

* Playwright suite: retries and JSON report enabled, Bagisto version set to 2.5.2.
