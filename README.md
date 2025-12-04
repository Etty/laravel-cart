# Cart Functionality with Frontend
## Features
1. Cart, which supports both authorized and guest sessions
2. CRUD operations for cart items to manage cart. From minicart in header you can change quantities, delete items. 
Cart gets updated on the fly. 
3. Configurable behavior for cart on login: replace or merge with guest cart.
4. Sample list on the main page. Just to show some products for test!
5. Product page, where product can be added to cart. Minicart in header gets updated immediately.
6. Listener for login action, which handles cart state on user login.
7. Job, which cleanups old quotes (older than 30 days).
8. Seeds: 1 customer and 5 products can be generated for test purposes.
9. Main backend logic (products creation, cart operations, quotes cleanup) is covered with tests.
10. Some SEO: dynamic meta titles, descriptions, keywords, SEO-fiendly product URLs, JSON LD markup for product pages.
11. Mock login for 1st available user in DB.

## Setup
```
composer install
```
Setup db connection and CART_ON_LOGIN in .env ("replace" and "merge" options are available)
```
php artisan migrate
php artisan db:seed
php artisan test - to run tests
```

Setup vhost or run
```
php artisan serve
```

## Suggested additional features
### Configurable products
Add `parent_id` field to `products` table
<br>
Add tables: `attributes` for storing attribute title, input type,
`attribute_option` for storing of attribute options
`product_attribute` table to store relations between products and assigned attributes
`product_option` table to store relations between products and assigned attribute values.
<br>

Configurable product's page shows it's children products as required options
<br>

Cart displays edit options for configurable items. On save, item in cart is replaced by item, which has options, selected by customer.
<br>

For data consistency keeping, it makes sense to store selected options in `quote_product_option` table. They can be stored as JSON array.

### Stock Management
Add `salable_qty`, `stock_qty`, `manage_stock`, `stock_status` to `products` table
<br>
`salable_qty` is a quantity, which is available for reservations. It gets deducted on add to cart and increased on removal from cart.
<br>

`stock_qty` is an actual quantity of product in warehouse. It gets deducted on order shipment and increased on product return.
<br>

Validation: when user tries to add product to cart with greater qty, than `salable_qty`, it results in error message, 
which says, that requested qty is not available, and shows `salable_qty`. Custom exception, like RequestedQtyNotAvailable, can be created.
<br>

`manage_stock` option. Disables functionality of `salable_qty`, `stock_qty`, disables validations.
It depends on the store owner's decision and, after all, some products can be digital, which don't really need this.
<br>

`stock_status` flag. When `salable_qty` reaches 0, product becomes not salable. Or when store owner decides to set `stock_status` to 1
<br>

DeleteOldQuotesJob, which cleans old cart sessions, now it also should return reserved products. Or create DB trigger, which listens to quote deletions.

### Store product data in quote and order items
Product data can be changed time to time, product can be even deleted, but order history needs to be kept.
Quote and order items should keep product name, price, and selected option values (if options are implemented)
