# PreOrder Module - AGENTS Guidance

## Plugin Overview

This package adds **pre-ordering** to Bagisto. A product flagged **Allow Preorder** that has no saleable stock can be reserved by customers, who pay either the **complete** price or a **partial** percentage up front and settle the remainder once it is back in stock.

Primary responsibilities:

- Seed three product attributes into the General group: `allow_preorder` (boolean), `preorder_qty` (text), `preorder_availability` (date).
- Provide store config under admin **Configuration → Preorder → Settings → General**: `enable_pre_order`, `pre_order_type` (partial/complete), `percent`, `message`, `enable_auto_mail`, `max_qty`, `accept_until` and `auto_cancel_days`.
- Render a storefront **Preorder** button + pre-order info on the product page, the listing card (grid + list) and the wishlist; add the item to cart at a `custom_price` (partial amount).
- Show a pre-order notice on the cart and checkout pages, built from the cart server side and sharing one card partial (`components/preorder-card.blade.php`) with the product-page info.
- Provide a tokenised `complete-preorder/{token}` flow to pay the remaining balance, with free shipping forced for that flow.
- Provide an admin **Preorders** DataGrid (`admin/pre-orders`) with a **Notify Customer** mass action, and a Preorder Information panel on the admin order page.
- Send three customer mails: `PreOrderConfirmation` on order placement, `ProductInStockNotification` on restock (mass action or `enable_auto_mail`), `PreOrderPaymentReminder` from the daily reminder command.
- Ship four artisan commands — `pre-order:install`, `pre-order:lang-sort`, and the two scheduled ones, `pre-order:send-reminders` (09:00) and `pre-order:cancel-unpaid` (09:30).
- Persist each pre-order on `pre_order_items` and drive the lifecycle `pending → processing → completed` (+ `canceled`).
- Provide translations for all 23 locales under the `pre_order` namespace and a Vite/Tailwind asset pipeline (`preorder` viter).
- Ship a package-local Pest suite (`phpunit.xml`, `tests/`, 52 tests) and a standalone Playwright E2E suite (`tests/e2e-pw/`).

Target platform: Bagisto 2.5.2, **Default theme only** (Velocity was removed from Bagisto 2.x).

## Bagisto Integration Points

- Main entry point: `composer.json` (`bagisto/bagisto-pre-order`) registers `Webkul\PreOrder\Providers\PreOrderServiceProvider`; the app also registers it in root `bootstrap/providers.php`.
- PSR-4 autoload: root `composer.json` maps `Webkul\\PreOrder\\` to `packages/Webkul/PreOrder/src/`.
- Concord module: `src/Providers/ModuleServiceProvider.php` registers the `PreOrderItem` model and the two core model overrides (`Sales\Order`, `Catalog\Product`). It is **self-registered** via `$this->app->register(ModuleServiceProvider::class)` in `PreOrderServiceProvider::boot()` and is **not** listed in `config/concord.php` (upgrade-safe; current Bagisto module pattern).
- Core overrides via container bindings (`manageBindings`): `Product\Type\Simple`, `Product\Type\Configurable`, `Checkout\Cart` (+ `shipping` facade), `CartRule` + `ConfigurableOption` helpers, Admin `Catalog\ProductController`, Shop API `OnepageController` + `ProductController` + `WishlistController`, and the configurable price indexer.
- Service provider responsibilities:
  - Loads migrations, translations (`pre_order`) and views (`pre_order`), and prepends the package's `shop` / `admin` view overrides (`manageViews`).
  - Registers `EventServiceProvider` + `ModuleServiceProvider`.
  - Merges `src/Config/system.php` into `core`; `acl.php` into `acl`; `admin-menu.php` into `menu.admin` **only when `enable_pre_order` is on**; `bagisto-vite.php` into `bagisto-vite.viters`.
  - Registers the `pre-order:install`, `pre-order:lang-sort`, `pre-order:send-reminders` and `pre-order:cancel-unpaid` commands, and schedules the last two daily at 09:00 and 09:30 via `callAfterResolving(Schedule::class, ...)`.
  - Publishes the built assets only (tag `public` → `public/themes/preorder/`). No view is published into `resource_path(...)`.
