<p align="center"><a href="https://7learn.com" target="_blank"><img src="https://s.7learn.com/themes/slt/assets/pics/logo.svg" width="400" alt="7learn Logo"></a></p>

# Table of content
- [Up and Running](#up-and-running)
    - [Install docker](#install-docker)
    - [Install docker-compose](#install-docker-compose)
    - [Run the project](#run-the-project)
    - [Down the project](#down-the-project)
    - [Run the artisan commands](#run-the-artisan-commands)
- [Signatures](#signatures)
  - [Enum](#enum)
  - [Controller](#controller)
  - [Exception](#exception)
  - [Entity filter](#entity-filter)
  - [Ajax](#ajax)
  - [Vue js](#vue-js)
- [<a href="https://7learn2022.iran.liara.run/api/documentation#/default" target="_blank">API documentation</a>]()
    
# Up and Running

7learn project is dockerized and for running on your machine you need to install docker first and run the command below
to be able to work on the project

## Install docker

As mentioned previously you need to install docker, in the following content you will find links that guids you to
install docker on your prefer machine

* <a href="https://www.digitalocean.com/community/tutorials/how-to-install-and-use-docker-on-ubuntu-20-04" target="_blank">
  Install on ubuntu
  </a>
* <a href="https://docs.docker.com/desktop/install/mac-install/" target="_blank">
  Install on mac
  </a>
* <a href="https://docs.docker.com/desktop/install/windows-install/" target="_blank">
  Install on windows
  </a>
  

## Install docker compose

* <a href="https://www.digitalocean.com/community/tutorials/how-to-install-and-use-docker-compose-on-ubuntu-20-04" target="_blank">
  Install on ubuntu
  </a>
* <a href="https://dockerlabs.collabnix.com/intermediate/workshop/DockerCompose/How_to_Install_Docker_Compose.html" target="_blank">
  Install on mac
  </a>
* <a href="https://linuxhint.com/install-docker-compose-windows/" target="_blank">
  Install on windows
  </a>

### Run the project

by entering the command below in your root of your project the project starts running

```docker
make up
```

### Down the project

by entering the command below your running container will be down and stop working

```docker
make down
```

### Run the artisan commands

For running your artisan command you need to add some extra prefix to your commands that you used to enter. 

```php
docker-compose exec app php artisan route:list
```
as it's clear you need to add ``docker-compose exec app`` at the beginning of your command because we are using docker!

# Signatures
In the development process lots of signatures are declared, and it's necessary to know in order to have clean and readable code all over the source code.

## Enum
You might use enums in your source code, and you may wonder if there is any signature to follow in order to have readable code, here are some signature that we came to conclusion to use them in our code.

### Declaring cases

#### Spacing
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

#### Naming
The first alphabet of every case should start upper case, like ``Active`` Not ``active``

### toPersian()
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

### PersianList()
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

## Controller

## Exception

## Validation

## Entity filter

## Ajax

## Vue js
