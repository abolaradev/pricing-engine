# Laravel Pricing Engine

A flexible pricing engine for Laravel applications, designed to simplify selling price calculations, price adjustments, and price aggregation.

This package is built on top of [Brick\Money](https://github.com/brick/money), providing precise monetary calculations without relying on floating-point arithmetic.

## Installation

Install the package via Composer:

```bash
composer require abolaradev/pricing-engine
```

### Publish Configuration and Service Provider

Publish the package files using:

```bash
php abolaradev vendor:publish --tag=price
```

This command publishes the following files:

- `config/price.php` → `config/price.php`
- `PriceServiceProvider.php` → `app/Providers/PriceServiceProvider.php`

The published configuration file can be used to customize the package settings, while the service provider allows you to register custom currencies and configure package services.

### Configuration

The package provides a configuration file at `config/price.php`:

```php
return [
    'currency' => Currency::USD,

    'scale' => 2,

    'rounding_mode' => RoundingMode::HalfCeiling,

    'format_to_locale' => app()->getLocale(),
];
```

| Option | Description |
|---|---|
| `currency` | Default currency used for calculations |
| `scale` | Default number of decimal places |
| `rounding_mode` | Rounding mode used by Brick Money |
| `format_to_locale` | Locale used when formatting monetary values |

These values are used as defaults and can be overridden when creating price options.

---

## Creating Price Options

Use `Price::of()` to create a price and configure its properties, such as currency and decimal scale, before using it in price calculations.

```php
use Abolaradev\Price\Price;

$price = Price::of(5000);
```

### Available Methods

| Method | Description |
|---|---|
| `currency()` | Sets the currency using the package's `Abolaradev\Price\Enums\Currency` enum or by passing a currency code as a string. |
| `scale()` | Sets the number of decimal places used for the monetary amount. |
| `getAmount()` | Returns the original numeric amount as a string. |
| `getFormattedAmount()` | Returns the price amount formatted according to the configured locale and currency. |

### Example

```php
use Abolaradev\Price\Price;
use Abolaradev\Price\Enums\Currency;

// Using the package Currency enum
$price = Price::of(5000)
              ->currency(Currency::USD)
              ->scale(2);

// Using a currency code
$price = Price::of(5000)
              ->currency('AED');

// Get the original amount
$amount = $price->getAmount();

// Get the formatted price amount.
$formattedAmount = $price->getFormattedAmount();
```
---

## Selling Price

Use `Price::sell()` to calculate a product's selling price based on its cost price.

The method accepts an integer, a numeric string, or a price created using `Price::of()`.

```php
use Abolaradev\Price\Price;
use Abolaradev\Price\Enums\Currency;

// Create a price with specific settings
$price = Price::of(5000);

// or

$price = 5000;

// Calculate the selling price
$sellingPrice = Price::sell($price)
                     ->markup('15%')
                     ->getAmount();
```

### Available Methods

| Method | Description |
|---|---|
| `markup()` | Calculates profit as a percentage of the base price. |
| `margin()` | Calculates profit as a percentage of the final selling price. |
| `getAmount()` | Returns the final selling price as a numeric string. |
| `getFormattedAmount()` | Returns the final selling price formatted according to the configured locale and currency. |

#### Markup

`markup()` calculates profit based on the cost price.

Formula:

```text
Selling Price = Cost Price + (Cost Price × Markup Rate)
```

#### Margin

`margin()` calculates profit based on the desired selling price.

Formula:

```text
Selling Price = Cost Price / (1 - Margin Rate)
```

### Example

```php
use Abolaradev\Price\Price;
use Abolaradev\Price\Enums\Currency;

$price = Price::of(5000)
              ->currency(Currency::USD)
              ->scale(2);

$sellingPrice = Price::sell($price)
                     ->markup('15%');

// Get the final selling price
$amount = $sellingPrice->getAmount();

// Get the formatted selling price
$formattedAmount = $sellingPrice->getFormattedAmount();
```
---

## Price Calculations

Use `Price::calculate()` to apply additional pricing operations to an already established selling price.

All calculations are performed on the product's selling price, not its original cost price. You can apply taxes, fees, shipping costs, discounts, or custom increases and decreases.

The method accepts an integer, a numeric string, or a price created using `Price::of()`.

```php
use Abolaradev\Price\Price;
use Abolaradev\Price\Enums\Currency;

// Create the selling price
$sellingPrice = Price::of(5000);

// or

$sellingPrice = 5000;

// Apply additional calculations
$calculation = Price::calculate($sellingPrice);
```

### Available Methods

| Method | Description |
|---|---|
| `tax()` | Adds tax to the selling price. |
| `fee()` | Adds an additional fee to the selling price. |
| `shippingCost()` | Adds shipping costs to the selling price. |
| `discount()` | Applies a discount to the selling price. |
| `increase()` | Applies a custom increase to the price. Accepts an operation key as the first argument and a numeric or percentage value as the second argument. |
| `decrease()` | Applies a custom decrease to the price. Accepts an operation key as the first argument and a numeric or percentage value as the second argument. |
| `getAmount()` | Returns the final amount after all applied calculations as a numeric string. |
| `getFormattedAmount()` | Returns the final amount formatted according to the configured locale and currency. |


### Example

```php
use Abolaradev\Price\Price;
use Abolaradev\Price\Enums\Currency;

$sellingPrice = Price::of(5000)
                     ->currency(Currency::USD)
                     ->scale(2);

$calculation = Price::calculate($sellingPrice)
                    ->tax('9%')
                    ->fee(500)
                    ->shippingCost(1000)
                    ->discount('5%')
                    ->increase('insurance', 300)
                    ->decrease('special_discount', '2%');

// Get the final amount
$amount = $calculation->getAmount();

// Get the formatted final amount
$formattedAmount = $calculation->getFormattedAmount();
```



---
## Price Breakdown

The `breakdown()` method provides a detailed overview of the entire pricing calculation, including the initial price, applied taxes, fees, discounts, shipping costs, custom adjustments, and final price.

It returns an instance of `Abolaradev\Price\Collections\PriceBreakdownCollection`, allowing you to access individual calculation results through dedicated methods.

### Example

```php
use Abolaradev\Price\Price;
use Abolaradev\Price\Enums\Currency;

$price = Price::of(5000);

$breakdown = Price::calculate($price)
                  ->tax('9%')
                  ->fee(500)
                  ->shippingCost(1000)
                  ->discount('5%')
                  ->breakdown();
```

### Available Collection Methods

The `PriceBreakdownCollection` provides the following methods to retrieve individual price breakdowns:

| Method | Description |
|---|---|
| `getInitialPrice()` | Returns the initial price. |
| `getTax()` | Returns the tax amount. |
| `getFee()` | Returns the fee amount. |
| `getShippingCost()` | Returns the shipping cost. |
| `getDiscount()` | Returns the discount amount. |
| `getProfit()` | Returns the profit amount. |
| `getMarkup()` | Returns the markup amount. |
| `getMargin()` | Returns the margin amount. |
| `getFinalPrice()` | Returns the final price after all calculations. |
| `getAmount()` | Returns the final amount after all applied calculations as a numeric string. |
| `getFormattedAmount()` | Returns the final amount formatted according to the configured locale and currency. |


Each method that retrieves an individual breakdown returns a `PriceBreakdown` object, which provides access to its monetary details.

### Accessing Breakdown Details

You can retrieve the amount and formatted amount of each operation using `getAmount()` and `getFormattedAmount()`.

```php
// Get individual breakdown amounts
$initialPrice = $breakdown->getInitialPrice()->getFormattedAmount();

$tax = $breakdown->getTax()->getFormattedAmount();

$fee = $breakdown->getFee()->getFormattedAmount();

$shippingCost = $breakdown->getShippingCost()->getFormattedAmount();

$discount = $breakdown->getDiscount()->getFormattedAmount();

$finalPrice = $breakdown->getFinalPrice()->getFormattedAmount();
```


### Converting to Collection

As mentioned earlier, the `breakdown()` method returns an instance of `Abolaradev\Price\Collections\PriceBreakdownCollection`, whose items are instances of `Abolaradev\Price\Data\PriceBreakdown`.

You can use the `toCollection()` method on the breakdown to convert each `PriceBreakdown` object into a Laravel collection containing its individual price properties.

After conversion, the following methods are available on each collection item:

| Method | Description |
|---|---|
| `getAmount()` | Returns the numeric price amount. |
| `getFormattedAmount()` | Returns the formatted price amount. |
| `getScale()` | Returns the number of decimal places. |
| `getCurrencyCode()` | Returns the currency code. |
| `getCurrencyName()` | Returns the currency name. |

### Example

```php
use Abolaradev\Price\Price;

$breakdown = Price::calculate(5000)
                  ->tax('9%')
                  ->discount('5%')
                  ->breakdown();

// Convert breakdown items into Laravel collections
$collection = $breakdown->toCollection();

// Access individual price properties
$initialPrice = $collection->getInitialPrice()->getFormattedAmount();

$tax = $collection->getTax()->getAmount();

$currencyCode = $collection->getFinalPrice()->getCurrencyCode();

$scale = $collection->getFinalPrice()->getScale();
```

This conversion can be particularly useful when working with Livewire components, as Livewire component properties support specific data types and may not directly support custom objects such as `Abolaradev\Price\Data\PriceBreakdown`.

Converting the breakdown items into Laravel collections containing simple values makes them easier to work with in Livewire component properties.


This is useful when working with price details as collection data, for example when passing the results to a Livewire component.

---

## Price Aggregator

`Price::aggregate()` allows you to aggregate multiple price breakdown collections into a single result.

This is useful when you need to combine price calculations from multiple products or other pricing operations.

```php
$productOne = Price::calculate(5000)
                   ->tax('9%')
                   ->breakdown();

$productTwo = Price::calculate(8000)
                   ->tax('9%')
                   ->breakdown();

$aggregated = Price::aggregate($productOne, $productTwo);
```

The package uses `PriceAggregator` to combine corresponding monetary values while preserving the currency and monetary precision.

**Note:** Monetary values with different currencies cannot be aggregated directly.

---

## PercentageFormatter


The `PercentageFormatter` service provides a convenient way to convert decimal values into percentage strings.

This is useful when working with percentage-based pricing operations such as `markup()`, `margin()`, `discount()`, and `tax()`, which accept percentage values.

Use `toPercentage()` to convert a decimal value into a percentage string before passing it to these methods.


### Convert Decimal to Percentage

```php
use Abolaradev\Price\Services\PercentageFormatter;

$markup = PercentageFormatter::toPercentage('0.2');    // 20%
$discount = PercentageFormatter::toPercentage('0.1569'); // 15.69%

$sellingPrice = Price::sell(5000)
                     ->markup($markup);

$calculation = Price::calculate($sellingPrice->getAmount())
                    ->discount($discount)
                    ->getAmount();
```

---

## Working with Eloquent Models

You can calculate and store a product's selling price when creating or updating a product.

For example, consider a `products` table with `base_price` and `sell_price` columns.

```php
use Abolaradev\Price\Price;
use App\Models\Product;

$basePrice = 50000;
$markup = '15%';

Product::create([
    'name' => 'Sample Product',
    'base_price' => $basePrice,
    'sell_price' => Price::sell($basePrice)
                         ->markup($markup)
                         ->getAmount(),
]);
```

The calculated selling price is stored in the database and can later be used for cart and checkout calculations.

```php
$finalPrice = Price::calculate($product->sell_price)
                   ->tax('9%')
                   ->discount('5%')
                   ->getAmount();
```

This approach keeps product pricing separate from checkout calculations.



### HasFormattedPrices Trait

The `Abolaradev\Price\Traits\HasFormattedPrices` trait provides the `formattedAmount()` method to simplify formatting price attributes in Eloquent models.

Define an accessor for the attribute you want to format and return the result of `formattedAmount()`:

```php
namespace App\Models;

use Abolaradev\Price\Traits\HasFormattedPrices;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFormattedPrices;

    protected function basePrice(): Attribute
    {
        return $this->formattedAmount();
    }
}
```

---

## Currency Management

You can specify a currency for a price using either its currency code as a string or one of the predefined cases in the `Abolaradev\Price\Enums\Currency` enum.

### Using the Currency Enum


The package provides a `Currency` enum covering currencies from countries around the world, including `USD`, `EUR`, `AED`, `IRR`, and ...


```php
use Abolaradev\Price\Price;
use Abolaradev\Price\Enums\Currency;

$price = Price::of(5000)
              ->currency(Currency::USD);
```

### Using Currency Codes

You can also specify a currency by passing its code as a string:

```php
$price = Price::of(5000)
              ->currency('USD');
```

### Registering Custom Currencies

To register a custom currency, use the `CurrencyManager` service in the `register()` method of the published `App\Providers\PriceServiceProvider.php`.

```php
use Abolaradev\Price\Services\CurrencyManager;

public function register(): void
{
    CurrencyManager::register(
        currencyCode: 'USDT',
        currencyName: 'Tether',
        defaultFractionDigits: 2,
    );
}
```

Once registered, you can use the custom currency by passing its code as a string:

```php
$price = Price::of(5000)
              ->currency('USDT');
```

### Currency Configuration

You can also set a custom currency as the default currency in `config/price.php` by specifying its code:

```php
'currency' => 'USDT',
```

---

## License

This package is open-sourced software licensed under the [MIT license](LICENSE).
If you find this package useful, please don't forget to give it a ⭐ on GitHub. ❤️

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) for information on how to report security vulnerabilities.

## Credits

* [abolaradev](https://github.com/abolaradev)

* [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
