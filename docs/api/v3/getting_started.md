## Getting Started

API version `V3` is based on a different approach compared to `V1`, new concepts have been designed for better management of web services.  
In this document, we have tried to introduce you to these concepts more easily and teach you how to develop them.

---

### Command for make controller, repository, transformer for specific model

> php artisan make:v3 "App\Modules\Shop\Entities\Order"

---

In this version, two concepts called `Transformers` and `Repositories` are used. To understand more about what each of these parts is supposed to do, you can use the following pages.

*   [**Transformers**](transformers.md)
*   [**Repositories**](repositories.md)

---

### Transformers

In simple words, if we want to say what `Transformers` is, it is the same alternative to `Resources` in Laravel, **now with more features!**

In order to be able to use the structure of `Transformers`, we came to get help from `thephpleague/fractal` package, which requires you to have a relative mastery of this package.

GitHub link:  
[https://github.com/thephpleague/fractal](https://github.com/thephpleague/fractal)  
Website link:  
[http://fractal.thephpleague.com/](http://fractal.thephpleague.com/)


---

### APIBaseController

All api controller must extend this `APIBaseController` class. Conventional crud methods are implemented in this class.

One of these methods is the `keyValList` method, which is used for select2 plugin js.