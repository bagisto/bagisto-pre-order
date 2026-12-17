# CLAUDE.md

This file is the package-level AI-agent guide for `packages/Webkul/PreOrder`.

Use it as the first source of truth before editing this module. It is focused only on the PreOrder package and avoids repository-wide guidance unless it directly affects this package.

## 1. Module Identity

- Package: `Webkul\PreOrder`
- Namespace: `Webkul\PreOrder`
- Type: Bagisto feature extension (pre-ordering of out-of-stock / upcoming products)
- Composer package: `bagisto/bagisto-pre-order`
- Main service provider: `Webkul\PreOrder\Providers\PreOrderServiceProvider`
- Event service provider: `Webkul\PreOrder\Providers\EventServiceProvider`
- Module service provider: `Webkul\PreOrder\Providers\ModuleServiceProvider`
- Model: `Webkul\PreOrder\Models\PreOrderItem` (contract + proxy), table `pre_order_items`
- Repository: `Webkul\PreOrder\Repositories\PreOrderItemRepository`
- Commands: `php artisan pre-order:install` (`InstallPreOrder`), `php artisan pre-order:lang-sort {locale?}` (`LangSorting`), `php artisan pre-order:send-reminders {--days=3}` (`SendPreOrderReminders`, scheduled daily at 09:00), `php artisan pre-order:cancel-unpaid {--days=}` (`CancelUnpaidPreOrders`, scheduled daily at 09:30)
- Target: Bagisto 2.5.2, **Default theme only** (the Velocity theme was removed from Bagisto in 2.x)

## 2. What This Module Does

This package lets a store accept **pre-orders** for products that are out of stock (or upcoming). When a product is flagged **Allow Preorder** and has zero saleable quantity, customers can reserve it — paying either the **complete** price or a **partial** percentage up front — and are notified/charged the remainder once it is back in stock.

Current responsibilities:

- Seeds three product attributes into the General group (`AttributeSeeder`): `allow_preorder` (boolean), `preorder_qty` (text), `preorder_availability` (date).
- Adds store configuration **Configuration → Preorder → Settings → General** (`src/Config/system.php`, merged into `core`): `enable_pre_order`, `pre_order_type` (partial/complete), `percent`, `message`, `enable_auto_mail`, `max_qty`, `accept_until` and `auto_cancel_days`.
- Overrides core behaviour through **container bindings** (not core Blade edits): `Type\Simple`, `Type\Configurable`, `Checkout\Cart`, the configurable **price indexer**, `CartRule` + `ConfigurableOption` helpers, the Admin `Catalog\ProductController`, and the Shop API `OnepageController`, `ProductController` + `WishlistController`; plus a Concord model override of `Sales\Order`.
- Storefront: renders a **Preorder** button + pre-order info (percent to pay / message / availability date) on the product page and the listing card (grid + list) via a `view_render_event` listener and package-internal view overrides (see §5); adds the item to cart at a `custom_price` (partial amount) and forces **free shipping** for the remaining-payment flow.
- Cart + checkout: a pre-order notice (`shop/default/checkout/preorder-notice.blade.php`) is injected on both pages, built from the cart server side so the core cart API payload needs no extra flag. It and the product-page info share one card partial, `components/preorder-card.blade.php`.
- Remaining-payment flow: a tokenised `complete-preorder/{token}` route re-adds the item so the customer can pay the balance.
- Admin: a **Preorders** DataGrid (`admin/pre-orders`) with a **Notify Customer** mass action, an admin-menu entry (gated on `enable_pre_order`), and ACL keys `pre_order` + `pre_order.notify_customer`.
- Lifecycle: `pending → processing → completed`, with a `canceled` branch. Three mails: `PreOrderConfirmation` when the order is placed, `ProductInStockNotification` on restock (mass action or `enable_auto_mail`), and `PreOrderPaymentReminder` from the daily `pre-order:send-reminders` command for balances still unpaid.
- Records each pre-order on `pre_order_items` (paid / remaining amounts, type, status, token, order + order-item links).
- Ships a Vite + Tailwind asset pipeline (`preorder` viter) with publishable build output, and translations for all 23 locales under the `pre_order` namespace.
- Ships a Pest suite under `tests/` (52 tests) with its own `phpunit.xml`, and a standalone Playwright E2E suite under `tests/e2e-pw/`.

