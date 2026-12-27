# TP DevOps — Activité 3 : Docker PHP/Apache

Mini-application PHP servie par Apache, conteneurisée avec Docker et orchestrée via Docker Compose.

## Structure

```
docker-tp-php/
├── index.php
├── info.php
├── health.php
├── Dockerfile
├── .dockerignore
├── compose.yaml
├── .env.example
├── docs/
└── preuves/
```

## Prérequis

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (Mac : moteur Linux)
- Terminal (`zsh` / `bash`)

## Démarrage rapide

```bash
cd docker-tp-php
cp .env.example .env
docker compose config
docker compose up -d --build
curl http://localhost:8080/health.php
```

Pages : [http://localhost:8080/](http://localhost:8080/), [info.php](http://localhost:8080/info.php), [health.php](http://localhost:8080/health.php).

## Versions d'image

```bash
docker build -t mon-app-php:1.0.0 .
# Après modification visible dans index.php :
docker build -t mon-app-php:1.1.0 .
export APP_VERSION=1.1.0
docker compose up -d --build
```

Rollback vers 1.0.0 :

```bash
export APP_VERSION=1.0.0
docker compose up -d
docker inspect tp-php-web-1 --format "{{.Config.Image}}"
```

## Documentation

- [Procédure de déploiement](docs/procedure-deploiement.md)
- [Retour d'expérience](docs/retour-experience.md)

## Registre (Docker Hub)

Remplacer `VOTRE_UTILISATEUR` par votre identifiant Docker Hub. Utiliser un **jeton d'accès** (Read & Write), saisi uniquement à l'invite de `docker login` — jamais dans Git ni dans les captures.

```bash
docker tag mon-app-php:1.0.0 VOTRE_UTILISATEUR/mon-app-php:1.0.0
docker tag mon-app-php:1.1.0 VOTRE_UTILISATEUR/mon-app-php:1.1.0
docker login
docker push VOTRE_UTILISATEUR/mon-app-php:1.0.0
docker push VOTRE_UTILISATEUR/mon-app-php:1.1.0
docker logout
```

## Dépôt

<!-- Renseigner l'URL GitHub du dépôt -->
https://github.com/IvinoDev/devops-3-mariam-kayantao