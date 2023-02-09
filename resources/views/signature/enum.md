# Enum signature
You might use enums in your source code, and you may wonder if there is any signature to follow in order to have readable code, here are some signature that we came to conclusion to use them in our code.

## Declaring cases

### Spacing
Be sure there is not any space between your cases, and they are all under each other.
Instead of this:

```php
enum ProductAccessType: int
{
    case Subscriber = 1;
    
    case Private = 2;
    
    case Organization = 3;
    
    case Interview = 4;
    
}
```
Do this:
```php
enum ProductAccessType: int
{
    case Subscriber = 1;
    case Private = 2;
    case Organization = 3;
    case Interview = 4;
}
```

### Naming
The first alphabet of every case should start upper case, like ``Active`` Not ``active``

## toPersian()
It's possible to translate your enum cases to persian when you want to display them to users and all you need to do is to follow the code bellow.

```php
enum ProductAccessType: int
{
    case Subscriber = 1;
    case Private = 2;
    case Organization = 3;
    case Interview = 4;
}
```
Imagine that we have the enum above and we want to have the persian value of them as well.

```php
enum ProductAccessType: int
{
    case Subscriber = 1;
    case Private = 2;
    case Organization = 3;
    case Interview = 4;

    public function toPersian(): string
    {
        return match ($this) {
            self::Subscriber => 'خریداران محصول',
            self::Private => 'خصوصی',
            self::Organization => 'درون سازمانی',
            self::Interview => 'قبول شدگان مصاحبه',
        };
    }
}
```
The ``return type`` must be declared, as you can see here is string, also we use ``match`` that is introduced in php 8.0 in order to have readable and simple code.

## PersianList()
You may want to return all the cases in persian, basically it's possible to have all cases with name and value with ``ProductAccessType::cases()`` but if you want the to have in persian you have follow these two steps bellow.

* Add ``toPersian()`` method
* use ``EnumHasPersianListTrait`` trait

let me give you a sample code.

```php
enum ProductAccessType: int
{
    use EnumHasPersianListTrait;

    case Subscriber = 1;
    case Private = 2;
    case Organization = 3;
    case Interview = 4;

    public function toPersian(): string
    {
        return match ($this) {
            self::Subscriber => 'خریداران محصول',
            self::Private => 'خصوصی',
            self::Organization => 'درون سازمانی',
            self::Interview => 'قبول شدگان مصاحبه',
        };
    }
}
```
As you can see the trait is used in the enum and if you want to have the persian list of your cases you just need to call ``persianList()`` statically

```php
ProductAccessType::persianList()
```