## 3. What This Module Does Not Do

- No Velocity theme support (removed in Bagisto 2.x). Default theme only.
- Does not implement its own payment gateway — the initial and remaining payments go through Bagisto's normal checkout.
- The Preorder button only appears when `enable_pre_order` is on **and** the product is out of stock with `allow_preorder` set. In-stock or non-preorder products fall back to the normal Add-to-Cart.
- Related / up-sell carousels are not preorder-enriched (they use core `ProductCardResource`); only the main listing endpoint is.

## 4. Package Structure

```text
packages/Webkul/PreOrder/
├── AGENTS.md
├── CLAUDE.md
├── composer.json
├── package.json
├── postcss.config.cjs            # CommonJS (package.json has "type": "module")
├── tailwind.config.js
├── vite.config.js
├── phpunit.xml                   # package-local Pest config (Unit + Feature suites)
├── publishable/build/            # built, publishable assets (do not hand-edit)
├── tests/                        # Pest suite (52 tests) + Concerns/PreOrderConfig
├── tests/e2e-pw/                 # standalone Playwright suite (own package.json/.git)
└── src/
    ├── Cart.php                  # Checkout\Cart override (preorder validate/update qty)
    ├── Config/
    │   ├── system.php            # store config -- the 8 fields listed in §2
    │   ├── acl.php               # pre_order, pre_order.notify_customer
    │   ├── admin-menu.php        # Preorders menu (merged only when enabled)
    │   └── bagisto-vite.php      # `preorder` viter (merged at runtime, not a core edit)
    ├── docs/pre-order-flow.html      # published step-by-step lifecycle page
    ├── Console/Commands/{CancelUnpaidPreOrders,InstallPreOrder,LangSorting,SendPreOrderReminders}.php
    ├── Contracts/PreOrderItem.php
    ├── Database/
    │   ├── Migrations/           # create pre_order_items (+ indexes, timestamps,
    │   │                          #  and the guarded attributes.use_in_flat drop)
    │   └── Seeders/{AttributeSeeder,ConfigSeeder,DatabaseSeeder}.php
    ├── DataGrids/Admin/PreOrder.php
    ├── Helpers/
    │   ├── {CartRule,ConfigurableOption,Product}.php
    │   └── Indexers/Price/Configurable.php  # bound over core's price indexer
    ├── Http/
    │   ├── Controllers/
    │   │   ├── Admin/PreOrderController.php               # extends Webkul\Admin base
    │   │   ├── Admin/Catalog/ProductController.php        # override (bound)
    │   │   ├── Shop/PreOrderController.php                # complete-preorder/{token}
    │   │   ├── Shop/OnepageController.php                 # override (bound)
    │   │   ├── Shop/ProductController.php                 # override (bound) — listing
    │   │   └── Shop/WishlistController.php                # override (bound) — wishlist API
    │   └── Resources/{ProductResource,ProductCardResource,WishlistResource}.php
    ├── Listeners/{Cart,Order,Invoice}.php
    ├── Mail/{PreOrderConfirmation,PreOrderPaymentReminder,ProductInStockNotification}.php
    ├── Models/{Order,Product,PreOrderItem,PreOrderItemProxy}.php
    ├── Providers/{PreOrderServiceProvider,EventServiceProvider,ModuleServiceProvider}.php
    ├── Repositories/PreOrderItemRepository.php
    ├── Type/{Simple,Configurable}.php  # prepareForCart() overrides (bound)
    ├── Resources/
    │   ├── assets/{css,js,fonts,images}/
    │   ├── lang/<locale>/app.php  # 23 locales
    │   └── views/                 # pre_order:: views + the shop/admin overrides
    │       ├── admin/             # prepended to the `admin` view namespace
    │       │   ├── pre-orders/index.blade.php          # the module's own datagrid page
    │       │   └── sales/orders/preorder-information    # event-injected panel
    │       ├── shop/default/      # prepended to the `shop` namespace (incl. components/)
    │       │   ├── components/products/card.blade.php   # override
    │       │   ├── products/view.blade.php              # override
    │       │   ├── customers/account/orders/view.blade.php  # override
    │       │   ├── customers/account/wishlist/index.blade.php
    │       │   ├── products/preorder-info.blade.php     # event-injected
    │       │   └── checkout/preorder-notice.blade.php   # event-injected (cart + onepage)
    │       ├── components/{preorder-card,order-relation,awaiting-stock-note,
│       │                complete-preorder-link,item-preorder-state,
│       │                item-remaining-amount,style}.blade.php
    │       └── emails/{confirmation,reminder,in-stock}.blade.php
    └── Routes/{web,admin-routes,shop-routes}.php
```

