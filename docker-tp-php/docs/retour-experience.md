# Retour d'expérience
# Compte rendu : activité 3

## Environnement

J'ai réalisé l'activité 3 sur **macOS** avec Docker Desktop et le moteur Linux, en adaptant les commandes PowerShell du sujet (`curl`, `export APP_VERSION`, `$(pwd)` pour le bind mount). L'installation était déjà en place ; la validation par `docker run hello-world` a confirmé que le démon répond correctement.

## Construction de l'image

La construction de l'image `mon-app-php` m'a permis de distinguer clairement **image immuable** et **couche modifiable du conteneur** (exercices Alpine et Nginx). Le Dockerfile PHP/Apache a nécessité l'installation de `curl` pour le `HEALTHCHECK` sur `/health.php`. Après `docker compose up`, le statut `healthy` et le JSON `{"status":"ok"}` ont servi de preuve que le service est joignable.

## Développement, versions et rollback

Le **bind mount** a été le passage le plus parlant pour le développement : modifier `index.php` sur le Mac et voir le changement sans rebuild illustre bien pourquoi on ne livre pas en production de cette façon.

Avec Compose, le passage en **1.1.0** puis le **rollback** en **1.0.0** via `export APP_VERSION` m'a aussi montré que l'environnement du shell peut surcharger le fichier `.env`, un point à documenter pour éviter les surprises.

## Publication

La publication sur Docker Hub avec un **jeton d'accès** (puis `docker logout`) renforce les bonnes pratiques vues en cours.

## Difficulté rencontrée

La partie la plus délicate a été la **publication sur Docker Hub**. La connexion au registre via `docker login` (jeton Read & Write saisi à l’invite, sans le stocker dans le dépôt) fonctionnait, et les tags locaux `ivinodev/mon-app-php:1.0.0` et `:1.1.0` étaient corrects. En revanche, plusieurs `docker push` se sont interrompus avec l’erreur `net/http: timeout awaiting response headers` vers `registry-1.docker.io`, alors que certaines couches étaient déjà marquées « Layer already exists ». La cause probable est un **délai réseau** ou une **upload longue** (~700 Mo d’image) plutôt qu’un problème d’identifiants. J’ai relancé les push un par un jusqu’à ce que les deux tags soient visibles sur le Hub, puis vérifié avec `docker manifest inspect` et la capture `preuves/04-registre.png`.

## Synthèse

Je sais construire une image versionnée, la déployer avec Compose, vérifier la santé du service et revenir à une version antérieure de façon traçable. Les captures dans `preuves/` et ce dépôt permettent de reproduire la démarche sans configuration cachée.