## Getting Started

API version `V3` is based on a different approach compared to `V1`, new concepts have been designed for better management of web services.  
In this document, we have tried to introduce you to these concepts more easily and teach you how to develop them.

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
### Repositories

The Repositories layer in Laravel encapsulates database operations, providing a clean API for data access. It abstracts the underlying Eloquent ORM, promoting code organization and maintenance. Repositories enhance modularity by separating database logic from the application's core, facilitating unit testing and flexibility in data storage implementations. The `andersao/l5-repository` package extends Laravel's repository pattern, offering convenient tools for CRUD operations and query customization. Implementing repositories helps achieve a standardized and consistent approach to data manipulation in Laravel applications.

GitHub link:  
[https://github.com/andersao/l5-repository](https://github.com/andersao/l5-repository)  
