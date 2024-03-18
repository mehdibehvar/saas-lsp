up:
	docker-compose up -d
down:
	docker-compose down
build:
	docker-compose build
swagger-generate:
	sudo docker-compose exec app php artisan l5-swagger:generate
init-project:
	sudo docker-compose exec app php artisan init:project
