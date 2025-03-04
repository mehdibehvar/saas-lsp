# راهنمای استفاده از V3RoutesAdaptor

این یوتیلیتی امکان ترکیب چندین کنترلر V3 را در یک route فراهم می‌کند و خروجی آنها را در یک view واحد نمایش می‌دهد. هدف اصلی این یوتیلیتی تفکر SPA است تا در آینده بتوان به راحتی به فریمورک‌هایی مانند React یا Vue مهاجرت کرد.

## نحوه استفاده

برای استفاده از این یوتیلیتی، در فایل `mg_route` باید متد `createRoute` را به شکل زیر فراخوانی کنید:

```php
V3RoutesAdaptor::createRoute(
    method: 'GET',                         // متد HTTP
    controllers: new V3RouteControllerCollection([...]),  // کالکشن کنترلرها
    url: 'your/route/path',        // مسیر route
    viewPath: 'path.to.your.view'  // مسیر view
)
```

### پارامترهای ورودی
- `method`: متد HTTP مورد نظر (GET, POST, PUT, DELETE, ...)
- `controllers`: مجموعه‌ای از کنترلرهایی که باید اجرا شوند
- `url`: آدرس مسیر (مثال: 'products' یا 'products/{id}')
- `viewPath`: مسیر فایل blade برای نمایش خروجی (مثال: 'products.index')

## تعریف کنترلرها با V3RouteControllerDTO

هر کنترلر باید در قالب یک `V3RouteControllerDTO` تعریف شود که شامل این موارد است:

- `controller`: نام کلاس کنترلر
- `controllerMethod`: نام متد کنترلر که باید فراخوانی شود
- `controllerMethodArgs`: پارامترهای ورودی متد کنترلر (اختیاری)
- `v3Params`: پارامترهای اضافی برای تغییر request (اختیاری)

### مثال‌های کاربردی

1. **کنترلر ساده برای نمایش لیست:**
```php
new V3RouteControllerDTO(
    controller: UserController::class,
    controllerMethod: 'index'
)
```
این مثال ساده‌ترین حالت استفاده است که فقط متد index را فراخوانی می‌کند.

2. **کنترلر با پارامترهای دینامیک:**
```php
new V3RouteControllerDTO(
    controller: ProductController::class,
    controllerMethod: 'show',
    controllerMethodArgs: function() {
        return [
            request()->route('id'),
            request()
        ];
    }
)
```
اینجا منظور از پارامتر ها اون مواردی هستند که توی متد های کنترلر به عنوان ورودی الزامی هستند و دقیقا به ترتیب هر چیزی در این بخش قرار بدید توی متد کنترلر تون قرار میگیره

3. **کنترلر با فیلترهای v3:**
```php
new V3RouteControllerDTO(
    controller: SearchController::class,
    controllerMethod: 'index',
    v3Params: function() {
        $filters = request()->all();
        
        if (request()->filled('search')) {
            $search = request('search');
            $filters['search'] = "title:$search;description:$search";
            $filters['searchFields'] = "title:like;description:like";
        }
        
        return $filters;
    }
)
```
شما توی پارامتر v3Params میتونید به هر شکلی که نیاز دارید فیلتر های v3 رو با توجه به سناریو و کانتکستی که میخواید استفاده کنید تعریف بکنید


