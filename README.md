test1
<p  align="center"><a  href="https://7learn.com"  target="_blank"><img  src="https://s.7learn.com/themes/slt/assets/pics/logo.svg"  width="400"  alt="7learn Logo"></a></p>

  

# Table of content

- [Table of content](#table-of-content)
- [Up and Running](#up-and-running)
  - [Requirements](#requirements)
  - [Install docker](#install-docker)
  - [Install docker compose](#install-docker-compose)
  - [Install project](#install-project)
    - [Run the project](#run-the-project)
    - [Down the project](#down-the-project)
    - [Run the artisan commands](#run-the-artisan-commands)
- [Signatures](#signatures)
<<<<<<< HEAD
  - [Enum](#enum)
    - [Declaring cases](#declaring-cases)
      - [Spacing](#spacing)
      - [Naming](#naming)
    - [toPersian()](#topersian)
    - [PersianList()](#persianlist)
  - [Controller](#controller)
  - [Exception](#exception)
  - [Validation](#validation)
  - [Entity filter](#entity-filter)
  - [Js Standard (JSS)](#js-standard-jss)
    - [1: data-jsc="ajax-form" for onsubmit event.](#1-data-jscajax-form-for-onsubmit-event)
    - [2: data-jsc="ajax-form-onChange" for onchange event.](#2-data-jscajax-form-onchange-for-onchange-event)
    - [2: data-jsc="ajax-request" for onclick event.](#2-data-jscajax-request-for-onclick-event)
    - [NOTE:](#note)
  - [Vue js](#vue-js)
  - [Utilities](#utilities)
  - [BaseResourceTransformer](#baseresourcetransformer)
    - [Url parser](#url-parser)
    - [CKEditor](#ckeditor)
    - [Switcher](#switcher)
  - [CTO-laws - قوانین دادخواه](#cto-laws---قوانین-دادخواه)
  - [code-checkers](#code-checkers)
  - [Cron job commands](#cron-job-commands)
- [mg_route](#mg_route)

# Up and Running
7learn project is dockerized and for running on your machine you need to install docker first and run the command below

to be able to work on the project

## Requirements
````
Node.js: >=18.0.0

npm: >=8.0.0

php: >=8.1

composer: >=2.1.0

docker: >=20.10.0
````

## Install docker
As mentioned previously you need to install docker, in the following content you will find links that guids you to

install docker on your prefer machine:           

[Install on ubuntu](https://www.digitalocean.com/community/tutorials/how-to-install-and-use-docker-on-ubuntu-20-04)

[Install on mac](https://docs.docker.com/desktop/install/mac-install)

Install on windows - wait! واقعا میخوای روی ویندوز داکر نصب کنی؟!! برنامه‌نویس باید لینوکس باشه

## Installation and Setup Guide
To set up and run the project locally, follow the steps below. Ensure you have Docker and the necessary dependencies installed on your system before proceeding.

### Clone the Project and Navigate to Its Directory
   Replace /your-path/project with the actual path where you want to clone the project.

```shell
cd /your-path/project
```

### Set Up the Environment File

Copy the example .env file to create the required configuration file.

```shell
copy .env.example .env
```

### Build and Start Docker Containers

Use the following commands to build and start the Docker containers:

```shell
docker compose build
docker compose up -d 
```

Verify all services are running properly:

```shell
docker compose ps # check all services are OK
```

### Install PHP Dependencies

Run the following command inside the lsp_app container to install PHP dependencies:

```shell
docker exec -it -u root lsp_app composer install
```

Note: When prompted for a GitHub token, provide your token here. Tokens are required to install specific dependencies.

### Install Node.js Dependencies and Build Assets

Install Node.js dependencies and build the frontend assets using the following commands:

```shell
docker exec -it lsp_node npm install
docker exec -it lsp_node npm run build
```

### Initialize the Project 
 
Run the initialization command to set up the project:

```shell
php artisan init:project
```

### Access the Project
The project should now be accessible at: `http://localhost:8080`

The web server's HTTP port is configured in the .env file. Adjust it as necessary.

### Use the Default User Seed File
   Default user data is included in the seed file. You can find it at:

```shell
less database/seeders/UsersSeeder.php
```

### Summary
By completing these steps, the project will be fully set up and ready for use. For any issues during the installation process, please refer to the project's documentation or contact the maintainer.

### Run the artisan commands

For running your artisan command you need to add some extra prefix to your commands that you used to enter.

```shell

docker exec lsp_app php artisan route:list

```

as it's clear you need to add ``docker exec lsp_app`` at the beginning of your command because we are using docker!

  

# Signatures

In the development process lots of signatures are declared, and it's necessary to know in order to have clean and readable code all over the source code.

  

## Enum

You might use enums in your source code, and you may wonder if there is any signature to follow in order to have readable code, here are some signature that we came to conclusion to use them in our code.

  

### Declaring cases

  

#### Spacing

Be sure there is not any space between your cases, and they are all under each other.

Instead of this:

  

```php

enum  ProductAccessType: int

{

case Subscriber = 1;

case Private = 2;

case Organization = 3;

case Interview = 4;

}

```

Do this:

```php

enum  ProductAccessType: int

{

case Subscriber = 1;

case Private = 2;

case Organization = 3;

case Interview = 4;

}

```

  

#### Naming

The first alphabet of every case should start upper case, like ``Active`` Not ``active``

  

### toPersian()

It's possible to translate your enum cases to persian when you want to display them to users and all you need to do is to follow the code bellow.

  

```php

enum  ProductAccessType: int

{

case Subscriber = 1;

case Private = 2;

case Organization = 3;

case Interview = 4;

}

```

Imagine that we have the enum above and we want to have the persian value of them as well.

  

```php

enum  ProductAccessType: int

{

case Subscriber = 1;

case Private = 2;

case Organization = 3;

case Interview = 4;

  

public  function  toPersian(): string

{

return  match ($this) {

self::Subscriber =>  'خریداران محصول',

self::Private =>  'خصوصی',

self::Organization =>  'درون سازمانی',

self::Interview =>  'قبول شدگان مصاحبه',

};

}

}

```

The ``return type`` must be declared, as you can see here is string, also we use ``match`` that is introduced in php 8.0 in order to have readable and simple code.

  

### PersianList()

You may want to return all the cases in persian, basically it's possible to have all cases with name and value with ``ProductAccessType::cases()`` but if you want the to have in persian you have follow these two steps bellow.

  

* Add ``toPersian()`` method

* use ``EnumHasPersianListTrait`` trait

  

let me give you a sample code.

  

```php

enum  ProductAccessType: int

{

use  EnumHasPersianListTrait;

  

case Subscriber = 1;

case Private = 2;

case Organization = 3;

case Interview = 4;

  

public  function  toPersian(): string

{

return  match ($this) {

self::Subscriber =>  'خریداران محصول',

self::Private =>  'خصوصی',

self::Organization =>  'درون سازمانی',

self::Interview =>  'قبول شدگان مصاحبه',

};

}

}

```

As you can see the trait is used in the enum and if you want to have the persian list of your cases you just need to call ``persianList()`` statically

  

```php

ProductAccessType::persianList()

```

  

## Controller

  

## Exception

  

## Validation

  

## Entity filter

  

## Js Standard (JSS)

you can send ajax request by following methods:

  

### 1: data-jsc="ajax-form" for onsubmit event.

### 2: data-jsc="ajax-form-onChange" for onchange event.

- data-after-success: You can specify what happens after receiving a response (required)

- replace: You can update a part of the page, You must send the html with the response.

- hide-modal: You can close closest modal.

- refresh: You can refresh or redirect page.

- hide-form: You can hide current form.

- reset: You can reset inputs value in the current form.

- data-target: you can specify which section should be changed when data-after-success is replace. (optional)

  

Sample:

```php

<form  method="POST"  action=""  data-jsc="ajax-form"  data-after-success="refresh">

@csrf

// If you do not use this parameter, the page will be refreshed when data-after-success is refresh.

<input  type="hidden"  name="backurl"  value="">

// if you have attachmentFile you most add api_key parameter.

<input  type="hidden"  name="api_key"  value="{{ generateStorageJWTToken(auth()->id()) }}">

</form>

````

### 2: data-jsc="ajax-request" for onclick event.

- data-after-success: You can specify what happens after receiving a response (required)

- replace: You can update a part of the page, You must send the html with the response.

- like: This action defined for only like button

- refresh: You can refresh or redirect page.

- data-target: you can specify which section should be changed when data-after-success is replace. (optional)

- data-ajax: You can specify required parameters in json format. (required)

- data-confirm: You can specify whether confirmation, You should set this parameter to 1 (optional)

- data-backurl: if you set this attribute page redirect to your url when data-after-success is refresh. (optional)

  

Sample:

```php

<a href="#" data-jsc="ajax-request" data-after-success="replace" data-target="#request-content"

data-ajax='{"route": "{{ route('uikit.response') }}"}'>Run</a>

```

  

### NOTE:

You can also visit /uikit page and see the rest of the standards.

The rest are very simple, and you can use them by looking at the examples.

  
  

## Vue js

  

## Utilities


## BaseResourceTransformer
A custom resource has been created for the Blade side, which closely same Laravel's resources.

Always append "Transformer" to the end of the names of resources that extend this class.

How to use
```php
class OrderResourceTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'payment_status' => $this->payment_status,
            'shipment_method' => $this->shipment_method,
            'code' => $this->code,
            'pay_amount' => $this->pay_amount,
            'shipment_tracking_code' => $this->shipment_tracking_code,
            'current_status_id' => $this->current_status_id,
            'address' => Address::toString($this->address),
            'user' => $this->resource->relationLoaded('user') ? $this->user : null,
            'cart' => CartResourceTransformer::make($request, $this->cart),
            'payment' => $this->resource->relationLoaded('payment') ? $this->payment : null,
        ];
    }
}
```

Call in controller

for collection of model
```php
$orders = OrderResourceTransformer::collection($request, $orders);
```
for single of model
```php
CartResourceTransformer::make($request, $this->cart)
```
To check if relations are loaded, you can use this method.
```php
$this->resource->relationLoaded('user')
```

You can use the utilities in your source code.

### Url parser

You can use this tool to generate the urls you need.

```php

use App\Modules\CMS\Entities\Post;

use App\Core\General\Utilities\UrlParser;

  

$post = Post::query()->find(1);

$url = 'https://your-site.com/{{id}}-{{slug}}';

  

echo  UrlParser::parse($post, $url);

  

// Output

// https://your-site.com/1-post-slug

```

### CKEditor

The rich text editor for every use case.<br />
For example see /ckeditor page.

```html

<!--Main CKEditor-->
<textarea name="content" class="editor"></textarea>

<!--Mini CKEditor-->
<textarea name="content" class="mini-editor"></textarea>

```

### Switcher
To use switcher you need to make a copy of the switcher-databases.example file and rename it to switcher-databases.php and fill it with your database information.
Then you can copy it to everywhere you want. After that you should set the path of the switcher-databases.php file in the .env file.<br />
For example set ```SWITCHER_DATABASES_CONFIG_FILE="databases.php"``` in .env <br />

Then you can use the switcher in ```core/switcher/index``` route. </br>

Notice: Remember to clear cache after changing the switcher file.

## mg_route
رپری برای روت‌های ورژن 3 نوشته شده که برای نمایش صفحات وب قابل استفاده است
برای مثال در منو وصول مطالبات روت ورژن 3 که برای api نوشته شده کال میشود و دیتای ان به صفحه‌ای که به رپر داده شده پاس داده می‌شود
نمونه کد:
```php
	V3RoutesAdaptor::createRoute(
		'GET',
		'list',
		\App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Admin\CartController::class,
		'index',
		'modules.salesflow.invoice.list',
		function () {
			$filters = [
				'search' => 'type:2,3;',
				'searchFields' => 'type:in;',
				'searchJoin' => 'and',
				'includes' => 'creator,user,coupon,items.entity,payments.comments',
				'withCount' => 'items',
				'orderBy' => 'created_at',
				'sortedBy' => 'desc'
			];

			if (request()->filled('date')) {
				$filter = request('date');
				if ($filter === 'today') {
					$filters['orderBy'] = 'payments|due_date';
					$filters['search'] .= 'payments.due_date:'.now()->endOfDay()->toDateTimeLocalString();
					$filters['searchFields'] .= 'payments.due_date:<';
				} elseif ($filter === 'behind') {
					$filters['orderBy'] = 'payments|due_date';
					$filters['search'] .= 'payments.due_date:'.now()->startOfDay()->toDateTimeLocalString();
					$filters['searchFields'] .= 'payments.due_date:<';
				} elseif ($filter === 'new') {
					$filters['orderBy'] = 'created_at';
					$filters['search'] .= 'created_at:'.now()->subDay()->toDateTimeLocalString();
					$filters['searchFields'] .= 'created_at:>';
				}
			}

			return $filters;
		}
	)->name('list');
```

## CTO-laws - قوانین دادخواه 

 1. تنها جایی که اجازه دارید از متدهای استاتیک استفاده کنید:
	 - Enum
	 - Utilities
2. متد private در کنترلرها ممنوع است. هرجا حس کردید به چنین متدی نیاز دارید قطعا به یکی از سه گزینه زیر به عنوان جایگزین نیاز دارید:

	- Utility
	- Service
	- Criteria
	- Method of repository
	- Resource (transformer)
3. اگر فقط یک کار یا فقط یه جنس از کار قرار است انجام شود باید از یوتیلیتی استفاده کنید.
4. اگر بیش از یک کار یا مجموعه‌ای از کارها باید انجام شود تا به نتیجه مورد نظر برسیم باید یک سرویس بنویسید.
5. اگر مایریشنی برای یونیک کردن یک فیلد یا ایجا کلید خارجی نوشتید حتما باید قبل از آن یک مایگریشن بنویسید که داده‌ها را بررسی صحت سنجی و در صورت نیاز اصلاح کند.  
6. هر مرج ریکوئست باید توسط code owner آن ریویو و تایید شود. اگ مالک کد آن را تایید نکند من هم آن را ریویو نخواهم کرد.
7. هر کامند جدیدی نوشته شد باید کار آن و نحوه استفاده از آن را در فایل README بنویسید.
8. هر ای پی آی جدیدی اضافه شد باید آن را به پستمن تیمی اضافه کنید و برای آن مثال هم ایجاد کنید.
9. اگر فیلد جدیدی به جدولی اضافه کردید و نیاز بود این فید کلید خارجی باشد باید ۲ مایگریشن بنویسید و در اولی فیلد را ایجاد کنید در دومی رفرنس را بزنید.
10. حتما قبل از پوش کردن کدهای جدید خود را لینت کنید.
11. عدم محاسبه منطق کسب و کار (محاسبه درصد و تعیین وضعیت) مستقیماً در کنترلر 
12. عدم دستکاری مستقیم مدل در کنترلر
13. رعایت Single Responsibility Principle


## code-checkers
این بخش سه قسمت اصلی دارد:
1. linters
2. formatters
3. churn checker

که همگی با کامند زیر اجرا میشود:

```
php artisan code:run-all
```

این کامند به صورت پیشفرض ابتدا فایل هایی که تغییر کرده اند ولی هنوز به گیت اضافه نشدند را چک میکند
یعنی اگر شما ‍`git status` زدید و لیستی از فایلها رو دیدید این کامند هم روی همان فایل ها اجرا میشود.

اما اگر این لیست خالی باشد لیست تغییرات آخرین کامیت انجام شده را بررسی میکند.

اگر بخواهید این کامند روی یک فایل یا یک دایرکتوری خاص اجرا شود و رفتار پیشفرض خودش را نداشته باشد میتوانید به شکل زیر از آن استفاده کنید:

```
php artisan code:run-all path YOUR_DIR_OR_FILE_PATH
```
## Cron job commands
```
task:register-payment-info → daily
task:dispatch-abandoned → daily
task:dispatch-backlogs → daily
task:fetch-user-id → daily
payment:register-document → daily
topics:set-community → every 2 daily
notification:scan → everyMinute
notification:retry-failed → hourly
job-position:fetch → daily at 06:00
task:fix-call-conflict → everyTenMinutes
task:delayed-monitoring → everyThirtyMinutes
workflow:excel_delete → everyTwoHours
shortlink:create-for-entities → everyTwoMinutes
support:close-old-topic → daily
```

## Vue js
- generate ziggy.js file by running `php artisan ziggy:generate resources/assets/js/ziggy.js`
- add ziggy.js file to the resources/assets/js/ziggy.js
