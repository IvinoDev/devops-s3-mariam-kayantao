# Retour d'expérience

J'ai réalisé l'activité 3 sur **macOS** avec Docker Desktop et le moteur Linux, en adaptant les commandes PowerShell du sujet (`curl`, `export APP_VERSION`, `$(pwd)` pour le bind mount). L'installation était déjà en place ; la validation par `docker run hello-world` a confirmé que le démon répond correctement.

La construction de l'image `mon-app-php` m'a permis de distinguer clairement **image immuable** et **couche modifiable du conteneur** (exercices Alpine et Nginx). Le Dockerfile PHP/Apache a nécessité l'installation de `curl` pour le `HEALTHCHECK` sur `/health.php`. Après `docker compose up`, le statut `healthy` et le JSON `{"status":"ok"}` ont servi de preuve que le service est joignable.

Le **bind mount** a été le passage le plus parlant pour le développement : modifier `index.php` sur le Mac et voir le changement sans rebuild illustre bien pourquoi on ne livre pas en production de cette façon. Avec Compose, le passage en **1.1.0** puis le **rollback** en **1.0.0** via `export APP_VERSION` m'a aussi montré que l'environnement du shell peut surcharger le fichier `.env` — point à documenter pour éviter les surprises.

La publication sur Docker Hub avec un **jeton d'accès** (et `docker logout` ensuite) renforce les bonnes pratiques vues en cours. [Ajoutez ici une difficulté rencontrée — port déjà utilisé, healthcheck, authentification — et comment vous l'avez résolue.]

En synthèse, je sais construire une image versionnée, la déployer avec Compose, vérifier la santé du service et revenir à une version antérieure de façon traçable. Les captures dans `preuves/` et ce dépôt permettent de reproduire la démarche sans configuration cachée.