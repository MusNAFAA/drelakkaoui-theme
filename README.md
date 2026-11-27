# Site du Dr Amine El Akkaoui — thème WordPress

Thème sur mesure, bilingue **français / arabe** (mise en page miroir RTL), pour le cabinet de gastro-entérologie du Dr Amine El Akkaoui à Rabat — https://www.drelakkaoui.com

## Contenu du dépôt

| Chemin | Rôle |
|---|---|
| `theme/drelakkaoui/` | Le thème WordPress |
| `server/uploads.htaccess` | Bloque l'exécution de scripts dans `wp-content/uploads` |
| `.cpanel.yml` | Déploiement automatique par cPanel « Git Version Control » |

## Déploiement

1. cPanel › Git Version Control : le dépôt est cloné dans `~/repositories/drelakkaoui-theme`.
2. « Pull or Deploy » › *Update from Remote* puis *Deploy HEAD Commit*.
3. `.cpanel.yml` copie le thème dans `public_html/wp-content/themes/drelakkaoui` et pose la protection du dossier des médias.

Ne jamais modifier les fichiers du thème directement sur le serveur : toute modification passe par ce dépôt.

## Extensions requises

- **Polylang** — langues FR (par défaut) et AR. Les spécialités, examens et cas cliniques sont traduisibles.

Aucun constructeur de pages, aucun gestionnaire de fichiers.

## Où modifier quoi (administration WordPress)

| Élément du site | Où |
|---|---|
| Téléphone, WhatsApp, adresse, horaires (FR/AR), carte, urgence | Apparence › Personnaliser › **Cabinet** |
| Titre et texte d'accueil, biographie, parcours, mention média, portrait | Page d'accueil de chaque langue (boîte « Contenu du site » + image mise en avant) |
| Les 4 spécialités | Menu **Spécialités** (titre + extrait, ordre = attribut « Ordre ») |
| Les fiches examens | Menu **Examens** (groupe Explorer/Traiter, résumé, étapes, vidéo, examens liés) |
| Les vidéos | Menu **Cas cliniques** (URL YouTube, thème, « à la une ») |

## Sécurité intégrée au thème

XML-RPC désactivé, version WordPress masquée, commentaires désactivés, énumération des comptes bloquée, en-têtes de sécurité, édition de fichiers depuis l'admin interdite, vidéos YouTube chargées au clic (youtube-nocookie).

## Développement

PHP 8.1+, WordPress 6.4+. Pas d'étape de build : CSS et JS sont écrits à la main.
