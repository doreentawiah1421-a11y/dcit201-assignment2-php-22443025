# DCIT 201 Assignment 2

## Student academic record

`StudentRecord` stores a student's name and course scores. Run the example with:

```sh
php index.php
```

In PHP, a `private` property can only be read or changed from inside its class.
A `readonly` property can be initialized only once and cannot be reassigned after
construction, although its value can be read wherever its visibility allows.

`$studentId` is public so callers can read the student's ID directly, and
`readonly` so it cannot be changed after the record is created. `$scores` is
private because scores must only be added through `addScore()`, which validates
course codes, score ranges, and duplicates before storing them.

## Products

The product hierarchy is in `Product.php`; run `php index.php` to see its
summaries, food expiry checks, discount, and inheritance checks.

`SmartPhone` can use `$this->name` because `name` is protected in `Product`,
which makes it available to subclasses. It cannot directly use `$this->sku`
because `sku` is private to `Product`; it must use the public `getSku()` method.

`Product::getSku()` is final, so an attempt to redefine it in `FoodItem` fails.
For example:

```php
class FoodItem extends Product
{
    public function getSku(): string
    {
        return 'custom';
    }
}
```

PHP reports:

```text
Fatal error: Cannot override final method Product::getSku()
```

The `final` modifier prevents child classes from replacing methods whose
behavior should remain consistent. `getSummary()` is also final. Subclasses add
their extra summary details with the protected `getSummaryDetails()` hook,
preserving the common base summary while adding expiry, warranty, and storage
information.

## Payment methods

`Payment.php` defines `PaymentMethod` and the four payment types. `checkout()`
asks the supplied object for its name and fee, so the same function produces
different results through polymorphism without checking the object's class.

To support a gift voucher, add a `GiftVoucher` class that implements
`PaymentMethod`, supplying its own `getName()` and `getFee()` behavior. The
existing `checkout()` function does not need to change; code that offers payment
choices may add the new object to its list.

## Report exports

`ReportExporter.php` contains the export contract and implementations. The
`export()` method is final because it defines the shared sequence: build the
header, export each row, and append the footer. `formatHeader()` and
`formatRow()` are abstract because each concrete exporter must provide its own
formatting while following that shared sequence.

The interface defines the public capabilities every exporter must provide
(`export()` and `getFileExtension()`). The abstract class implements the shared
export algorithm and stores the report title and date. The `Timestampable`
trait supplies the reusable timestamp formatting method. `saveReport()` writes
reports beneath `output/`; running `php index.php` prints both exports and
creates `output/lab-scores.csv` and `output/lab-scores.md`.