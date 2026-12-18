# Erugo — fork de leroyconstant

Fork de [ErugoOSS/Erugo](https://github.com/ErugoOSS/Erugo), plateforme de partage de fichiers auto-hébergée en PHP/Laravel et Vue.js. Ce fork regroupe les corrections de sécurité, la publication Docker sur GHCR et les ajustements de traduction décrits ci-dessous. Le projet original et sa licence MIT sont conservés.

[![Vérifications et publication](https://github.com/leroyconstant/Erugo/actions/workflows/security.yml/badge.svg)](https://github.com/leroyconstant/Erugo/actions/workflows/security.yml)

Les tableaux complets sont également disponibles dans [FORK_CHANGES.md](FORK_CHANGES.md).

## Mise à jour du 18 décembre 2026 — Erugo 0.5.0

<details>
<summary>Image Docker et validation</summary>

| Élément | Valeur |
| --- | --- |
| Version | `0.5.0-fork.20261218-fa1a9aa` |
| Image de suivi | `ghcr.io/leroyconstant/erugo:latest` |
| Image figée | `ghcr.io/leroyconstant/erugo@sha256:0ea9a1fd24ee1ff2af2392bb91e29b5e536975860f5ee2c67b3e0ccd1df0ff5d` |
| Architectures | `linux/amd64`, `linux/arm64` |
| Code de l’image | [`fa1a9aa`](https://github.com/leroyconstant/Erugo/commit/fa1a9aae1561d38a09df5cc7a3fbe2f9bdd07019) |
| Vérifications | 791 tests PHP locaux. Migration depuis l’image 0.4.0 publiée avec 20 contrôles réussis. |
| Publication | [Exécution GitHub Actions](https://github.com/leroyconstant/Erugo/actions/runs/50334881381) |

</details>

<details>
<summary>Nouveautés, sécurité et migration depuis 0.4.x</summary>

| Domaine | Changement |
| --- | --- |
| Partages | Aperçus et téléchargements à la carte, ZIP générés à la demande et partages multifichiers disponibles à la fin de l’envoi. |
| Connexion | Authentification à deux facteurs, passkeys et codes de récupération. Le 2FA est facultatif par défaut. |
| Automatisation | Jetons d’API personnels avec périmètres et expiration, canaux de notification et webhooks. |
| Administration | Sauvegardes et diagnostics, recherche et filtres, OPcache, traductions complètes. |
| Dépendances PHP | Guzzle 7.19.1, PSR-7 2.13.8 et composants Symfony corrigés en 8.2.2 selon les résultats de l’audit Composer. |
| Sécurité | Correctif amont de validation des chemins de téléversement, protections du fork sur les sessions, l’extraction ZIP et le proxy tusd, y compris pour les jetons d’API. |
| Interface du fork | Version dans le pied de page administrateur et mesure du volume cohérente dans À propos et Statistiques. |

Sauvegarder la base **et les fichiers partagés** avant de mettre à jour. La sauvegarde SQLite intégrée couvre la base uniquement. Les migrations tournent au démarrage. Les liens existants restent utilisables. Le décompactage progressif des anciens ZIP demande de l’espace libre sur le volume des partages.

Les jetons d’API et les notifications personnelles sont activés par défaut et configurables dans les paramètres système. En cas d’intégration existante, remplacer `GET /api/user` par `GET /api/users/me` et les mises à jour groupées de fournisseurs SSO par `PUT /api/auth-providers/{id}`.

[Notes officielles de la version 0.5.0](https://github.com/ErugoOSS/Erugo/releases/tag/v0.5.0)

</details>

## Mise à jour du 11 décembre 2026 — Erugo 0.4.0

<details>
<summary>Correctif À propos — traduction iOS et mesure du stockage</summary>

| Élément | Correction |
| --- | --- |
| Application iOS | Tous les titres, descriptions, fonctionnalités et liens sont traduits en français. |
| Volume de stockage | Le texte et la jauge affichent la même occupation du système de fichiers qui héberge les partages. Les autres données et l’espace réservé du volume sont inclus. |
| Partages Erugo | Taille logique affichée séparément ; les partages qui réutilisent des fichiers peuvent les compter plusieurs fois sans copie supplémentaire. |
| Disponibilité | Espace disponible affiché séparément. Une sonde en échec affiche « Mesure du stockage indisponible », sans division par zéro ni faux disque vide. |
| Unités | Les valeurs calculées en base 1024 sont explicitement nommées KiB, MiB, GiB et TiB. |
| Contrôles | Cas disque partiellement occupé, vide, plein, sonde en échec et mesures incohérentes, ainsi que séparation des tailles disque/partages testés. |

La capacité affichée est celle que le système de fichiers expose au conteneur sur le volume des partages. Ce correctif ne remplace pas une vérification des quotas ou du montage sur le serveur de production.

</details>

<details>
<summary>Correctif de traduction — paramètres du système</summary>

Les libellés de l’onglet « Licence Pro des applications mobiles » sont traduits en français : titre, clé de licence, texte de saisie, description et lien d’achat. Les traductions manquantes du titre « Remplacement des fichiers » et de la confirmation de suppression d’un fournisseur d’authentification sont également ajoutées.

</details>

<details>
<summary>Image Docker publiée et résultats de validation</summary>

| Élément | Valeur |
| --- | --- |
| Version publiée | `0.4.0-fork.20261211-e339ebd` |
| Intégration de la release | [`636cb0f`](https://github.com/leroyconstant/Erugo/commit/636cb0ff05bfb9b50b0a130fc7330d00fa3f3a73) |
| Code de l’image | [`e339ebd`](https://github.com/leroyconstant/Erugo/commit/e339ebdf69a0940cd14eead846cfbea0a0106684) |
| Image figée | `ghcr.io/leroyconstant/erugo@sha256:227aa12c36a453e82a07749158ad1b28ac4a9693e8a0cd19894e75d80d991214` |
| Tag du code source | `ghcr.io/leroyconstant/erugo:sha-e339ebdf69a0940cd14eead846cfbea0a0106684` |
| Tag de suivi | `ghcr.io/leroyconstant/erugo:latest` |
| Architectures | `linux/amd64`, `linux/arm64` |
| Tests PHP | 476 tests / 1 759 assertions réussis en local ; CI PHP 8.4.28 et 8.5.13 réussies, avec le test DNG ignoré en l’absence du convertisseur CLI |
| Frontend | Contrôles statiques et compilation Vite réussis |
| Audits | Aucun avis de vulnérabilité signalé par Composer ou npm à la validation |
| Conteneur | Démarrage, secrets, hooks privés, propriété des envois, reprise, parallélisation et extraction ZIP bornée vérifiés |
| Migration depuis l’image précédente | 15 contrôles réussis, aucun échec ; 4 contrôles non applicables aux fonctions absentes de l’ancienne image |
| Publication | [GitHub Actions — contrôles et publication](https://github.com/leroyconstant/Erugo/actions/runs/48834254715) |

Sauvegarder le volume existant, remplacer un ancien digest dans le Compose par l’image figée ci-dessus (ou suivre `latest`), puis lancer :

```sh
docker compose pull
docker compose up -d
```

La migration est automatique au démarrage. Tester ensuite la connexion, un partage public sans connexion et l’envoi d’un fichier. Tester les modèles d’e-mails personnalisés avec la configuration SMTP.

</details>

<details>
<summary>Release intégrée, nouveautés et compatibilité</summary>

Intégration complète de [ErugoOSS v0.4.0](https://github.com/ErugoOSS/Erugo/releases/tag/v0.4.0), commit amont `7a10f467296725cd0df451673c2fd6aa7fcfdba6`.

| Domaine | Changement intégré |
| --- | --- |
| Envois | Téléversements parallèles, 1 à 8 connexions (4 par défaut), segmentation des fichiers à partir de 256 Mo, reprise et nettoyage des abandons après 7 jours. |
| Administration | Page `/settings` avec navigation latérale ; anciens liens avec fragment conservés ; actions et statuts des utilisateurs améliorés. |
| Apparence | Thème Erugo 2027, logos SVG protégés et affichage sur écrans intermédiaires ; personnalisations existantes conservées. |
| Comptes | Vérification des adresses, activation et invitations renforcées ; changement d’adresse soumis au mot de passe courant. |
| Fork | Types de JWT séparés et révocation permanente conservés, accès tusd par propriétaire, hooks privés, extraction ZIP bornée, traductions françaises et version publiée dans le footer réservée aux administrateurs. |
| Déploiement | Image `ghcr.io/leroyconstant/erugo:latest`, version `0.4.0-fork.20261211-<commit>` ; migrations exécutées au démarrage sur le volume existant. |

Avant mise à niveau, sauvegarder le volume `storage`. Les modèles d’e-mails personnalisés passent dans un environnement Twig restreint : effectuer un test SMTP après déploiement. Un changement de serveur SMTP ou de serveur/tenant SSO nécessite de saisir de nouveau son secret. Les anciens liens de partage restent valides ; les nouvelles connexions peuvent être demandées après la mise à jour des contrôles de session. En HTTP sans terminaison HTTPS, définir explicitement `ERUGO_SECURE_COOKIES=false`.

</details>

<details>
<summary>Correctifs de sécurité de la release 0.4.0</summary>

| Avis amont | Protection intégrée |
| --- | --- |
| [GHSA-q253-4h8p-j829](https://github.com/ErugoOSS/Erugo/security/advisories/GHSA-q253-4h8p-j829) | Confiance SSO, révocation des jetons, quotas et invitations restreintes, secrets administrateur. |
| [GHSA-q2h5-3mgc-5cvj](https://github.com/ErugoOSS/Erugo/security/advisories/GHSA-q2h5-3mgc-5cvj) | Environnement restreint pour les modèles Twig personnalisés. |
| [GHSA-mm63-42rw-4x83](https://github.com/ErugoOSS/Erugo/security/advisories/GHSA-mm63-42rw-4x83) | Une adresse modifiée non vérifiée ne récupère pas les invitations ou comptes SSO. |
| [GHSA-65wv-3r93-4v36](https://github.com/ErugoOSS/Erugo/security/advisories/GHSA-65wv-3r93-4v36) | Mot de passe courant requis pour modifier une adresse e-mail. |
| [GHSA-6qfx-5v2h-j35j](https://github.com/ErugoOSS/Erugo/security/advisories/GHSA-6qfx-5v2h-j35j) | Limitation des tentatives de mot de passe de partage. |
| [GHSA-jh93-hhr3-g6wx](https://github.com/ErugoOSS/Erugo/security/advisories/GHSA-jh93-hhr3-g6wx) | Suffixe aléatoire sur les nouveaux liens et limitation des recherches. |
| [GHSA-v5g6-6267-8w74](https://github.com/ErugoOSS/Erugo/security/advisories/GHSA-v5g6-6267-8w74) | CSP restrictive pour les SVG téléversés. |
| [GHSA-3p4c-g7p4-prfr](https://github.com/ErugoOSS/Erugo/security/advisories/GHSA-3p4c-g7p4-prfr) | Invitations transférées seulement après vérification de l’adresse. |
| [GHSA-9j35-4h6q-qc8g](https://github.com/ErugoOSS/Erugo/security/advisories/GHSA-9j35-4h6q-qc8g) | Verrouillage concurrent du premier paramétrage administrateur. |

</details>

<details>
<summary>Dépendances mises à jour et vérifications</summary>

Les versions modernes du fork sont conservées et les correctifs compatibles disponibles au 11 décembre sont appliqués. Composer et npm ne signalent plus d’avis de vulnérabilité après résolution. Les tests PHP, les contrôles statiques du frontend et la compilation Vite sont exécutés ; la CI vérifie aussi le conteneur Caddy/tusd et la migration d’un volume depuis l’image précédente avant publication multiarchitecture.

| Dépendance | Avant | Après |
| --- | --- | --- |
| `firebase/php-jwt` | `v7.2.2` | `v7.3.0` |
| `guzzlehttp/guzzle` | `7.17.0` | `7.18.0` |
| `guzzlehttp/psr7` | `2.13.6` | `2.13.7` |
| `intervention/image` | `4.4.2` | `4.4.3` |
| `laravel/framework` | `v13.44.1` | `v13.46.0` |
| `laravel/prompts` | `v0.3.28` | `v0.3.29` |
| `league/commonmark` | `2.10.10` | `2.10.12` |
| `nesbot/carbon` | `3.15.1` | `3.15.2` |
| `phpstan/phpdoc-parser` | `2.5.1` | `2.6.1` |
| `spomky-labs/aes-key-wrap` | `Ajout` | `v7.0.1` |
| `spomky-labs/cbor-php` | `3.4.2` | `3.5.0` |
| `spomky-labs/pki-framework` | `1.6.3` | `1.6.4` |
| `symfony/console` | `v8.2.0` | `v8.2.1` |
| `symfony/css-selector` | `v8.2.0` | `v8.2.1` |
| `symfony/error-handler` | `v8.2.0` | `v8.2.1` |
| `symfony/event-dispatcher` | `v8.2.0` | `v8.2.1` |
| `symfony/finder` | `v8.2.0` | `v8.2.1` |
| `symfony/http-foundation` | `v8.2.0` | `v8.2.1` |
| `symfony/http-kernel` | `v8.2.0` | `v8.2.1` |
| `symfony/mailer` | `v8.2.0` | `v8.2.1` |
| `symfony/mime` | `v8.2.0` | `v8.2.1` |
| `symfony/polyfill-deepclone` | `v1.43.2` | `v1.44.1` |
| `symfony/polyfill-intl-grapheme` | `v1.43.3` | `v1.44.1` |
| `symfony/polyfill-mbstring` | `v1.43.3` | `v1.44.1` |
| `symfony/polyfill-php86` | `v1.43.0` | `v1.44.1` |
| `symfony/process` | `v8.2.0` | `v8.2.1` |
| `symfony/property-access` | `v8.2.0` | `v8.2.1` |
| `symfony/property-info` | `v8.2.0` | `v8.2.1` |
| `symfony/routing` | `v8.2.0` | `v8.2.1` |
| `symfony/serializer` | `v8.2.0` | `v8.2.1` |
| `symfony/string` | `v8.2.0` | `v8.2.1` |
| `symfony/translation` | `v8.2.0` | `v8.2.1` |
| `symfony/type-info` | `v8.2.0` | `v8.2.1` |
| `symfony/uid` | `v8.2.0` | `v8.2.1` |
| `symfony/var-dumper` | `v8.2.0` | `v8.2.1` |
| `web-auth/cose-lib` | `4.8.2` | `4.9.0` |
| `web-auth/webauthn-lib` | `5.3.17` | `5.3.18` |
| `webmozart/assert` | `2.5.1` | `2.6.0` |
| `filp/whoops` | `2.19.3` | `2.19.4` |
| `laravel/sail` | `v1.71.0` | `v1.72.0` |
| `phpunit/php-code-coverage` | `14.5.2` | `14.6.1` |
| `phpunit/phpunit` | `13.4.8` | `13.5.2` |
| `sebastian/version-requirement` | `Ajout` | `1.0.0` |
| `symfony/yaml` | `v8.2.0` | `v8.2.1` |

</details>

## Mise à jour du 1er décembre 2026

<details>
<summary>Version publiée et image Docker</summary>

| Élément | Valeur publiée |
| --- | --- |
| Version du fork | `0.3.2-fork.20261201-642624c` |
| Commit de l’image | [`642624c`](https://github.com/leroyconstant/Erugo/commit/642624c1b51e92707a99eb3e61ffec4104828b06) |
| Commit des mises à jour | [`1f000c1`](https://github.com/leroyconstant/Erugo/commit/1f000c1dc5b7030c21a215f57e921e495f2effa8) |
| Image figée | `ghcr.io/leroyconstant/erugo@sha256:2f48928f5d12bb2ac278bfe3a42fe5cc73e9242ef7d675ef1b39bea525293c0d` |
| Tag lié au code | `ghcr.io/leroyconstant/erugo:sha-642624c1b51e92707a99eb3e61ffec4104828b06` |
| Tag de suivi | `ghcr.io/leroyconstant/erugo:latest` |
| Architectures | `linux/amd64`, `linux/arm64` |
| Validation | [GitHub Actions — exécution réussie](https://github.com/leroyconstant/Erugo/actions/runs/46613350155) |

</details>

<details>
<summary>Versions principales</summary>

| Composant | Avant | Après | Détail |
| --- | --- | --- | --- |
| Version affichée | `sha-46860cf09bf95ead90bcefbb0e84efb5e210cde3` | `0.3.2-fork.20261201-642624c` | Version embarquée dans APP_VERSION et affichée dans le footer de l’administration pour les administrateurs. |
| PHP / PHP-FPM | 8.3.36-r0 | 8.4.28-r0 | Runtime de production et de développement actualisé. |
| PHP de validation | 8.3.36 et 8.4.27 | 8.4.28 et 8.5.13 | Matrice de tests GitHub Actions. |
| Node.js de construction | 24 sur Alpine 3.24 | 26 sur Alpine 3.24 | Image Node exécutée sur la plateforme native de construction. |
| Alpine Linux | 3.24 | 3.24, paquets actualisés | Images de base récupérées à nouveau et construction sans cache pour cette publication. |
| Laravel | 12.71.0 | 13.44.1 | Mise à niveau du framework et de ses dépendances. |
| Symfony HTTP Kernel / Foundation | 7.4.23 | 8.2.0 | Composants actualisés avec les correctifs de novembre. |
| Symfony Mailer | 7.4.22 | 8.2.0 | Correctifs SMTP STARTTLS intégrés. |
| Twig | 3.30.0 | 3.31.1 | Correctifs d’échappement et de sandbox. |
| WebAuthn | 5.3.12 | 5.3.17 | Correctifs de validation des attestations et de traitement des données. |
| Intervention Image | 3.11.10 | 4.4.2 | Décodage des images et encodeurs JPEG/WebP adaptés à la nouvelle API. |
| tusd | 2.6.0 | 2.10.4 | Serveur d’envoi de fichiers actualisé. |
| Caddy | 2.11.4-r2 | 2.11.9-r0 | Version vérifiée dans l’image publiée AMD64. |
| OpenSSL / libssl3 | 3.5.9-r0 | 3.5.9-r2 | Révision de sécurité Alpine vérifiée dans l’image. |
| libxml2 | 2.13.9-r2 | 2.13.9-r5 | Révision de sécurité Alpine vérifiée dans l’image. |
| zlib | 1.3.2-r1 | 1.4-r0 | Version vérifiée dans l’image publiée. |
| Expat / libexpat | 2.10.0-r0 | 2.11.0-r0 | Bibliothèque XML actualisée. |
| libpq | 18.6-r0 | 18.7-r0 | Bibliothèque cliente PostgreSQL actualisée. |
| mbedTLS | 3.6.7-r0 | 3.6.8-r0 | Bibliothèque TLS actualisée. |
| Vue | 3.5.45 | 3.5.46 | Interface utilisateur. |
| Vite | 6.4.5 | 8.4.0 | Construction des ressources frontend. |
| Plugin Vue de Vite | 5.2.4 | 6.0.11 | Adaptation à la chaîne de construction récente. |
| Plugin Laravel de Vite | 1.3.0 | 3.2.1 | Intégration Laravel/Vite actualisée. |
| Tolgee Vue / Format ICU | 6.6.0 | 7.3.0 | Gestion des traductions. |
| Bootstrap | 5.3.8 dans npm et 5.0.2 via CDN | 5.3.9 | CSS intégré à la construction depuis npm. |
| Font Awesome | 6.7.2 via CDN | 7.3.1 via npm | Polices et CSS intégrés aux ressources compilées. |
| Icônes Lucide | lucide-vue-next 0.474.0 | @lucide/vue 1.85.0 | Nouveau paquet installé sous un alias compatible avec les imports existants. |
| PHPUnit | 11.5.57 | 13.4.8 | Exécution des tests PHP. |

</details>

<details>
<summary>Correctifs intégrés</summary>

| Sujet | Comportement après correction | Origine / référence |
| --- | --- | --- |
| Confidentialité des partages protégés | Le nom du partage, les fichiers, le message et l’expéditeur restent masqués avant la saisie du bon mot de passe. L’API renvoie un état verrouillé. | [`f46de7b`](https://github.com/ErugoOSS/Erugo/commit/f46de7bba674672c19f23a67e389fed8134d2b8c) |
| Téléchargement d’un fichier protégé | Le mot de passe accompagne le téléchargement individuel par POST, y compris dans les sous-dossiers. | [`f46de7b`](https://github.com/ErugoOSS/Erugo/commit/f46de7bba674672c19f23a67e389fed8134d2b8c) |
| Sessions des visiteurs | La lecture publique du partage utilise une requête sans jeton de compte. Une erreur de mot de passe ne déconnecte pas un utilisateur. | [`f46de7b`](https://github.com/ErugoOSS/Erugo/commit/f46de7bba674672c19f23a67e389fed8134d2b8c) et correction du fork du 12 novembre |
| Requêtes incomplètes | Caddy met en tampon jusqu’à 16 MiB avant de transmettre à PHP-FPM, pour empêcher quelques requêtes incomplètes d’occuper tous les workers. | [`5be890e`](https://github.com/ErugoOSS/Erugo/commit/5be890e2b3cdc4db047aa226e231f6e7e64acaa4) |
| Secret SMTP | Les réponses de paramètres masquent le mot de passe, indiquent sa présence et cachent previous_value. Un champ vide conserve le secret, une suppression explicite l’efface. | [`68c9422`](https://github.com/ErugoOSS/Erugo/commit/68c942297a82b08cb131f21bd18fdcd6e2cfbaf4) |
| Secrets SSO | Les réponses masquent client_secret et indiquent si une valeur est enregistrée. Un champ vide conserve le secret sauvegardé. | [`68c9422`](https://github.com/ErugoOSS/Erugo/commit/68c942297a82b08cb131f21bd18fdcd6e2cfbaf4) |
| Paramètres vides | La sauvegarde normalise les valeurs nulles et évite de les enregistrer comme texte « null ». | Adaptation du correctif amont au frontend et au contrôleur du fork. |
| Invitations de partage inversé | Une invitation peut être rouverte tant qu’aucun partage n’a été créé. La fin de l’envoi ferme l’invitation. Les jetons typés du fork et leur durée de sept jours sont conservés. | [`b57791c`](https://github.com/ErugoOSS/Erugo/commit/b57791ced974671d346b562aceb50cd057c11551) adapté au fork |
| Serveur tusd et image | tusd passe à 2.10.4 et sudo est retiré des Dockerfiles. Les contrôles de propriété des envois et les hooks internes du fork sont conservés. | [`5b8f3cb`](https://github.com/ErugoOSS/Erugo/commit/5b8f3cb352cb6c69b0c33d62b9ff0b125456303f) et adaptations du fork |
| Construction multiarchitecture | Les étapes Composer et Node s’exécutent sur BUILDPLATFORM. L’image finale est publiée pour AMD64 et ARM64. | [`cdb0b80`](https://github.com/ErugoOSS/Erugo/commit/cdb0b80ddfc966e6b94cc34811f5589a1dee500b) adapté à la chaîne GHCR du fork |
| Traitement des fonds d’écran | Les appels de décodage et les encodeurs sont adaptés à Intervention Image 4. La génération et la mise en cache des miniatures WebP sont testées. | Modification du fork. |
| Footer de l’administration | Le footer affiche uniquement APP_VERSION, avec la révision du code publiée, pour les administrateurs. | Modification du fork. |
| Test de téléchargement | Le test attend que la création de l’archive soit terminée avant de vérifier le téléchargement individuel protégé. | [`642624c`](https://github.com/leroyconstant/Erugo/commit/642624c1b51e92707a99eb3e61ffec4104828b06) |

La correction SSO de l’API native dans ErugoOSS 0.3.2 concerne des routes absentes de ce fork. Les correctifs ci-dessus sont portés sur les fonctions présentes dans le fork.

</details>

<details>
<summary>Avis de sécurité couverts par les mises à jour PHP</summary>

Les 22 avis ci-dessous correspondaient aux versions de bibliothèques présentes lors de la revue. Les nouvelles versions verrouillées intègrent leurs correctifs. Leur exploitabilité dépend des fonctions effectivement utilisées par l’application. Le runtime PHP reçoit en complément les correctifs de sécurité de PHP 8.4.28 du 19 novembre 2026.

| Bibliothèque | Avis | Problème corrigé | Avant | Version publiée |
| --- | --- | --- | --- | --- |
| `symfony/http-kernel` | [CVE-2026-133743](https://symfony.com/cve-2026-133743) | URLs influencées par les en-têtes de proxy dans certains fragments. | v7.4.23 | v8.2.0 |
| `symfony/mailer` | [CVE-2026-133751](https://symfony.com/cve-2026-133751) | Contournement de l’obligation TLS pendant le dialogue SMTP. | v7.4.22 | v8.2.0 |
| `symfony/mailer` | [CVE-2026-133755](https://symfony.com/cve-2026-133755) | Injection de réponses SMTP au passage vers STARTTLS. | v7.4.22 | v8.2.0 |
| `symfony/routing` | [CVE-2026-133746](https://symfony.com/cve-2026-133746) | Génération d’une URL pointant vers un hôte externe. | v7.4.23 | v8.2.0 |
| `symfony/routing` | [CVE-2026-133754](https://symfony.com/cve-2026-133754) | Hôte externe injecté dans un paramètre de génération d’URL. | v7.4.23 | v8.2.0 |
| `symfony/serializer` | [CVE-2026-133761](https://symfony.com/cve-2026-133761) | Épuisement des ressources pendant le décodage de CSV. | v7.4.23 | v8.2.0 |
| `symfony/serializer` | [CVE-2026-133752](https://symfony.com/cve-2026-133752) | Attribut Ignore non respecté dans certains chemins de désérialisation. | v7.4.23 | v8.2.0 |
| `twig/twig` | [CVE-2026-133764](https://symfony.com/cve-2026-133764) | Contrôle de sandbox contourné par l’entrée d’un test personnalisé. | v3.30.0 | v3.31.1 |
| `twig/twig` | [CVE-2026-133770](https://symfony.com/cve-2026-133770) | Modification d’un objet Markup depuis un modèle sandboxé. | v3.30.0 | v3.31.1 |
| `twig/twig` | [CVE-2026-133766](https://symfony.com/cve-2026-133766) | Contrôle de sandbox contourné par les arguments dépliés. | v3.30.0 | v3.31.1 |
| `twig/twig` | [CVE-2026-133763](https://symfony.com/cve-2026-133763) | Contrôle de sandbox contourné par le test is true. | v3.30.0 | v3.31.1 |
| `twig/twig` | [CVE-2026-133768](https://symfony.com/cve-2026-133768) | Contournement de la liste de propriétés autorisées par le filtre join. | v3.30.0 | v3.31.1 |
| `twig/twig` | [CVE-2026-133765](https://symfony.com/cve-2026-133765) | Contrôle de sandbox contourné par des expressions d’affectation. | v3.30.0 | v3.31.1 |
| `twig/twig` | [CVE-2026-133767](https://symfony.com/cve-2026-133767) | Contrôle de sandbox contourné par le parent dynamique de embed. | v3.30.0 | v3.31.1 |
| `twig/twig` | [CVE-2026-133771](https://symfony.com/cve-2026-133771) | Échappement manquant pour une variable portant le nom d’un alias de macro. | v3.30.0 | v3.31.1 |
| `twig/twig` | [CVE-2026-133772](https://symfony.com/cve-2026-133772) | Contournement des balises autorisées par une branche guard. | v3.30.0 | v3.31.1 |
| `web-auth/webauthn-lib` | [GHSA-rxc4-cg58-jrpw](https://github.com/web-auth/webauthn-framework/security/advisories/GHSA-rxc4-cg58-jrpw) | Allocation excessive avant validation de la longueur CBOR. | 5.3.12 | 5.3.17 |
| `web-auth/webauthn-lib` | [GHSA-8gvp-8vj9-p3q7](https://github.com/web-auth/webauthn-framework/security/advisories/GHSA-8gvp-8vj9-p3q7) | Distinction des faux identifiants permettant une énumération des comptes. | 5.3.12 | 5.3.17 |
| `web-auth/webauthn-lib` | [GHSA-p8cj-mmjr-5c2m](https://github.com/web-auth/webauthn-framework/security/advisories/GHSA-p8cj-mmjr-5c2m) | Statut de révocation ignoré dans certains rapports de métadonnées. | 5.3.12 | 5.3.17 |
| `web-auth/webauthn-lib` | [GHSA-c9p6-r72h-rp3x](https://github.com/web-auth/webauthn-framework/security/advisories/GHSA-c9p6-r72h-rp3x) | Attestations falsifiées et déni de service via les certificats reçus. | 5.3.12 | 5.3.17 |
| `web-auth/webauthn-lib` | [GHSA-2jv3-c2vg-rhc4](https://github.com/web-auth/webauthn-framework/security/advisories/GHSA-2jv3-c2vg-rhc4) | Vérification de la chaîne d’attestation omise pour un AAGUID nul. | 5.3.12 | 5.3.17 |
| `web-auth/webauthn-lib` | [GHSA-p653-gg6c-rrjw](https://github.com/web-auth/webauthn-framework/security/advisories/GHSA-p653-gg6c-rrjw) | Métadonnées FIDO acceptées sans chaîne vers une ancre de confiance. | 5.3.12 | 5.3.17 |

</details>

<details>
<summary>Compatibilité des dépendances</summary>

| Dépendance | Version retenue | Contrainte |
| --- | --- | --- |
| laravel/socialite | 5.30.0 | La version 5.33.0 demande phpseclib 4, alors que le client OIDC utilise phpseclib 3. Composer retient la version compatible. |
| vue-toastification | 2.0.0-rc.5 | Branche utilisée avec Vue 3. Le tag stable 1.7.14 cible Vue 2. |

</details>

<details>
<summary>Validation de la publication</summary>

| Contrôle | Résultat | Périmètre |
| --- | --- | --- |
| PHPUnit | 67 tests, 314 assertions réussis | PHP 8.4.28 et PHP 8.5.13 en CI. |
| Composer | Aucun avis de vulnérabilité ni paquet abandonné signalé | Audit du verrouillage actualisé. |
| npm | 0 vulnérabilité connue signalée | Audit du verrouillage actualisé. |
| Conteneur | Construction, démarrage et contrôles réussis | Accès aux paramètres, hooks internes, propriété des envois, reprise, suppression et extraction ZIP bornée. |
| Partages protégés | Contrôles réussis | Métadonnées verrouillées, mauvais mot de passe refusé, téléchargement individuel et archive avec le bon mot de passe. |
| Requêtes incomplètes | Contrôle réussi | Le point de santé répond pendant que huit requêtes incomplètes sont ouvertes. |
| Inventaire Alpine | Aucun correctif manquant détecté parmi les comparaisons de versions interprétées | Inventaire extrait de l’image AMD64 comparé aux bases secdb main/community d’Alpine 3.24 au 1er décembre 2026. |
| SMTP / SSO externes | À valider dans le déploiement | Les essais avec les serveurs et identifiants externes propres à chaque installation nécessitent leur configuration. |

</details>

<details>
<summary>Paquets système — différences de l’image publiée</summary>

Comparaison des inventaires APK des images AMD64 publiées le 12 novembre et le 1er décembre. Le changement de préfixe php83 vers php84 correspond à la migration du runtime et de ses extensions.

| Paquet Alpine | Avant | Après |
| --- | --- | --- |
| `caddy` | `2.11.4-r2` | `2.11.9-r0` |
| `glib` | `2.88.1-r1` | `2.88.4-r0` |
| `libcrypto3` | `3.5.9-r0` | `3.5.9-r2` |
| `libexpat` | `2.10.0-r0` | `2.11.0-r0` |
| `libffi` | `3.5.2-r1` | `3.8.2-r0` |
| `libpq` | `18.6-r0` | `18.7-r0` |
| `libssl3` | `3.5.9-r0` | `3.5.9-r2` |
| `libxml2` | `2.13.9-r2` | `2.13.9-r5` |
| `mbedtls3` | `3.6.7-r0` | `3.6.8-r0` |
| `php83` → `php84` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-bcmath` → `php84-bcmath` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-common` → `php84-common` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-ctype` → `php84-ctype` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-curl` → `php84-curl` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-dom` → `php84-dom` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-fileinfo` → `php84-fileinfo` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-fpm` → `php84-fpm` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-gd` → `php84-gd` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-iconv` → `php84-iconv` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-imap` → `php84-pecl-imap` | `8.3.36-r0` | `1.0.3-r0` |
| `php83-intl` → `php84-intl` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-ldap` → `php84-ldap` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-mbstring` → `php84-mbstring` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-mysqlnd` → `php84-mysqlnd` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-openssl` → `php84-openssl` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-pdo` → `php84-pdo` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-pdo_mysql` → `php84-pdo_mysql` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-pdo_pgsql` → `php84-pdo_pgsql` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-pdo_sqlite` → `php84-pdo_sqlite` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-pecl-igbinary` → `php84-pecl-igbinary` | `3.2.17_rc1-r0` | `3.2.17_rc1-r0` |
| `php83-pecl-memcached` → `php84-pecl-memcached` | `3.4.0-r0` | `3.4.0-r0` |
| `php83-pecl-mongodb` → `php84-pecl-mongodb` | `2.3.3-r0` | `2.3.3-r0` |
| `php83-pecl-msgpack` → `php84-pecl-msgpack` | `3.0.1-r0` | `3.0.1-r0` |
| `php83-pecl-redis` → `php84-pecl-redis` | `6.3.0-r0` | `6.3.0-r0` |
| `php83-phar` → `php84-phar` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-session` → `php84-session` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-simplexml` → `php84-simplexml` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-soap` → `php84-soap` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-sockets` → `php84-sockets` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-sodium` → `php84-sodium` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-tokenizer` → `php84-tokenizer` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-xml` → `php84-xml` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-xmlwriter` → `php84-xmlwriter` | `8.3.36-r0` | `8.4.28-r0` |
| `php83-zip` → `php84-zip` | `8.3.36-r0` | `8.4.28-r0` |
| `pyc` | `3.14.10-r1` | `3.14.10-r2` |
| `python3` | `3.14.10-r1` | `3.14.10-r2` |
| `python3-pyc` | `3.14.10-r1` | `3.14.10-r2` |
| `python3-pycache-pyc0` | `3.14.10-r1` | `3.14.10-r2` |
| `sudo` | `1.9.17_p2-r2` | — |
| `zlib` | `1.3.2-r1` | `1.4-r0` |
| `zstd-libs` | `1.5.7-r2` | `1.6.0-r1` |
| `python3-ndbm` | — | `3.14.10-r3` |

</details>

<details>
<summary>Dépendances PHP — différences exhaustives du verrouillage</summary>

Comparaison entre le commit `46860cf` du 12 novembre et le code publié `642624c`. Les versions proviennent des deux fichiers `composer.lock`. Les ajouts et retraits sont inclus.

| Paquet Composer | Avant | Après | Usage |
| --- | --- | --- | --- |
| `brick/math` | `0.14.8` | `1.0.0` | Production |
| `doctrine/deprecations` | `1.1.6` | `1.2.0` | Production |
| `egulias/email-validator` | `4.0.4` | `4.0.5` | Production |
| `fedeisas/laravel-mail-css-inliner` | `5.4.1` | `6.0.0` | Production |
| `filp/whoops` | `2.19.2` | `2.19.3` | Développement / tests |
| `firebase/php-jwt` | `v7.2.1` | `v7.2.2` | Production |
| `guzzlehttp/guzzle` | `7.16.1` | `7.17.0` | Production |
| `guzzlehttp/promises` | `2.6.0` | `2.6.2` | Production |
| `guzzlehttp/psr7` | `2.13.2` | `2.13.6` | Production |
| `guzzlehttp/uri-template` | `v1.0.11` | `v2.0.1` | Production |
| `intervention/gif` | `4.2.4` | `5.0.2` | Production |
| `intervention/image` | `3.11.10` | `4.4.2` | Production |
| `laravel/framework` | `v12.71.0` | `v13.44.1` | Production |
| `laravel/pail` | `v1.2.7` | `v1.3.0` | Développement / tests |
| `laravel/pint` | `v1.32.1` | `v1.32.3` | Développement / tests |
| `laravel/prompts` | `v0.3.26` | `v0.3.28` | Production |
| `laravel/sail` | `v1.69.0` | `v1.71.0` | Développement / tests |
| `laravel/sanctum` | `v4.3.3` | `v4.5.0` | Production |
| `laravel/serializable-closure` | `v2.1.0` | `v2.2.0` | Production |
| `laravel/tinker` | `v2.11.1` | `v3.2.0` | Production |
| `lcobucci/jwt` | `5.6.1` | `5.7.0` | Production |
| `league/commonmark` | `2.10.7` | `2.10.10` | Production |
| `league/uri` | `7.10.0` | `7.10.1` | Production |
| `league/uri-interfaces` | `7.10.0` | `7.10.1` | Production |
| `monolog/monolog` | `3.12.1` | `3.13.0` | Production |
| `nikic/php-parser` | `v5.9.0` | `v5.10.0` | Production |
| `nunomaduro/collision` | `v8.9.5` | `v8.9.6` | Développement / tests |
| `nunomaduro/termwind` | `v2.4.0` | `v2.4.1` | Production |
| `paragonie/constant_time_encoding` | `v3.1.3` | `v3.1.5` | Production |
| `phpseclib/phpseclib` | `3.0.58` | `3.0.59` | Production |
| `phpstan/phpdoc-parser` | `2.4.1` | `2.5.1` | Production |
| `phpunit/php-code-coverage` | `11.0.12` | `14.5.2` | Développement / tests |
| `phpunit/php-file-iterator` | `5.1.1` | `7.0.2` | Développement / tests |
| `phpunit/php-invoker` | `5.0.1` | `7.0.0` | Développement / tests |
| `phpunit/php-text-template` | `4.0.1` | `6.0.1` | Développement / tests |
| `phpunit/php-timer` | `7.0.1` | `9.0.0` | Développement / tests |
| `phpunit/phpunit` | `11.5.57` | `13.4.8` | Développement / tests |
| `ramsey/uuid` | `4.9.4` | `4.10.0` | Production |
| `sebastian/cli-parser` | `3.0.2` | `5.0.1` | Développement / tests |
| `sebastian/code-unit` | `3.0.3` | — | Développement / tests |
| `sebastian/code-unit-reverse-lookup` | `4.0.1` | — | Développement / tests |
| `sebastian/comparator` | `6.3.3` | `8.4.0` | Développement / tests |
| `sebastian/complexity` | `4.0.1` | `6.0.0` | Développement / tests |
| `sebastian/diff` | `6.0.2` | `9.0.1` | Développement / tests |
| `sebastian/environment` | `7.2.1` | `9.3.3` | Développement / tests |
| `sebastian/exporter` | `6.3.2` | `8.2.1` | Développement / tests |
| `sebastian/file-filter` | — | `1.0.0` | Développement / tests |
| `sebastian/git-state` | — | `1.1.0` | Développement / tests |
| `sebastian/global-state` | `7.0.2` | `9.0.1` | Développement / tests |
| `sebastian/lines-of-code` | `3.0.1` | `5.0.2` | Développement / tests |
| `sebastian/object-enumerator` | `6.0.1` | `8.1.0` | Développement / tests |
| `sebastian/object-reflector` | `4.0.1` | `6.1.0` | Développement / tests |
| `sebastian/recursion-context` | `6.0.3` | `8.0.1` | Développement / tests |
| `sebastian/type` | `5.1.3` | `7.0.2` | Développement / tests |
| `sebastian/version` | `5.0.2` | `7.1.0` | Développement / tests |
| `symfony/clock` | `v7.4.21` | `v8.2.0` | Production |
| `symfony/console` | `v7.4.23` | `v8.2.0` | Production |
| `symfony/css-selector` | `v7.4.22` | `v8.2.0` | Production |
| `symfony/error-handler` | `v7.4.22` | `v8.2.0` | Production |
| `symfony/event-dispatcher` | `v7.4.17` | `v8.2.0` | Production |
| `symfony/finder` | `v7.4.23` | `v8.2.0` | Production |
| `symfony/http-foundation` | `v7.4.23` | `v8.2.0` | Production |
| `symfony/http-kernel` | `v7.4.23` | `v8.2.0` | Production |
| `symfony/mailer` | `v7.4.22` | `v8.2.0` | Production |
| `symfony/mime` | `v7.4.22` | `v8.2.0` | Production |
| `symfony/polyfill-deepclone` | — | `v1.43.2` | Production |
| `symfony/polyfill-php83` | `v1.43.0` | — | Production |
| `symfony/polyfill-php85` | `v1.43.0` | `v1.44.0` | Production |
| `symfony/polyfill-php86` | — | `v1.43.0` | Production |
| `symfony/polyfill-uuid` | `v1.43.0` | — | Production |
| `symfony/process` | `v7.4.22` | `v8.2.0` | Production |
| `symfony/property-access` | `v7.4.23` | `v8.2.0` | Production |
| `symfony/property-info` | `v7.4.23` | `v8.2.0` | Production |
| `symfony/routing` | `v7.4.23` | `v8.2.0` | Production |
| `symfony/serializer` | `v7.4.23` | `v8.2.0` | Production |
| `symfony/string` | `v7.4.22` | `v8.2.0` | Production |
| `symfony/translation` | `v7.4.23` | `v8.2.0` | Production |
| `symfony/type-info` | `v7.4.23` | `v8.2.0` | Production |
| `symfony/uid` | `v7.4.21` | `v8.2.0` | Production |
| `symfony/var-dumper` | `v7.4.22` | `v8.2.0` | Production |
| `symfony/yaml` | `v7.4.23` | `v8.2.0` | Développement / tests |
| `theseer/tokenizer` | `1.3.1` | — | Développement / tests |
| `twig/twig` | `v3.30.0` | `v3.31.1` | Production |
| `vlucas/phpdotenv` | `v5.8.0` | `v5.8.1` | Production |
| `web-auth/webauthn-lib` | `5.3.12` | `5.3.17` | Production |
| `webmozart/assert` | `2.5.0` | `2.5.1` | Production |

</details>

<details>
<summary>Dépendances JavaScript — différences exhaustives du verrouillage</summary>

Les chemins correspondent aux entrées de `package-lock.json`. Les modules natifs optionnels de chaque plateforme sont inclus, ainsi que les paquets ajoutés ou retirés lors du passage à Vite 8.

| Entrée npm | Avant | Après |
| --- | --- | --- |
| `@babel/helper-string-parser` | `7.29.13` | `7.29.15` |
| `@babel/parser` | `7.29.13` | `7.29.15` |
| `@babel/types` | `7.29.11` | `7.29.15` |
| `@esbuild/aix-ppc64` | `0.25.12` | — |
| `@esbuild/android-arm` | `0.25.12` | — |
| `@esbuild/android-arm64` | `0.25.12` | — |
| `@esbuild/android-x64` | `0.25.12` | — |
| `@esbuild/darwin-arm64` | `0.25.12` | — |
| `@esbuild/darwin-x64` | `0.25.12` | — |
| `@esbuild/freebsd-arm64` | `0.25.12` | — |
| `@esbuild/freebsd-x64` | `0.25.12` | — |
| `@esbuild/linux-arm` | `0.25.12` | — |
| `@esbuild/linux-arm64` | `0.25.12` | — |
| `@esbuild/linux-ia32` | `0.25.12` | — |
| `@esbuild/linux-loong64` | `0.25.12` | — |
| `@esbuild/linux-mips64el` | `0.25.12` | — |
| `@esbuild/linux-ppc64` | `0.25.12` | — |
| `@esbuild/linux-riscv64` | `0.25.12` | — |
| `@esbuild/linux-s390x` | `0.25.12` | — |
| `@esbuild/linux-x64` | `0.25.12` | — |
| `@esbuild/netbsd-arm64` | `0.25.12` | — |
| `@esbuild/netbsd-x64` | `0.25.12` | — |
| `@esbuild/openbsd-arm64` | `0.25.12` | — |
| `@esbuild/openbsd-x64` | `0.25.12` | — |
| `@esbuild/openharmony-arm64` | `0.25.12` | — |
| `@esbuild/sunos-x64` | `0.25.12` | — |
| `@esbuild/win32-arm64` | `0.25.12` | — |
| `@esbuild/win32-ia32` | `0.25.12` | — |
| `@esbuild/win32-x64` | `0.25.12` | — |
| `@fortawesome/fontawesome-free` | — | `7.3.1` |
| `@oxc-project/types` | — | `0.160.0` |
| `@rolldown/binding-android-arm-eabi` | — | `1.3.4` |
| `@rolldown/binding-android-arm64` | — | `1.3.4` |
| `@rolldown/binding-darwin-arm64` | — | `1.3.4` |
| `@rolldown/binding-darwin-x64` | — | `1.3.4` |
| `@rolldown/binding-freebsd-x64` | — | `1.3.4` |
| `@rolldown/binding-linux-arm-gnueabihf` | — | `1.3.4` |
| `@rolldown/binding-linux-arm64-gnu` | — | `1.3.4` |
| `@rolldown/binding-linux-arm64-musl` | — | `1.3.4` |
| `@rolldown/binding-linux-ppc64-gnu` | — | `1.3.4` |
| `@rolldown/binding-linux-s390x-gnu` | — | `1.3.4` |
| `@rolldown/binding-linux-x64-gnu` | — | `1.3.4` |
| `@rolldown/binding-linux-x64-musl` | — | `1.3.4` |
| `@rolldown/binding-openharmony-arm64` | — | `1.3.4` |
| `@rolldown/binding-wasm32-wasi` | — | `1.3.4` |
| `@rolldown/binding-win32-arm64-msvc` | — | `1.3.4` |
| `@rolldown/binding-win32-x64-msvc` | — | `1.3.4` |
| `@rolldown/pluginutils` | — | `1.1.1` |
| `@rollup/rollup-android-arm-eabi` | `4.67.5` | — |
| `@rollup/rollup-android-arm64` | `4.67.5` | — |
| `@rollup/rollup-android-x64` | `4.67.5` | — |
| `@rollup/rollup-darwin-arm64` | `4.67.5` | — |
| `@rollup/rollup-darwin-x64` | `4.67.5` | — |
| `@rollup/rollup-freebsd-arm64` | `4.67.5` | — |
| `@rollup/rollup-freebsd-x64` | `4.67.5` | — |
| `@rollup/rollup-linux-arm-gnueabihf` | `4.67.5` | — |
| `@rollup/rollup-linux-arm-musleabihf` | `4.67.5` | — |
| `@rollup/rollup-linux-arm64-gnu` | `4.67.5` | — |
| `@rollup/rollup-linux-arm64-musl` | `4.67.5` | — |
| `@rollup/rollup-linux-loong64-gnu` | `4.67.5` | — |
| `@rollup/rollup-linux-loong64-musl` | `4.67.5` | — |
| `@rollup/rollup-linux-ppc64-gnu` | `4.67.5` | — |
| `@rollup/rollup-linux-ppc64-musl` | `4.67.5` | — |
| `@rollup/rollup-linux-riscv64-gnu` | `4.67.5` | — |
| `@rollup/rollup-linux-riscv64-musl` | `4.67.5` | — |
| `@rollup/rollup-linux-s390x-gnu` | `4.67.5` | — |
| `@rollup/rollup-linux-x64-gnu` | `4.67.5` | — |
| `@rollup/rollup-linux-x64-musl` | `4.67.5` | — |
| `@rollup/rollup-openbsd-x64` | `4.67.5` | — |
| `@rollup/rollup-openharmony-arm64` | `4.67.5` | — |
| `@rollup/rollup-win32-arm64-msvc` | `4.67.5` | — |
| `@rollup/rollup-win32-ia32-msvc` | `4.67.5` | — |
| `@rollup/rollup-win32-x64-gnu` | `4.67.5` | — |
| `@rollup/rollup-win32-x64-msvc` | `4.67.5` | — |
| `@tolgee/core` | `6.6.0` | `7.3.0` |
| `@tolgee/format-icu` | `6.6.0` | `7.3.0` |
| `@tolgee/vue` | `6.6.0` | `7.3.0` |
| `@tolgee/web` | `6.6.0` | `7.3.0` |
| `@types/estree` | `1.0.10` | — |
| `@vitejs/plugin-vue` | `5.2.4` | `6.0.11` |
| `@vue/compiler-core` | `3.5.45` | `3.5.46` |
| `@vue/compiler-dom` | `3.5.45` | `3.5.46` |
| `@vue/compiler-sfc` | `3.5.45` | `3.5.46` |
| `@vue/compiler-ssr` | `3.5.45` | `3.5.46` |
| `@vue/reactivity` | `3.5.45` | `3.5.46` |
| `@vue/runtime-core` | `3.5.45` | `3.5.46` |
| `@vue/runtime-dom` | `3.5.45` | `3.5.46` |
| `@vue/server-renderer` | `3.5.45` | `3.5.46` |
| `@vue/shared` | `3.5.45` | `3.5.46` |
| `autoprefixer` | `10.6.2` | `10.7.1` |
| `baseline-browser-mapping` | `2.11.35` | `2.11.41` |
| `bootstrap` | `5.3.8` | `5.3.9` |
| `browserslist` | `4.29.5` | `4.29.6` |
| `caniuse-lite` | `1.0.30001822` | `1.0.30001829` |
| `csstype` | `3.2.3` | `3.2.4` |
| `electron-to-chromium` | `1.5.477` | `1.5.496` |
| `esbuild` | `0.25.12` | — |
| `laravel-vite-plugin` | `1.3.0` | `3.2.1` |
| `lightningcss` | — | `1.33.0` |
| `lightningcss-android-arm64` | — | `1.33.0` |
| `lightningcss-darwin-arm64` | — | `1.33.0` |
| `lightningcss-darwin-x64` | — | `1.33.0` |
| `lightningcss-freebsd-x64` | — | `1.33.0` |
| `lightningcss-linux-arm-gnueabihf` | — | `1.33.0` |
| `lightningcss-linux-arm64-gnu` | — | `1.33.0` |
| `lightningcss-linux-arm64-musl` | — | `1.33.0` |
| `lightningcss-linux-x64-gnu` | — | `1.33.0` |
| `lightningcss-linux-x64-musl` | — | `1.33.0` |
| `lightningcss-win32-arm64-msvc` | — | `1.33.0` |
| `lightningcss-win32-x64-msvc` | — | `1.33.0` |
| `lucide-vue-next` | `0.474.0` | `1.85.0` |
| `napi-windows-process-start-time` | — | `0.1.0` |
| `node-releases` | `2.0.63` | `2.0.66` |
| `postcss` | `8.5.32` | `8.5.34` |
| `rolldown` | — | `1.3.4` |
| `rollup` | `4.67.5` | — |
| `sass` | `1.107.1` | `1.108.2` |
| `sass-embedded` | `1.107.1` | `1.108.2` |
| `sass-embedded-all-unknown` | `1.107.1` | `1.108.2` |
| `sass-embedded-android-arm` | `1.107.1` | `1.108.2` |
| `sass-embedded-android-arm64` | `1.107.1` | `1.108.2` |
| `sass-embedded-android-riscv64` | `1.107.1` | `1.108.2` |
| `sass-embedded-android-x64` | `1.107.1` | `1.108.2` |
| `sass-embedded-darwin-arm64` | `1.107.1` | `1.108.2` |
| `sass-embedded-darwin-x64` | `1.107.1` | `1.108.2` |
| `sass-embedded-linux-arm` | `1.107.1` | `1.108.2` |
| `sass-embedded-linux-arm64` | `1.107.1` | `1.108.2` |
| `sass-embedded-linux-musl-arm` | `1.107.1` | `1.108.2` |
| `sass-embedded-linux-musl-arm64` | `1.107.1` | `1.108.2` |
| `sass-embedded-linux-musl-riscv64` | `1.107.1` | `1.108.2` |
| `sass-embedded-linux-musl-x64` | `1.107.1` | `1.108.2` |
| `sass-embedded-linux-riscv64` | `1.107.1` | `1.108.2` |
| `sass-embedded-linux-x64` | `1.107.1` | `1.108.2` |
| `sass-embedded-unknown-all` | `1.107.1` | `1.108.2` |
| `sass-embedded-win32-arm64` | `1.107.1` | `1.108.2` |
| `sass-embedded-win32-x64` | `1.107.1` | `1.108.2` |
| `source-map-js` | `1.2.2` | `1.3.0` |
| `update-browserslist-db` | `1.3.4` | `1.4.0` |
| `vite` | `6.4.5` | `8.4.0` |
| `vue` | `3.5.45` | `3.5.46` |

Les modules dont la version est identique dans les deux verrouillages sont consultables dans `composer.lock` et `package-lock.json` du commit publié.

</details>

<details>
<summary>Liens de suivi</summary>

| Ressource | Lien |
| --- | --- |
| Diff complet de cette mise à jour | [46860cf → 642624c](https://github.com/leroyconstant/Erugo/compare/46860cf09bf95ead90bcefbb0e84efb5e210cde3...642624c1b51e92707a99eb3e61ffec4104828b06) |
| Notes de sécurité du fork | [docs/SECURITY-UPGRADE.md](docs/SECURITY-UPGRADE.md) |
| Notes ErugoOSS 0.3.1 | [Correctifs amont](https://erugo.app/docs/releases/0-3-1/) |
| Publication amont 0.3.2 | [ErugoOSS v0.3.2](https://github.com/ErugoOSS/Erugo/releases/tag/v0.3.2) |

</details>

<details>
<summary>Historique antérieur du fork</summary>

Modifications intégrées avant la mise à jour du 1er décembre. Les versions indiquées dans ce tableau décrivent leur état au moment de chaque commit.

| Commit | Modification | Effet concret |
| --- | --- | --- |
| [962fed3](https://github.com/leroyconstant/Erugo/commit/962fed304871186104c815fda794888eff84c8d8) | Mise à jour du runtime PHP et des dépendances ; fiabilisation du démarrage | Image Alpine 3.24 avec PHP 8.3.36 minimum, dépendances actualisées, désactivation du suivi natif des envois par les sessions PHP et initialisation des répertoires persistants et de SQLite avant les migrations. |
| [ce93a4b](https://github.com/leroyconstant/Erugo/commit/ce93a4bb6a8099300d74d804004479e4c28282e1) | Publication sur GitHub Container Registry | Images `linux/amd64` et `linux/arm64`, publiées après les vérifications PHP et conteneur. |
| [37b9feb](https://github.com/leroyconstant/Erugo/commit/37b9febe6fef2ea89de9de980f029d3519afa4f6) | Ajustement de la chaîne de publication | Limites de durée des tâches CI et relance de la publication GHCR. |
| [26d38dd](https://github.com/leroyconstant/Erugo/commit/26d38ddc2207cb1497fc934573b921170f1682fa) | Contrôles d’accès, sessions, envois et archives ZIP | Paramètres réservés aux administrateurs, contrôle de propriété des envois tus, hooks internes protégés, jetons de types distincts, cookies de renouvellement protégés, vérification de l’adresse e-mail pour le rattachement et la création automatiques SSO, extraction ZIP bornée et protection contre la traversée de chemins. Les extensions tus de concaténation et de longueur différée sont refusées pour éviter le contournement des contrôles. |
| [1e4ef16](https://github.com/leroyconstant/Erugo/commit/1e4ef16439580f3ef539bbf42b0206755ed0fb88) | Révocation durable des jetons | Une réactivation de compte ou un changement de rôle ne rend plus valides des jetons déjà révoqués. |
| [4bb0f33](https://github.com/leroyconstant/Erugo/commit/4bb0f33e73d12167fe4426b6ee2ddfec1a179362) | Traductions françaises de la page « À propos de » | Les 21 clés utilisées par la page disposent de libellés français, notamment pour les boutons, les crédits et les informations système. |
| [46860cf](https://github.com/leroyconstant/Erugo/commit/46860cf09bf95ead90bcefbb0e84efb5e210cde3) | Ouverture des liens sans session Erugo | Suppression de l’en-tête Bearer null sur la lecture publique et affichage d’une erreur de chargement en cas d’échec. |

</details>

<details>
<summary>Image Docker publiée</summary>

Dernière image vérifiée lors de cette mise à jour : **1er décembre 2026**, pour **AMD64 et ARM64**.

- Registre : [ghcr.io/leroyconstant/erugo](https://github.com/leroyconstant/Erugo/pkgs/container/erugo).
- Code source : [`fa1a9aae1561d38a09df5cc7a3fbe2f9bdd07019`](https://github.com/leroyconstant/Erugo/commit/fa1a9aae1561d38a09df5cc7a3fbe2f9bdd07019).
- Tag lié au commit : `ghcr.io/leroyconstant/erugo:sha-fa1a9aae1561d38a09df5cc7a3fbe2f9bdd07019`.
- Digest de l’index multiarchitecture : `sha256:0ea9a1fd24ee1ff2af2392bb91e29b5e536975860f5ee2c67b3e0ccd1df0ff5d`.
- Tag de suivi : `ghcr.io/leroyconstant/erugo:latest`. Il évolue après les publications validées de `main` ; le digest ci-dessus reste une référence fixe.

Le SHA du commit identifie le code source ; le digest `sha256:` identifie l’image publiée. Pour installer exactement cette version, utilisez le digest :

```yaml
services:
  app:
    image: ghcr.io/leroyconstant/erugo@sha256:0ea9a1fd24ee1ff2af2392bb91e29b5e536975860f5ee2c67b3e0ccd1df0ff5d
    restart: unless-stopped
    environment:
      APP_ENV: production
      APP_DEBUG: "false"
    volumes:
      - ./erugo-storage:/var/www/html/storage
    ports:
      - "9998:80"
```

Au premier démarrage :

```sh
docker compose pull
docker compose up -d
```

Accédez ensuite à `http://ADRESSE_DU_SERVEUR:9998` pour la configuration initiale. Pour suivre les prochaines publications, remplacez la valeur `image` par `ghcr.io/leroyconstant/erugo:latest`. Le fichier [docker-compose-prod.yml](docker-compose-prod.yml) fournit cette variante, avec un chemin de stockage et un port paramétrables.

### Mettre à jour une installation existante

1. Sauvegardez le répertoire de stockage persistant et votre fichier Compose. Avec SQLite, arrêtez le service pendant la sauvegarde pour conserver une copie cohérente de la base ; avec une base externe, sauvegardez-la également.
2. Remplacez uniquement la référence `image` dans votre Compose par celle ci-dessus. Conservez le chemin du volume existant et vos paramètres de déploiement. Si vous utilisez un ancien digest, un simple `pull` ne le fera pas évoluer.
3. Dans le répertoire de votre Compose, appliquez la mise à jour :

```sh
docker compose pull
docker compose up -d
docker compose ps
docker compose logs --tail=100 app
```

Le conteneur applique les migrations au démarrage. Vérifiez ensuite la connexion, l’envoi et le téléchargement d’un fichier. Rechargez l’interface avec **Ctrl + F5** pour charger les nouvelles traductions. N’utilisez pas `docker compose down -v` pour une mise à jour : les données persistantes doivent être conservées.

Les commandes ci-dessus supposent un fichier Compose standard dans le répertoire courant. Pour utiliser directement le fichier du dépôt, ajoutez `-f docker-compose-prod.yml` à chaque commande `docker compose`.

</details>

<details>
<summary>Présentation du projet original</summary>

La présentation et les crédits ci-dessous proviennent du projet Erugo original. Pour déployer ce fork, utilisez les références GHCR documentées ci-dessus.


[![Discord Banner 2](https://img.shields.io/badge/Join%20Us%20On%20Discord-8A2BE2)](https://discord.gg/M74X2wmqY8)

# Erugo

**Your Self-Hosted File Sharing Platform**

Erugo is a powerful, self-hosted file-sharing platform that puts you in **complete control** of your data. Built with PHP/Laravel and a Vue.js frontend, it offers secure, customisable file-transfer capabilities through an elegant user interface.

### Why Self-Host?

#### Your Data, Your Rules

Files stay on your infrastructure. No third-party access, no data mining, no surprises.

#### Deploy Anywhere

Run on your own server, VPS, or even a Raspberry Pi. Docker makes setup a breeze.

#### Open Source Forever

MIT licensed. Inspect the code, contribute features, or fork it for your own needs.

### Support Erugo's Development

If you would like to support Erugo's development, please consider donating to the project. Your support helps me maintain and improve the software.

[![ko-fi](https://ko-fi.com/img/githubbutton_sm.svg)](https://ko-fi.com/B0B11BF8EC)

## Quick Start

You can use the example docker-compose.yaml below to run Erugo in a container.

```yaml
services:
  app:
    image: ghcr.io/leroyconstant/erugo:latest
    restart: unless-stopped
    volumes:
      - ./erugo-storage:/var/www/html/storage # Use a dedicated folder
    ports:
      - "9998:80"
```

The above docker-compose.yml provides a basic configuration starting point that will get Erugo up and running with a default sqlite database.

```sh
docker compose up -d
``` 

## Screenshots

![Upload Interface](.github/images/screenshots/main-screen-with-files.png)

_Effortless uploads with multiple file support, progress tracking, and folder support_

![My Shares](.github/images/screenshots/main-screen-with-password-form.png)

_Password protect your shares for extra security_

![Settings](.github/images/screenshots/main-screen-with-reverse-share-req.png)

_Invite guests to upload files to your account with a one-time reverse share token_

![image](.github/images/screenshots/login-screen-with-external-providers.png)

_Login screen with external auth provider support_

## Demo

Check out a sample share on our demo site at [demo.erugo.app/shares/tight-silence-sweet-sea](https://demo.erugo.app/shares/tight-silence-sweet-sea). While uploads are disabled on the demo, you can experience the recipient's view and download the sample file.

### Sponsored by BoxToPlay

<a href="https://www.boxtoplay.com/go/erugogithub">
  <img src="https://github.com/user-attachments/assets/4101b54c-df05-46db-8939-9ad4acb4f26f" alt="Box to Play" width="240">
</a>

BoxToPlay offers premium VPS and game servers at competitive prices. They have generously contributed server resources to support Erugo's infrastructure, for which I am deeply grateful. Explore their services at [boxtoplay.com](https://www.boxtoplay.com/go/erugogithub).


## Videos Featuring Erugo

- ["Erugo - Self-Hosted File Sharing Platform" by DB Tech](https://www.youtube.com/watch?v=zqipBHSSPm4)
- ["Ditch WeTransfer! Self-Host Erugo for Secure File Sharing with Docker" by KeepItTechie](https://www.youtube.com/watch?v=FrcBALXDIRU)

## Community Content
- [Installer Erugo avec Docker (french)](https://belginux.com/installer-erugo-avec-docker/)
- [How to Install Erugo on Your Server: Step-by-Step Guide for Secure File Sharing](https://www.linkedin.com/pulse/how-install-erugo-your-server-step-by-step-guide-secure-montinaro-yzbcf)

## Key Features

### Effortless Uploads
- Multiple file support with progress tracking
- Folder uploads that maintain structure
- Large file support with automatic resume
- Drag and drop interface

### Human-Friendly Share Links
- Generate memorable URLs like `you.com/shares/quiet-cloud-shrill-thunder`
- No more cryptic strings — easy to share and remember

### Security & Access Control
- Optional password protection for shares
- Configurable expiration dates
- Download limits per share
- Only authorized users can create shares

### Customizable Branding
- Built-in themes (light and dark modes)
- Custom themes via the web interface
- Logo and color customization
- Easy white-labeling for your organization

### Powerful Dashboard
- Track downloads and monitor activity
- Manage shares, extend expiration, or revoke access
- Easy user management with invite system

### Additional Features
- **Reverse Share** — Invite guests to upload files to your account with a one-time token
- **Email Support** — Full email support for notifications, password reset, and more
- **Interactive Setup** — User-friendly first-run configuration
- **Zero-Configuration** — Reasonable defaults out of the box
- **Automatic Cleanup** — Shares automatically deleted after expiration
- **Translations** — Fully translatable with multiple languages supported

## How It Works

1. **Upload** — Drag and drop files or select them from your device
2. **Configure** — Set optional password protection, expiration dates, and download limits
3. **Share** — Get a clean, human-readable URL to share with anyone
4. **Manage** — Track downloads, revoke access, or extend expiration dates from your dashboard

## Star History

Give this repository a star to keep track of releases and updates. Stars are also great for motivating me to keep adding features!

[![Star History Chart](https://api.star-history.com/svg?repos=DeanWard/erugo&type=Date)](https://star-history.com/#DeanWard/erugo&Date)

## Customization

As an open-source project, Erugo can be tailored to your needs:

- Customize the UI to match your brand
- Modify URL structures and authentication methods
- Extend functionality through code modifications

## Translations

Currently, the following languages are supported:
- English
- French (Thanks to [@zarev](https://github.com/zarevskaya) & [@thibdevan](https://github.com/thibdevan))
- German
- Italian
- Dutch
- Portuguese (Thanks to Distermaer)

Erugo is fully translatable. If you would like to contribute a translation, please join our [Discord server](https://discord.gg/M74X2wmqY8) and drop a message in general channel.

## Development

Erugo is a Laravel application and uses Laravel Sail to run the development environment.

Run the following commands to start the server, run migrations, and start vite in dev mode.

### Generate database
```sh
touch database/database.sqlite
chmod 666 database/database.sqlite
```

### Install laravel dependencies
```sh
composer install
npm install
sail up -d
```

### Generate .env file
```sh
cp .env.example .env
chmod 666 .env
sail artisan key:generate
sail artisan jwt:secret
```

### Run the development server
```sh
sail artisan migrate
sail artisan db:seed
npm run dev
```

## Build it yourself

To build the docker image yourself, run the following command.

```sh
docker build -t erugo:local -f docker/alpine/Dockerfile .
```
If you would like to push the image to Docker Hub, run the following command. You will need to have a Docker Hub account and be logged in.
```sh
DOCKER_HUB_USERNAME=<your-docker-hub-username> ./publish-docker-image.sh
```

## Contributing

We welcome community contributions! Feel free to:

- Submit bug reports and feature requests
- Translate Erugo to your language
- Create pull requests
- Engage in discussions

## License

Erugo is released under the MIT License, ensuring maximum flexibility for both personal and commercial use.

---

🚀 **Ready to take control of your file sharing? Deploy Erugo in minutes and start sharing securely!**

## Disclaimer

### Intended Use
Erugo is designed for legitimate file-sharing purposes such as transferring work assets, design files, media content, and other non-sensitive data between trusted parties. It is not intended for sharing illegal, harmful, or unauthorized content.

### Administrator Responsibility
As a self-hosted application, administrators who deploy Erugo are solely responsible for:
- Compliance with all applicable local, national, and international laws
- Proper configuration and security of their instance
- Monitoring and moderating the content shared through their instance
- Implementing appropriate terms of service for their users

### No Warranty
ERUGO IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.

### Recommended Practices
We strongly recommend that administrators:
- Implement access controls to limit who can create shares
- Configure appropriate file size limits
- Set reasonable expiration periods for shares
- Regularly review system logs
- Consider implementing additional monitoring if deploying in production environments

By downloading, installing, or using Erugo, you acknowledge that you have read and understood this disclaimer.

</details>
