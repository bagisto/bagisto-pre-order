<p align="center">
    <img src="https://bagisto.com/wp-content/themes/bagisto/images/logo.png" />
    <h2 align="center">Open Source Pre-Order Extension for Bagisto</h2>
</p>

<p align="center">
    <a href="https://packagist.org/packages/bagisto/bagisto-pre-order"><img src="https://img.shields.io/packagist/dt/bagisto/bagisto-pre-order" alt="Total Downloads"></a>
    <a href="https://packagist.org/packages/bagisto/bagisto-pre-order"><img src="https://img.shields.io/packagist/l/bagisto/bagisto-pre-order" alt="License"></a>
</p>

---

### 1. Introduction:

Bagisto Pre-order extension allows the customer to pre-order products which are not yet available at the online store. With the help of Bagisto Pre-order extension, the customer or the guest user can place orders for out of stock products. The admin can set whether the customer pays the full amount up front or only a percentage of it, with the balance collected once the item is back in stock.

It packs in lots of demanding features that allows your business to scale in no time:

**Storefront**

* Buyer can pre-order only out of stock products.
* Works with Simple and Configurable products.
* A **Preorder** button replaces Add To Cart on the product page, the listing cards and the wishlist.
* Pre-order details on the product page: the percentage payable now, a custom message and the expected availability date.
* The cart and the checkout tell the customer that the order carries a pre-order.
* Customer pays full or partial payment, and settles the balance later through a tokenised link that works for guests too.

**Emails**

* Pre-order confirmation as soon as the order is placed.
* In-stock notification when the product is available again, sent automatically or from the admin grid.
* Balance reminders for pre-orders whose item is back in stock but whose remaining amount is unpaid, sent by a scheduled command.

**Admin**

* A **Preorders** grid with the paid and remaining amounts, the type, the status, the order links, the creation date, filters, export and a **Notify Customer** mass action.
* Pre-order details on the order page, and no Ship or Refund action while a pre-order is outstanding.
* Per product: allow pre-ordering, a pre-order quantity and an availability date.
* Store settings: enable the feature, full or partial payment with a percentage, a custom message, automatic in-stock mail, a maximum pre-order quantity, a date until which pre-orders are accepted, and a window after which an unpaid balance is cancelled.

**Engineering**

* Multi-Lingual support/All language working including RTL, across all 23 Bagisto locales.
* Integrates through container bindings, model overrides and view render events, so no core file is edited.
* Ships a Pest test suite and a standalone Playwright suite.
* Open source under the MIT License, so you can customize it to your needs.

---

### 2. Requirements:

* **Bagisto**: v2.5.2
* **PHP**: 8.4 or higher

---

### 3. Installation:

#### Step 1: Install via Composer

```bash
composer require bagisto/bagisto-pre-order
```

The service provider is registered through Laravel package discovery, so there is nothing to add to `bootstrap/providers.php`.

#### Step 2: Run the installation command

It runs the module migrations, seeds the pre-order attributes and settings, publishes the assets and clears the cache:

```bash
php artisan pre-order:install
```

#### Step 3: Run the scheduler

The balance reminders and the automatic cancellation of unpaid balances are scheduled commands, so the server needs Laravel's scheduler in its crontab:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

The settings live under **Admin Panel → Configure → Preorder → Settings**.

---

### 4. License

Bagisto Pre-Order is open-sourced software licensed under the **[MIT License](LICENSE)**.

---

### 5. Support

For bugs and feature requests, please open an [issue](https://github.com/bagisto/bagisto-pre-order/issues). For anything else, contact the **[Webkul Team](https://webkul.com/contacts/)**.