- Event wiring: `EventServiceProvider` maps cart (`checkout.cart.add|update.*`), order (`checkout.order.save.after`, `sales.order.cancel.after`, `catalog.product.update.after`), and invoice (`sales.invoice.save.after`) events to `Listeners\{Cart,Order,Invoice}`, plus `view_render_event` templates for the storefront pre-order info, the cart + checkout notice, the admin order page's Preorder Information panel, and the package stylesheet on **both** the admin head and the shop head.
- Model overrides (both registered in `ModuleServiceProvider::boot()` with `concord->registerModel(<core contract>, ...)` — the `$models` array cannot do it, because it maps a model to a contract of the *same* namespace):
  - `Models/Order.php` — `canShip()` / `canRefund()` return false for an order carrying a pre-order item. Replaced a 975-line copy of the admin order view, and applies everywhere core asks rather than only on that page.
  - `Models/Product.php` — `getEditableAttributes()` drops `allow_preorder` / `preorder_qty` / `preorder_availability` unless pre-order is on and the type is simple or configurable. Replaced a 344-line copy of the admin product-edit view.

### Core files / schema this module depends on (outside the package)

Lost on a Bagisto core update — re-apply after upgrading:

- Root `bootstrap/providers.php` (`PreOrderServiceProvider`) and root `composer.json` PSR-4.
- `public/themes/preorder/` — built assets published by `vendor:publish --tag=public` (package-owned directory). View overrides are **not** published; they are served from `src/Resources/views/{shop/default,admin}` via the view namespaces.
- The seeder attaches `allow_preorder` / `preorder_qty` / `preorder_availability` to every family's General group.
- The one core table this package alters is `attributes`, and only to undo its own past damage: the `use_in_flat` column an older version added is dropped by a `hasColumn`-guarded migration (a no-op on a clean 2.4.11 install).
- `config/concord.php` and `config/bagisto-vite.php` are **not** hand-edited (registered at runtime).

## What This Module Does Not Do

- No Velocity theme support (removed in Bagisto 2.x).
- No custom payment gateway — initial and remaining payments use Bagisto's normal checkout.
- The Preorder button shows only when `enable_pre_order` is on and the product is out of stock with `allow_preorder`.
- Related / up-sell carousels are not preorder-enriched (only the main listing endpoint is).

## Data Model

- `pre_order_items`: `id`, `preorder_type`, `preorder_percent`, `token`, `status`, `email_sent`, `paid_amount`, `base_paid_amount`, `base_remaining_amount`, `order_id`, `order_item_id`, `payment_order_item_id`, `created_at`, `updated_at`. Timestamps were added in 2.4.11 and the reminder command depends on them — it `touch()`es a row after sending so an unpaid balance is not mailed daily. `order_item()` FK is `order_item_id`.
- Product attributes: `allow_preorder`, `preorder_qty`, `preorder_availability`.

## Working Tree Rules (and hard-won gotchas)

