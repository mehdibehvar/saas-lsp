# 📝استفاده از کامپوننت آپلودر(v-uploader/generalUploader)

## بطور نرمال و در شرایط عادی ، لاجیک و استفاده از ریپسانس آپلودر درون خودش هندل شده است یعنی اگر نیاز است که فایلی اپلود شود ، صرفا از کامپوننت اپلودر در بلید یا کامپوننت های vue.js استفاده میشود و آپلودر مد نظر ، قابل استفاده خواهد بود که این مورد حالت اغلب استفاده ها است

## به هنگامی که نیاز است از ریسپانس آپلودر در خارج از خود کامپوننت استفاده شود :

### 1.هنگامی که صرفا میخواهیم بک گراند تگ img یا مثلا div ایی را تغییر بدیم ، در این صورت ، مگانیزمی که در نظر گرفته شده است این است که به کامپوننت آپلودر ، المنت تارگت شده برای تغییر بک گراند را در قالب پراپس(image-target-element) پاس داده و همان اسم کلاس را به المنت مد نظر هم به عنوان کلاس اساین میکنیم

#### نمونه :

\*.blade.php

```html
<v-uploader
  image-target-element=".uploder-target1"
  :simple-uploader="true"
  entity-type="cms_hooks"
  entity-id="3"
  uploader-text="1آپلود لوگو"
  thumb-class="full-width"
  key-name="documents"
>
</v-uploader>
<div>
  <img class="uploder-target1" src="" />
</div>
```

### نمونه این مورد را میتوان در `http://localhost:8080/uikit` تحت عنوان "image target " مشاهده کرد

### 2.هنگامی که نیاز است که از باقی مقادیر ریسپانسی (نه فقط عکس) که از اپلودر دریافت میکنیم هم در خارج از کامپوننت اپلودر استفاده کنیم ، در این صورت از روش custom event استفاده شده است که با فایر کردن 3 ایونت خاص با نام های startupload , uploaded و endupload ، میتوان به ریسپانس برگردانده شده لیسن کرد و عملیات مد نظر را با تمام داده هایی که از اپلودر به ما برگردانده میشود ، انجام داد.

#### نمونه :

\*.blade.php

```html
<div class="row fn-listener-target-element-sample">
  <div class="col-4">
    <v-uploader
      :simple-uploader="true"
      listener-target-element=".fn-listener-target-element-sample"
      entity-type="cms_hooks"
      entity-id="3"
      uploader-text="آپلودر برای استفاده دیتا در خارج از کامپوننت آپلودر"
      thumb-class="full-width"
      key-name="documents"
    >
    </v-uploader>
  </div>

  <div class="col-4 inject-sample"></div>
</div>
```

.js

```javascript
$('.fn-listener-target-element-sample .inject-sample').append(
  `<div class="col-12 mt-3">
    <a
      class="btn-success w-100 sm"
      target="_blank"
      href="${e.detail.media.url}"
    ><span class="text-primary">دانلود </span>: ${e.detail.media.name}</a>
    <p> <span class="text-primary">url</span>: ${e.detail.media.url}</p>
    <p> <span class="text-primary">id</span>: ${e.detail.media.id}</p>
    <p><span class="text-primary">collection_name</span>: ${e.detail.media.collection_name}</p>
    <p><span class="text-primary">mime_type</span>: ${e.detail.media.mime_type}</p>
  </div>`,
);
```

### نمونه این مورد را میتوان در `http://localhost:8080/uikit` تحت عنوان "target element through custom event" مشاهده کرد
