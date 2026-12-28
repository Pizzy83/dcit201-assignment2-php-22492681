Campus Shop

Requires PHP 8.0 or later (constructor property promotion).

 Run

```
php index.php
```

Why SmartPhone can use $this->name but not $this->sku

$name is protected, so it is visible inside `Product` and in every class that
extends it, including indirect subclasses such as `SmartPhone`
(SmartPhone -> ElectronicItem -> Product).

`$sku` is `private`, so only code written inside `Product` can access it. The
SmartPhone object still holds the SKU, but SmartPhone's own code cannot read
the property directly. 

 Trying to override getSku() in FoodItem

Code added to FoodItem:

```php
public function getSku(): string
{
    return 'FOOD';
}
```

Error (PHP 8.3):

```
PHP Fatal error:  Cannot override final method Product::getSku() in /tmp/shop/FoodItem.php on line 27
```

getSku() is declared final in Product, so subclasses inherit it but cannot
replace it. PHP rejects the class while loading it, and the script stops. This
guarantees that every product reports the SKU it was created with. The method
was removed so that the program runs.
