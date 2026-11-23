.PHONY: build

build:
	docker build \
		-f docker/php/Dockerfile \
		--build-arg HOST_UID=$$(id -u) \
		--build-arg HOST_GID=$$(id -g) \
		-t notification-app:dev .
