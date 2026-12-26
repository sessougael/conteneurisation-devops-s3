# TP Docker — Application PHP/Apache (`tp-docker-php`)

Application PHP servie par Apache (`php:8.2-apache`) exposant `/` (accueil et version), `/info.php` (informations non sensibles) et `/health.php` (contrôle de santé JSON).

## Démarrage rapide
```bash
cp .env.example .env
APP_VERSION=1.0.0 docker compose up -d
curl http://localhost:8080/health.php
```
Voir `docs/procedure-deploiement.md` pour la mise à jour, le diagnostic, le rollback et le nettoyage.