- Do not hand-edit `publishable/build/*` or `public/themes/preorder/build/*`; edit `src/Resources/assets/*` then rebuild + republish.
- Prefer container bindings + `view_render_event` over overriding core Blade. The view overrides that are unavoidable live in `src/Resources/views/{shop/default,admin}` and are prepended to the `shop` / `admin` namespaces (and to the hashed `x-shop::` anonymous-component namespace, which is why `components/products/card.blade.php` sits under `shop/default/`). Editing one needs only `php artisan view:clear`; after a core upgrade, diff each override against its core counterpart and re-apply the pre-order delta.
- **`percent` config validation**: `'between:0.01,99.9|required_if:pre_order_type,partial'` + `'depends' => 'pre_order_type:partial'`. `required_if` must be **last** so `partial` is a standalone comma token — core's config Vue reveals `depends` fields via `validations.split(',')`, so the wrong order hides the percent field.
- **Admin menu** (`admin-menu.php`) is merged only when pre-order is enabled — core's admin menu is not config-aware.
- **DataGrid raw SQL** must prefix tables with `DB::getTablePrefix()` (the builder does not prefix `DB::raw()` expressions).
- **Listings** use core `ProductCardResource`, not `ProductResource`; the module's `ProductCardResource` override (adding `allow_preorder`/`quantity`/`config`) is wired by binding the Shop API `ProductController`.
- **Wishlist**: core's `WishlistResource` carries neither `allow_preorder` nor `quantity` and is referenced statically, so the Shop API `WishlistController` is bound over instead and re-serializes the core response with the module's `WishlistResource`/`ProductResource`.
- **Admin controllers** must extend `Webkul\Admin\Http\Controllers\Controller` (for `$this->validate()`); the Laravel-12 `App` base is empty.
- **`postcss.config.cjs`** must stay `.cjs` (package.json is `"type": "module"`).
- **Four view overrides remain** (shop product page, product card, wishlist listing, customer order view) and each replaces core markup rather than adding to it; everything else is injected via `view_render_event`. Reach for a model override, a container binding or an event before adding a fifth.
- The overridden Vue views must contain valid JS — a broken `<script>` silently disables variant rendering + add-to-cart. Do **not** reproduce prices in JavaScript: core's `price_html` / `min_price` already carry the value, which is why the configurable override could be deleted outright.
- **Pre-orderable configurables are priced by the package's own indexer.** Core's `Helpers\Indexers\Price\Configurable` reads only variants that pass `isSaleable()`, and such a product has none — the index stored 0 and the storefront showed "As low as $0.00". `Helpers/Indexers/Price/Configurable.php` is bound over it and prices out-of-stock variants when `enable_pre_order` **and** the product's `allow_preorder` are both on; the `accept_until` window is not consulted, because a closed window does not change a price. Guarded by `tests/Unit/ConfigurablePriceTest.php`.
- **Read the rules through `Helpers\Product`, never the settings directly in a view.** `isPreOrderable()` covers the toggle, the `accept_until` window and the stock; `isWithinPreOrderQuantity()` covers `preorder_qty` with the `max_qty` fallback. Views that hand-checked the toggle and the stock kept showing the Preorder button past the cut-off date.
- **A config field's `validation` string is handed to the browser-side validator too.** It knows neither `date` nor `date_format`, and reads `regex:` without Laravel's delimiters — either one makes the form refuse to submit with no request and no log entry. `accept_until` therefore ships a `YYYY-MM-DD` placeholder and no rule.
- **The package stylesheet is injected on the shop head as well as the admin head**, because the shop theme's compiled Tailwind contains only the classes the theme itself uses; the `preorder-card-*` classes in `src/Resources/assets/css/app.css` are how the storefront card is styled.
- **Never use `addslashes()` when writing lang files.** Only `\` and `'` need escaping inside a single-quoted PHP string; escaping `"` as well accumulated a backslash per `pre-order:lang-sort` run and broke the anchors inside the mail strings. A Pest test guards this.
- **A pre-order spans two orders**: the reservation links forward via `payment_order_item`, the balance order links back via `Models\Order::settled_pre_order_items()`. One shared partial, `Resources/views/components/order-relation.blade.php`, shows both orders in one table (Reservation / Balance, with amounts and paid state) and marks the current one; the admin panel and the customer order view (desktop and mobile) both include it, passing only a `relationOrderRoute` closure. It reads `$order`, never a loop variable.
- **Ship/Refund are blocked only while a balance is outstanding**, and `canShip()` also refuses on the balance order itself (it would ship the item twice).
- **The customer order view reads pre-orders once** via `$order->pre_order_items->keyBy('order_item_id')`, not two repository queries per line item per layout.
- **The Remaining column is gated on the order having a pre-order** (header and cells), and a pre-ordered line shows its amount without waiting for an invoice. The cell and the per-item action are the partials `item-remaining-amount` / `item-preorder-state`, shared by the desktop table and the mobile accordion.
- **Complete Preorder is an anchor** (`components/complete-preorder-link.blade.php`, `pre-order-cta`) — the desktop copy used to nest a `<button>` inside the `<a>`. It is the only button-shaped control on the page, sized for a table cell rather than the theme's page-level `px-8 py-4`.
- **"Available soon" renders as a note** (`components/awaiting-stock-note.blade.php`, `pre-order-note`), not the `secondary-button` it used to wear — it is a state, not an action. Complete Preorder stays a button.
- **The relation table restacks below `sm`**: a media query in `app.css` turns each row into a labelled card (`data-label` on each `<td>`), so neither the admin nor the customer has to scroll sideways on a phone.
- **Admin panel styles use the `pre-order-panel-*` prefix** — `preorder-*` is claimed by the icon-font rule in `app.css`. Rebuild and republish the package assets after touching it.
- **The parent carries `allow_preorder` / `preorder_qty`, the variant carries the stock** — reading them off the variant disabled the quantity limit for every configurable.
- **A balance payment checks out alone** (`guardBalanceIsAlone()`), and `cartItemAddAfter()` reprices only the `pre_order_payment` item; sharing the cart sold other products for the outstanding amount.
- **A configurable's pre-order is recorded against the parent order item**, so the repository matches the child order item as well — otherwise a variant restock advanced nothing.
- **`notified_at`, not `updated_at`, drives auto-cancel** — the reminder touches the row and used to reset the deadline for ever.
- **`ConfigSeeder` gives a fresh install working settings** (`enable_pre_order`, type, percent, message, auto-mail) and derives each field's scope from `Config/system.php`; it never overwrites an existing row, and leaves the three limits empty as merchant policy.
- **The three mails share `emails/partials/{heading,product,amounts,button}.blade.php`** and are table-based with inline styles (Outlook has no flex/grid and drops `<button>`). `showAvailability` defaults to off — only the confirmation mail precedes the arrival.
- **Never read stock with `totalQuantity()` in a listener** — it reads the inventory index, which core rebuilds in a queued job fired from the same event, so it is stale exactly when a restock is announced. Use `PreOrderItemRepository::getSaleableQuantity()` (reads `product_inventories`, sums variants for a configurable).
- **The in-stock mail waits for the deposit invoice** when a balance is outstanding; its link runs through `canBeComplete()`, which refuses before that.
- **The in-stock mail waits for real stock**; invoicing the deposit used to send it early.
- **`CartRule::process()` keys on `custom_price`**, not `allow_preorder`, or a coupon is zeroed on an in-stock flagged product.
- **The balance flow verifies the cart before redirecting.** `Cart::addProduct()` hands back the cart rather than the created item, and `collectTotals()` → `validateItems()` deletes an item whose product is disabled — the customer used to land on an empty checkout silently. `Shop\PreOrderController::redirectToPayment()` looks for an item with `additional['pre_order_payment']` first.
- **HTTP tests force the root URL.** A store installed in a sub-directory puts that path in `APP_URL`; the test client prepends it, the route never matches and the shop catch-all answers 200 with the home page. `PreOrderTestCase::setUp()` pins `app.url` + `forceRootUrl()`.
- **`ProductRepository::update()` takes the whole product**: passing only `inventories` blanks the attributes you omit and deletes the images. Restock by writing the one value.
- **A test that writes to `core_config` must flush the cache** — the config repository caches lookups and this package's provider reads `enable_pre_order` while booting. `tests/Concerns/PreOrderConfig.php` does both.
- Every `src/Config/system.php` item needs an `info` key.
- Keep translation keys synced across all 23 locales (`php artisan bagisto:translations:check`).