## 5. Working Tree Rules (and hard-won gotchas)

- Do not hand-edit `publishable/build/*` or `public/themes/preorder/build/*`; edit `src/Resources/assets/*`, rebuild, and republish.
- Prefer container bindings + `view_render_event` listeners over overriding core Blade files.
- **View overrides live in the package, never in `resource_path(...)`.** `manageViews()` prepends `src/Resources/views/shop/default` to the `shop` namespace and `src/Resources/views/admin` to the `admin` namespace, and `overrideAnonymousComponents()` does the same for the hashed `x-shop::` anonymous-component namespace (which is why `components/products/card.blade.php` sits under `shop/default/`). Nothing is published into `resource_path(...)`: a published copy is invisible to this package and is overwritten by a core update. Editing an override needs only `php artisan view:clear`.
- The overrides are **copies of core views plus a pre-order delta**. After a Bagisto upgrade, diff each one against its core counterpart (`packages/Webkul/Shop|Admin/src/Resources/views/...`) and re-apply the delta — that diff is the whole maintenance cost of this approach.
- **Concord**: `ModuleServiceProvider` is self-registered via `$this->app->register(ModuleServiceProvider::class)` in `PreOrderServiceProvider::boot()`. It is **not** listed in `config/concord.php` — keep it that way so that core file stays upgrade-safe. This is the current Bagisto module pattern.
- **`percent` config field**: `'validation' => 'between:0.01,99.9|required_if:pre_order_type,partial'` **with** `'depends' => 'pre_order_type:partial'`. Rule order matters — `required_if` must be **last** so `partial` is a standalone comma token; core's config Vue reveals a `depends` field via `validations.split(',')`, so `required_if:...,partial|between:...` would hide the percent field entirely.
- **Admin menu**: `admin-menu.php` is merged **conditionally** on `core()->getConfigData('pre-order.settings.general.enable_pre_order')` (core's admin menu is not config-aware, unlike the customer menu). Disabling pre-order removes the sidebar entry.
- **DataGrid raw SQL**: any `DB::raw()` referencing a table (e.g. the customer-name `CONCAT`) must prefix it with `DB::getTablePrefix()`. The query builder auto-prefixes string columns but **not** raw expressions — omitting it breaks installs that use a table prefix.
- **`ProductCardResource`**: core serves product listings/cards with the slim `ProductCardResource`, not the full `ProductResource`. `Http/Resources/ProductCardResource.php` extends it to add `allow_preorder`, `quantity`, and `config`; it is wired by binding the Shop API `ProductController`.
- **Wishlist**: the wishlist Blade picks the Preorder button from `product.allow_preorder` / `product.quantity`, which core's `WishlistResource` does not carry. Core references its resource class statically, so it cannot be swapped in the container — `Http/Controllers/Shop/WishlistController.php` is bound over the Shop API controller instead and re-serializes the wishlist items of the core response with `Http/Resources/{WishlistResource,ProductResource}.php`, rebuilding from the models rather than duplicating the core controller logic.
- **Pre-order attribute visibility lives on the model.** `Models/Product.php` overrides
  `getEditableAttributes()` to drop `allow_preorder` / `preorder_qty` /
  `preorder_availability` unless pre-ordering is on and the type is simple or configurable.
  The seeder attaches those attributes to every family's General group, so without the
  filter they appear on bundles and downloadables too. This replaced a 344-line copy of the
  admin product-edit view.
- **Ship / Refund rules live on the model.** `Models/Order.php` extends the sales order and
  returns false from `canShip()` / `canRefund()` when the order carries a pre-order item. It
  is registered in `ModuleServiceProvider::boot()` with
  `concord->registerModel(Sales\Contracts\Order::class, ...)` -- `$models` cannot do it,
  because that maps a model to a contract of the *same* namespace. This replaced a 975-line
  copy of the core admin order view that existed only for those two rules, and it applies
  them everywhere core asks, not only on the order page.
- **Admin controllers** must extend `Webkul\Admin\Http\Controllers\Controller` (has `ValidatesRequests` etc.); `App\Http\Controllers\Controller` is empty in Laravel 12 and `$this->validate()` would be undefined.
- **Four view overrides remain, and each is a genuine replacement rather than an addition**:
  the shop product page, the product card and the wishlist listing (all three swap Add To Cart
  for Preorder inside core markup), and the customer order view (it adds a column and a button
  inside core's item loop, where core exposes no event). Everything else the module shows is
  *injected* through `view_render_event` — prefer a model / container-binding / event fix
  before ever adding a fifth.
- **Do not reproduce prices in JavaScript.** The card and the configurable copies used to
  rewrite the displayed price from `config.variant_prices`; core's `price_html` / `min_price`
  already carry the same value. Removing that left the configurable copy identical to core, so
  it was deleted.
- **A pre-orderable configurable needs the package price indexer.** Core's
  `Helpers\Indexers\Price\Configurable` builds `min_price` / `max_price` only from variants
  that pass `isSaleable()`, and a configurable is pre-orderable precisely when none of them
  does -- so the index stored zero and the storefront read "As low as $0.00". The package
  binds its own indexer over that class (`Helpers/Indexers/Price/Configurable.php`), which
  prices out-of-stock variants too when the store toggle **and** the product's
  `allow_preorder` are both on. The `accept_until` window is deliberately *not* consulted:
  a closed window stops new pre-orders, it does not change what the product costs. Anything
  else keeps core's behaviour exactly, which `tests/Unit/ConfigurablePriceTest.php` pins
  down from both sides.
- **A pre-order spans two orders, and both pages must say so.** The reservation links forward
  through `payment_order_item`, and the balance order links back through
  `Models\Order::settled_pre_order_items()` (a `hasManyThrough` from the order's items to the
  pre-orders they paid off). One shared partial,
  `Resources/views/components/order-relation.blade.php`, puts **both orders in one small
  table** -- a Reservation row and a Balance row, each with its order number, its amount and
  whether it is paid -- and marks whichever one is being looked at with "This order". Listing
  bare labels left the reader to work out which amount belonged to which order.
  The admin panel and the customer's order view (desktop **and** the mobile accordion, which
  never showed any of this) both include it, differing only in the `relationOrderRoute`
  closure they pass, so the merchant and the customer are told the same story in the same
  shape. The partial derives everything from `$order` rather than from a loop variable; the
  customer view used to read a `$preOrderItem` that had leaked out of the item loop, so it
  described whichever item happened to be last.
- **Ship and Refund are held back only while money is owed.** `canShip()` / `canRefund()` ask
  `hasOutstandingPreOrderItems()` -- blocking on the mere *existence* of a pre-order row meant
  a fully paid reservation could never be shipped at all. `canShip()` additionally refuses on
  the **balance order**: it repeats the reserved item so the customer can pay for it, and the
  goods leave against the reservation, so shipping it would send the item twice.
- **The customer order view reads the pre-orders once, through the relation.** The top of the
  page builds `$order->pre_order_items->keyBy('order_item_id')`; the item loop then looks a
  line up in that collection instead of asking the repository twice per item, once for the
  desktop table and again for the mobile accordion. `canBeComplete()` is still a repository
  call, but only for a line that actually carries a pre-order.
- **The Remaining column only exists on an order that has a pre-order**, header and cells
  alike -- an ordinary order used to grow an empty column, and every one of its lines read
  `$0.00`, as though something were owed. Within a pre-ordered line the amount no longer
  waits for an invoice to exist: it is known when the reservation is placed, and the gate hid
  the one number that column is for. The two copies of that cell, and of the per-item action
  beside it, are now the partials `components/item-remaining-amount.blade.php` and
  `components/item-preorder-state.blade.php`; the copies had already drifted.
- **Complete Preorder is the page's only action, and the only control shaped like a button.**
  `components/complete-preorder-link.blade.php` renders it as an anchor -- the desktop copy
  nested a `<button>` inside the `<a>`, which is invalid and is why the two copies drifted
  apart. It keeps the theme's navy but not its `px-8 py-4`, which is sized for a page-level
  call to action and sat oddly in a table cell. **It carries the outstanding amount**, since
  "Complete Preorder" alone never said what pressing it would cost, and a trailing arrow,
  since it leaves for checkout. The hover lift and the arrow's nudge are dropped under
  `prefers-reduced-motion`, and it gets a `:focus-visible` ring the theme does not give a
  bare anchor.
- **"Available soon" is a note, not a button.** Both copies of it in the customer order view
  wore `secondary-button` -- one was an actual `<button>`, nested in a `<p>` inside a `<p>` --
  so the customer was offered a click that answered nothing. They now include
  `components/awaiting-stock-note.blade.php`, an amber `pre-order-note` badge with a clock.
  The Complete Preorder control beside it stays a button, because that one does something.
- **The relation table restacks itself below `sm`.** Four columns do not fit on a phone, and
  scrolling sideways hides the very thing the table exists to show, so a media query in
  `app.css` turns each row into a small card: the row's name on top, then the order, the
  amount and the state, each labelled from the header cell it lost through a `data-label`
  attribute on the `<td>`. The row tint moves from the cells to the row, because stacked
  cells no longer form a band. Both storefront and admin get it from the one partial.
- **The admin panel's styling lives in the package stylesheet**, under a `pre-order-panel-*`
  prefix. Not `preorder-*`: the icon-font rule at the top of `app.css` claims every class
  starting with that, and a panel wearing icomoon is unreadable. Changing it needs
  `npm install && npm run build` in the package plus `vendor:publish --tag=public --force`.
- **The parent carries the rules, the variant carries the stock.** `allow_preorder` and
  `preorder_qty` are only ever set on the ordered product; a variant's copies are always
  empty. Reading them off the variant silently disabled the per-product quantity limit for
  every configurable, in both `cartItemAddBefore()` and `cartItemUpdateBefore()`.
- **A balance payment checks out alone.** `Listeners\Cart::guardBalanceIsAlone()` refuses a
  cart that holds anything but that same balance, and `cartItemAddAfter()` reprices only the
  item carrying `pre_order_payment`. The old `count(...) > 1` let exactly one other product
  through, and every item in the cart was then given the outstanding amount as its
  `custom_price` -- a $600 product sold for a $12.50 balance.
- **A pre-order of a configurable is recorded against the parent order item**, while the
  restock event carries whichever product was saved -- the variant, when the merchant uses
  its inventory screen. `PreOrderItemRepository::whereOrderItemSells()` matches the child
  order item too, or the reservation never left `pending` and no mail was sent.
- **`notified_at` is the auto-cancel clock**, not `updated_at`. The reminder command touches
  the row, which used to push the cancellation deadline forward on every run, so an unpaid
  balance was never cancelled. Stamp it wherever `email_sent` is set.
- **A restock is announced from `product_inventories`, never from the index.** With
  `QUEUE_CONNECTION=database` and no worker running, the index can stay stale for good, so
  `stockArrived()` / `stockNotifyCustomer()` silently did nothing: the reservation never left
  `pending` and no mail was sent. `tests/Feature/PreOrderFlowTest.php` pins this by zeroing the
  index while the inventories hold stock.
- **The in-stock mail waits for the deposit invoice.** `getNotifiableItemsByProduct()` requires
  `qty_invoiced >= qty_ordered` whenever a balance is outstanding, because the link it carries
  runs through `canBeComplete()`, which refuses before that — the customer used to get a mail
  whose button could only fail. A row with nothing left to pay is informational and still goes.
- **The in-stock mail may only go out when the product is really in stock.** `Listeners\Invoice`
  used to send it while invoicing the *deposit*, handing the customer a link that
  `canBeComplete()` then refused.
- **A cart rule decides by the item, not the product.** `Helpers\CartRule::process()` keys its
  pre-order branch on `custom_price` being set; keying it on `allow_preorder` zeroed the
  discount for an in-stock product that merely carried the flag.
- **`Cart::addProduct()` returns the cart, not the item, and the item can still disappear.**
  `collectTotals()` runs `validateItems()`, which deletes an item whose product is disabled
  (`isCartItemInactive()`), so the balance flow could redirect a customer to a checkout with
  an empty cart and no message. `Shop\PreOrderController::redirectToPayment()` therefore
  checks the cart for an item carrying `additional['pre_order_payment']` before redirecting,
  and flashes `complete-preorder-error` otherwise.
- **HTTP tests need the root URL forced.** This store is installed in a sub-directory, so
  `APP_URL` carries that path and the test client prepends it to every relative URI --
  `complete-preorder/{token}` arrives as `/sub/dir/complete-preorder/{token}`, matches no
  route and falls through to the shop's catch-all, which answers **200 with the home page**.
  `PreOrderTestCase::setUp()` pins `app.url` and `forceRootUrl()` to `http://localhost`.
- **Careful with `ProductRepository::update()`**: it applies the whole product payload, so
  passing only `inventories` blanks every attribute you left out (`status`, `allow_preorder`)
  and deletes the product's images. Write the single attribute value instead when a script
  only needs to restock something.
- `pre_order_items` **now carries timestamps** (`2026_09_17_170000_...`); the model no longer
  sets `$timestamps = false`. The reminder command relies on it: it `touch()`es a row after
  sending so a balance that stays unpaid is not mailed again every day.
- **`pre-order:install` seeds the settings, not just the attributes.**
  `Database/Seeders/ConfigSeeder` writes `enable_pre_order`, `pre_order_type`, `percent`,
  `message` and `enable_auto_mail` so a fresh install has a working configuration instead of
  an empty form. It reads each field's `channel_based` / `locale_based` flags out of
  `Config/system.php` rather than hard-coding the scope, writes one row per channel and per
  locale where the field asks for it, and **never touches a row that already exists** -- a
  re-run must not clobber what a merchant has configured. `max_qty`, `accept_until` and
  `auto_cancel_days` are left empty on purpose: capping quantities, closing pre-orders on a
  date and cancelling reservations are merchant policy.
- **The mails are composed from partials, not copied three times.**
  `emails/partials/{heading,product,amounts,button}.blade.php` carry the label + headline +
  greeting, the product card, the money panel and the call to action; the three mails just
  arrange them. Everything is tables with inline styles -- Outlook renders neither flex nor
  grid, and a `<button>` is dropped outright, so the CTA is a padded link inside a coloured
  table cell. The product picture is whatever the catalogue holds, which may be a `.webp` some
  clients will not draw, hence the real `alt` text and the plain background behind it.
- **`showAvailability` is off by default.** Only the confirmation mail goes out before the
  item arrives, so only it shows an expected date; printing "Available on" in the mail that
  announces the arrival contradicts its own headline.
- **One card partial serves both storefronts.** `components/preorder-card.blade.php` takes
  `preOrderSpacing` / `preOrderHeadline` / `preOrderMessageText` / `preOrderChip` and is
  included by the product-page info and the cart + checkout notice. Its `preorder-card-*`
  classes live in `src/Resources/assets/css/app.css`, which is why the stylesheet is injected
  on `bagisto.shop.layout.head.after` as well as the admin head -- the shop theme's compiled
  Tailwind contains only classes the theme itself uses, so arbitrary utilities are not
  available to this package's markup.
- **Config in tests needs a cache flush.** The config repository caches lookups and this
  package's provider reads `enable_pre_order` while booting, so a test that writes to
  `core_config` must flush the cache — `tests/Concerns/PreOrderConfig.php` does both.
- **Never use `addslashes()` when writing the lang files.** Only `\` and `'` need escaping inside a single quoted PHP string; escaping `"` as well accumulated one backslash per `pre-order:lang-sort` run and broke the anchors inside the mail strings.
- Every `src/Config/system.php` item must include an `info` key — 2.4.x `Core\SystemConfig` throws "Undefined array key info" otherwise.
- Keep translation keys synchronized across all 23 locales in `src/Resources/lang/` (verify with `php artisan bagisto:translations:check`; `php artisan pre-order:lang-sort` sorts them).

### ⚠️ Core files / schema this module touches (outside the package)

Lost on a Bagisto core update — re-apply after upgrading:

- Root `bootstrap/providers.php` — `PreOrderServiceProvider` registration.
- Root `composer.json` — PSR-4 map for `Webkul\\PreOrder\\`.
- `public/themes/preorder/` — built assets published by `vendor:publish --tag=public` (package-owned directory, no core file touched).
- The seeder attaches three attributes into the General group of every attribute family.
- The only core table this package alters is `attributes`, and only to **undo** its own past
  damage: `2026_09_17_173000_drop_use_in_flat_from_attributes_table.php` drops the
  `use_in_flat` column an older version of this package added, guarded by `hasColumn` so it
  is a no-op on a clean 2.4.11 install.
- `config/concord.php` and `config/bagisto-vite.php` are **not** hand-edited — the module registers its Concord module and vite viter at runtime.

## 6. Key Files and Responsibilities

- `Providers/PreOrderServiceProvider.php` — loads migrations/translations (`pre_order`); registers the package views and the `shop`/`admin` view overrides (`manageViews`); registers `EventServiceProvider` + `ModuleServiceProvider`; binds the core overrides (`manageBindings`), publishes the built assets (`managePublishable`), merges `acl` / `menu.admin` (gated) / `bagisto-vite.viters` (`manageConfig`), and `system.php` into `core`.
- `Providers/EventServiceProvider.php` — wires cart/order/invoice/product events to the listeners, and registers the `view_render_event` templates: the storefront pre-order info, the cart + checkout notice, the admin order page's Preorder Information panel, and the package stylesheet on both the admin and the shop head. It gates the storefront info + auto-mail listeners on config, and reads that config **when the event fires**, not at boot — so the provider survives a fresh install before `core_config` exists and toggling a setting needs no cache clear.
- `Models/{Order,Product}.php` — the two Concord model overrides (ship/refund rules, pre-order attribute visibility); see §5.
- `Mail/{PreOrderConfirmation,PreOrderPaymentReminder,ProductInStockNotification}.php` + `Resources/views/emails/*` — the three customer mails, built from the shared partials in `emails/partials/`.
- `Console/Commands/{SendPreOrderReminders,CancelUnpaidPreOrders}.php` — the two scheduled commands, backed by `PreOrderItemRepository::getRemindableItems()` / `getCancellableItems()`.
- `Type/{Simple,Configurable}.php` — `prepareForCart()` overrides that allow adding out-of-stock `allow_preorder` products when pre-order is enabled.
- `Listeners/Cart.php` — sets the pre-order `custom_price` (partial %) on cart items; guards quantities.
- `Listeners/Order.php` — `afterPlaceOrder` creates the `pre_order_items` row; `afterCancelOrder`; `stockNotifyCustomer` (auto-mail on restock).
- `Listeners/Invoice.php` — advances pre-order status on invoice creation.
- `Repositories/PreOrderItemRepository.php` — `canBeComplete` / `canNotifyAble` (in-stock + invoiced checks), prefix-safe join queries.
- `Http/Controllers/Shop/PreOrderController.php` — `complete-preorder/{token}`: re-adds the item to pay the remaining balance (token-gated).
- `Http/Controllers/Admin/PreOrderController.php` — datagrid page + `notifyCustomer` mass action.
- `DataGrids/Admin/PreOrder.php` — the Preorders listing + Notify Customer mass action.
- `Config/system.php` / `admin-menu.php` / `acl.php` — store config, gated menu, permissions.

## 7. After Every Task

- Run the smallest relevant verification: `vendor/bin/pint --dirty packages/Webkul/PreOrder`.
- If PHP changed: `vendor/bin/pest -c packages/Webkul/PreOrder/phpunit.xml` (the package ships
  its own config so no testsuite has to be registered in the application's `phpunit.xml`;
  `Tests\TestCase` brings `DatabaseTransactions`, so the store's data is left untouched).
- If translation keys changed: `php artisan bagisto:translations:check`.
- If a view changed (one of the three overrides, an injected template, or the shared card), just clear the compiled views — nothing needs publishing:
  ```sh
  php artisan view:clear
  ```
- If assets changed, rebuild + republish from the package root:
  ```sh
  cd packages/Webkul/PreOrder
  npm install
  npm run build
  php artisan vendor:publish --tag=public --force
  ```
- If config files or service providers changed: `php artisan optimize:clear`.
- E2E is **run on request only**. When asked, run it against a running install:
  ```sh
  cd packages/Webkul/PreOrder/tests/e2e-pw
  npm test
  ```

## 8. Architecture & Development Standards

- Keep pricing/lifecycle logic in `Type\*`, `Listeners\*`, and the repository; keep rendering in Blade + `view_render_event`.
- **Do not read stock with `totalQuantity()` inside an event listener.** It reads
  `product_inventory_indices`, and core rebuilds that index in a **queued job** dispatched
  from the very `catalog.product.update.after` event this package listens to, so at listener
  time it still holds the pre-save quantity — zero, for exactly the products a pre-order is
  about. Use `PreOrderItemRepository::getSaleableQuantity()`, which reads `product_inventories`
  (summing the variants for a configurable), the same source `canBeComplete()` already uses.
  Outside an event, after the index has settled, `totalQuantity()` is still the right call.
- Extend the current core class each override targets (verify the parent's constructor/signature after a core upgrade — stale overrides silently regress, e.g. the listing controller that must emit `ProductCardResource`).
- Gate storefront/admin behaviour on `core()->getConfigData('pre-order.settings.general.*')`; no hard-coded strings in views (use the `pre_order` namespace).

## 9. Quick Reference

- Config value: `core()->getConfigData('pre-order.settings.general.enable_pre_order')`.
- **A config field's `validation` string goes to the browser side validator too.** It knows
  neither `date` nor `date_format`, and it reads `regex:` patterns without the delimiters
  Laravel needs -- meet either and the form silently refuses to submit, with no request and
  no message in the log. `accept_until` therefore carries a `YYYY-MM-DD` placeholder instead
  of a rule, and `Helpers\Product` ignores a value it cannot read.
- **Ask `Helpers\Product` rather than reading the settings in a view.** `isPreOrderable()`
  covers the toggle, the `accept_until` window and the stock; `isWithinPreOrderQuantity()`
  covers `preorder_qty` with the `max_qty` fallback. Views that checked the toggle and the
  stock by hand kept showing the Preorder button after the cut-off date.
- Config field HTML name (for tests): `pre-order[settings][general][<field>]`; config URL: `admin/configuration/pre-order/settings`.
- Preorder attributes: `allow_preorder`, `preorder_qty`, `preorder_availability`.
- Preorder statuses: `pending`, `processing`, `completed`, `canceled`.
- Admin datagrid: `admin/pre-orders`; only action is the **Notify Customer** mass action (gated on `pre_order.notify_customer`).
- Storefront preorder button label key: `pre_order::app.shop.products.preorder`.

## 10. Bottom Line

This module adds **pre-ordering** of out-of-stock / upcoming products to Bagisto 2.5.2 (Default theme): a per-product `allow_preorder` flag, partial/complete payment config with a cut-off date and quantity caps, a storefront Preorder button + cart/checkout notice + remaining-payment token flow, three customer mails with two scheduled commands behind them, and an admin Preorders datagrid plus an order-page panel. It integrates by **binding over core classes** (Cart, product Types, helpers, Shop/Admin controllers), by **overriding two core models through Concord** (ship/refund rules, attribute visibility), and by injecting templates at `view_render_event` hooks — only four genuine view overrides remain, so after a core upgrade re-check the bindings' signatures and re-diff those four against core. Keep the `percent` validation order, the `DB::getTablePrefix()` in datagrid raw SQL, the config-gated admin menu, and the rule-free `accept_until` field intact — each was a real bug once.
