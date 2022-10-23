<p align="center"><a href="https://7learn.com" target="_blank"><img src="https://s.7learn.com/themes/slt/assets/pics/logo.svg" width="400" alt="7learn Logo"></a></p>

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
