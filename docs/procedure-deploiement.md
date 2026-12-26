# Procédure de déploiement, diagnostic, rollback et nettoyage

## Lancement
1. Copier `.env.example` vers `.env`.
2. Construire ou récupérer les images `mon-app-php:1.0.0` et `mon-app-php:1.1.0`.
3. Démarrer : `APP_VERSION=1.0.0 docker compose up -d`.

## Diagnostic
- État et santé : `docker compose ps` et `docker inspect <conteneur> --format "{{json .State.Health}}"`.
- Journaux : `docker compose logs --tail 30 web`.
- Endpoints : `curl http://localhost:8080/health.php` et `curl http://localhost:8080/info.php`.

## Mise à jour vers 1.1.0 et rollback vers 1.0.0
- Mise à jour : `APP_VERSION=1.1.0 docker compose up -d`.
- Rollback : `APP_VERSION=1.0.0 docker compose up -d` puis vérification de `/health.php` et de la version affichée sur `/`.

## Nettoyage
- `docker compose down`
- `docker image rm mon-app-php:1.1.0 mon-app-php:1.0.0`
- `docker image prune -f`