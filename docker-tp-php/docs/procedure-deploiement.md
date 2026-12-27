# Procédure de déploiement (macOS / Linux)

Équivalences par rapport au TP Windows : `$(pwd)` au lieu de `$Projet`, `export APP_VERSION=…` au lieu de `$env:APP_VERSION`, `curl` au lieu de `Invoke-RestMethod`, `cp .env.example .env` au lieu de `Copy-Item`.

## 1. Vérifier Docker

```bash
docker --version
docker version
docker run --rm hello-world
```

Capture : `preuves/01-docker-windows.png` (Docker Desktop + sortie `docker version` sur Mac).

## 2. Construire les images

Depuis `docker-tp-php/` :

```bash
docker build --pull -t mon-app-php:1.0.0 .
docker image ls mon-app-php
```

Pour la **1.1.0**, modifier une phrase visible dans `index.php`, puis :

```bash
docker build -t mon-app-php:1.1.0 .
```

Capture : `preuves/02-image-1-0.png` (`docker image ls` avec les tags 1.0.0 et 1.1.0).

## 3. Lancer avec Docker Compose (version 1.1.0)

```bash
cp .env.example .env
export APP_VERSION=1.1.0
docker compose up -d --build
docker compose ps
curl http://localhost:8080/health.php
curl http://localhost:8080/
curl http://localhost:8080/info.php
```

Vérifier l'image réellement utilisée :

```bash
docker inspect tp-php-web-1 --format "{{.Config.Image}}"
```

Capture navigateur + healthcheck : `preuves/03-version-1-1.png`.

## 4. Bind mount (développement)

```bash
docker rm -f serveur_php_dev 2>/dev/null
docker run -d --name serveur_php_dev -p 8081:80 \
  --mount "type=bind,source=$(pwd),target=/var/www/html" \
  -e APP_VERSION=dev php:8.2-apache
```

Modifier `index.php` sur l'hôte, actualiser le navigateur — pas de `docker build`.

Arrêt : `docker rm -f serveur_php_dev`

## 5. Publier sur Docker Hub

Jeton d'accès (Read & Write), `docker login` interactif, puis `push`. Ne pas afficher le jeton dans les captures.

Capture : `preuves/04-registre.png`.

## 6. Rollback vers 1.0.0

Une variable `export` dans le terminal **prime** sur le fichier `.env`. Pour revenir en 1.0.0 :

```bash
export APP_VERSION=1.0.0
docker compose up -d
docker compose ps
curl http://localhost:8080/
docker inspect tp-php-web-1 --format "{{.Config.Image}}"
```

Capture : `preuves/05-rollback.png`.

## 7. Nettoyage

```bash
docker compose down
docker rm -f serveur_php serveur_php_dev 2>/dev/null
# Optionnel si les images ne sont plus nécessaires localement :
# docker image rm mon-app-php:1.1.0 mon-app-php:1.0.0
docker system df
```

Ne pas exécuter `docker system prune -a` sur une machine partagée sans vérification.

## Diagnostic

| Problème | Piste |
|----------|--------|
| Port 8080 occupé | Changer `APP_PORT` dans `.env` ou arrêter le conteneur conflictuel |
| `unhealthy` | `docker inspect tp-php-web-1 --format '{{json .State.Health}}'` et `docker logs tp-php-web-1` |
| Rollback inefficace | Vérifier `export APP_VERSION` et l'image avec `docker inspect` |