## After Every Task

- `vendor/bin/pint --dirty packages/Webkul/PreOrder`
- If PHP changed: `vendor/bin/pest -c packages/Webkul/PreOrder/phpunit.xml`
- If translations changed: `php artisan bagisto:translations:check`
- If a view override changed: `php artisan view:clear`
- If assets changed:
  ```sh
  cd packages/Webkul/PreOrder && npm install && npm run build
  php artisan vendor:publish --tag=public --force
  ```
- If config/providers changed: `php artisan optimize:clear`
- E2E runs **on request only**; when asked: `cd packages/Webkul/PreOrder/tests/e2e-pw && npm test`

## Quick Reference

- Config: `core()->getConfigData('pre-order.settings.general.enable_pre_order')`; URL `admin/configuration/pre-order/settings`; field HTML name `pre-order[settings][general][<field>]`.
- Statuses: `pending`, `processing`, `completed`, `canceled`.
- Product attributes: `allow_preorder`, `preorder_qty`, `preorder_availability`.
- Pre-order rules entry point: `app(\Webkul\PreOrder\Helpers\Product::class)`.
- Admin datagrid: `admin/pre-orders` (Notify Customer mass action, ACL `pre_order.notify_customer`).
- Preorder button label key: `pre_order::app.shop.products.preorder`.

## Bottom Line

This module adds **pre-ordering** of out-of-stock / upcoming products to Bagisto 2.5.2 (Default theme): a per-product `allow_preorder` flag, partial/complete payment config with a cut-off date and quantity caps, a storefront Preorder button + cart/checkout notice + remaining-payment token flow, three customer mails with two scheduled commands behind them, and an admin Preorders datagrid plus an order-page panel. It integrates by **binding over core classes** (Cart, product Types, helpers, Shop/Admin controllers), by **overriding two core models through Concord** (ship/refund rules, attribute visibility), and by injecting templates at `view_render_event` hooks — only four genuine view overrides remain, so after a core upgrade re-check the bindings' signatures and re-diff those four against core. Keep the `percent` validation order, the `DB::getTablePrefix()` in datagrid raw SQL, the config-gated admin menu, and the rule-free `accept_until` field intact — each was a real bug once.
