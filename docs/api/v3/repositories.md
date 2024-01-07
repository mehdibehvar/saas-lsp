# Repositories Layer and Criteria Files

## Introduction

In Laravel development, the Repositories layer and Criteria files serve as a powerful combination for managing data retrieval and manipulation. The `andersao/l5-repository` package is commonly employed to implement the Repositories layer, providing a convenient way to separate database operations from the rest of the application.

## Why Repositories?

Repositories help abstract the data access layer, allowing for better code organization and maintenance. The `andersao/l5-repository` package extends Laravel's Eloquent ORM, providing a set of tools to create, read, update, and delete records in a consistent manner.

## Installation of andersao/l5-repository

To get started with `andersao/l5-repository`, you need to install the package using Composer:

```bash
composer require andersao/l5-repository
```
After installation, you can set up repositories for your models.

### Creating Repositories
Repositories are classes that encapsulate the logic for interacting with the database. They provide a clean and consistent API for data access. Below is an example of a UserRepository using `andersao/l5-repository`:

```php
<?php

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use App\Models\User;

class UserRepositoryEloquent extends BaseRepository implements UserRepository
{
    public function model()
    {
        return User::class;
    }
}

```
In this example, `UserRepositoryEloquent` extends `BaseRepository` and specifies the `User` model.

### Utilizing Repositories in Services or Controllers
Once you have created your repositories, you can use them in services or controllers to perform database operations. For example:

```php
<?php

use App\Repositories\UserRepository;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getUserById($id)
    {
        return $this->userRepository->find($id);
    }
}

```
Here, the `UserService` class utilizes the `UserRepository` to retrieve a user by ID.

### Criteria Files

Criteria files are classes that define specific conditions or filters to be applied to database queries. They allow for dynamic and reusable query building. Below is an example of a `ActiveUsersCriteria` class:

```php
<?php

use Prettus\Repository\Contracts\RepositoryInterface;
use Prettus\Repository\Contracts\CriteriaInterface;

class ActiveUsersCriteria implements CriteriaInterface
{
    public function apply($model, RepositoryInterface $repository)
    {
        return $model->where('status', 'active');
    }
}

```
### Applying Criteria to Repositories

You can apply criteria to repositories to filter or modify query results. For example:

```php 
<?php

use App\Repositories\UserRepository;
use App\Criteria\ActiveUsersCriteria;

class UserController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getActiveUsers()
    {
        $this->userRepository->pushCriteria(new ActiveUsersCriteria());

        return $this->userRepository->all();
    }
}
```

In this example, the `ActiveUsersCriteria` is applied to the `UserRepository`, retrieving only active users.

### Conclusion
Implementing the Repositories layer with `andersao/l5-repository` and Criteria files in Laravel promotes a clean separation of concerns in your application. Repositories abstract database operations, while Criteria files provide a flexible way to dynamically filter or modify query results.

Explore the capabilities of `andersao/l5-repository` to handle more complex scenarios, such as caching, pagination, and eager loading, for efficient data retrieval in your Laravel projects.
