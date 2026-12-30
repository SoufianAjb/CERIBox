# CERIBox

Projet Universitaire de **Box Internet** à travers des VM (machines virtuelles) , visant, grâce à une interface web, à rendre le paramétrage d'une box accessible aux débutants tout en conservant des réglages avancés pour les experts.

## Contexte et objectifs

La plupart des utilisateurs disposent d'une box Internet au quotidien sans savoir comment la configurer ni diagnostiquer leur connexion sans risquer de couper leur réseau. **CERIBox** répond à cette problématique avec :

- Un **mode Débutant** (réglages essentiels) et un **mode Expert** (personnalisation plus complète).
- Des **aides textuelles intégrées** sur chaque page pour aider l'utilisateur.
- Des **vérifications strictes côté serveur** pour empêcher les erreurs de configuration et les conflits réseau.
- Récupération automatique des informations de configuration de la Box dans les différents fichiers dédiés.

## Architecture réseau

La topologie repose sur des VM interconnectées autour de la VM de la Box :

```text
[ Client LAN ] --- (LAN privé) --- [ CERIBox ] --- (WAN) --- [ FAI ] --- Internet

Notes:
FAI : Simulation d'un fournisseur d'accès internet et non un réel FAI
```

## Fonctionnalités implémentées

- **Modification de l'adresse IP et du masque (LAN)**
  - Changement de l'adresse IP (ainsi que du masque dans le mode Expert).
  - `ping` préalable pour refuser une adresse IP déjà occupée par un autre équipement.
- **Serveur DHCP dynamique (`isc-dhcp-server`)**
  - Distribution automatique de l'IP, du masque, de la passerelle, du DNS et du domaine (`option domain-name`).
  - Recalcul automatique de la plage DHCP lors d'un changement d'IP ou de masque afin de préserver le nombre d'adresses disponibles sans entrer en conflit avec l'IP de la Box (avec une marge de sécurité si possible).
- **Serveur DNS et délégation FAI (`bind9`)**
  - Personnalisation du nom de domaine d'accès à l'interface (ex. `box.fai.com`).
  - Génération des zones directe (`NS`, `A`, `CNAME www`) et inverse (`PTR`).
  - Délégation automatique vers le serveur DNS du FAI via SSH.
- **Suivi et historisation du débit**
  - Mesure des débits **descendant** et **montant** à la demande depuis l'interface web et de manière automatique via `cron`.
  - Enregistrement automatique des mesures en base de données local.
- **Centralisation des configurations**
  - Centralisation de la configuration dans `/usr/local/bin/databox` avec une backup réutilisable à tout moment à travers l'interface (`/usr/local/bin/databox.bak`).
  - La configuration est vérifiée toutes les heures à travers le script qui permet d'initialiser le fichier `databox` si les configurations réseaux ont été modifiées à la main (hors interface web).
- **Système de Backup**
  - Il est possible à tout moment d'enregistrer sa configuration actuelle et de la remplacer par une sauvegarde précédente via l'interface.

## Sécurité

- **Contrôle des plages d'adresses** : exclusion des adresses réseau et de broadcast, maintien strict dans une plage privée et blocage de tout chevauchement avec le lien Box–FAI.
- **Capacité DHCP et conflits IP** : refus des masques trop petits pour la plage DHCP active et vérification par `ping` avant affectation d'une nouvelle IP.
- **Exécution privilégiée encadrée** : appels depuis PHP vers des scripts Bash dédiés via `sudo` ciblé, et échappement des arguments passés au shell (`escapeshellarg`).

## Informations importantes

Ce projet s'exécute dans un environnement virtualisé (VM Box + VM FAI + VM Client) :
Les fichiers ici présents ne sont donc placées dans leurs bonnes positions. Ils devraient être placées selon l'architecture dans la VM de la Box :
- `/usr/local/bin/box` pour les scripts
- `/usr/local/bin/` pour le fichier databox et sa backup
- `/var/www/box/` pour l'interface

## Limites actuelles et perspectives

Cette première version privilégie un **socle réseau stable**, testé en environnement virtualisé à petite échelle. Il ne s'agit pas d'un équipement destiné à la production en l'état.

Évolutions à venir :
- Ajout de règles de pare-feu et de redirection de ports depuis l'interface.
- Enrichissement du tableau de bord (visualisation graphique de l'historique des débits).
- Ajout de la fonctionnalité de contrôle parental.

## Captures d'écran


Projet réalisé dans un cadre académique - Ajbilou Soufian.
