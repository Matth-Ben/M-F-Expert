# Mise en ligne (Infomaniak)

## Principe

```
push sur main ──► GitHub Actions (.github/workflows/build.yml)
                    composer install --no-dev   → vendor/, public/wordpress/, public/app/plugins/
                    pnpm install && pnpm build  → custom-theme/build/, custom-theme/dist/
                    commit du tout sur la branche `production`
                                │
serveur Infomaniak ◄── git pull de `production` (clé de déploiement, lecture seule)
```

Le serveur n'a besoin ni de Composer ni de Node. `main` reste propre (rien de généré n'y est versionné).
`.env`, `public/app/uploads/` et `public/app/languages/` ne sont jamais dans git : ils restent sur le serveur.

## 1. Clé SSH du serveur → GitHub (lecture seule)

Sur le serveur Infomaniak (en SSH) :

```bash
ssh-keygen -t ed25519 -C "infomaniak-mfexpert" -f ~/.ssh/github_mfexpert -N ""
cat >> ~/.ssh/config <<'EOF'

Host github-mfexpert
  HostName github.com
  User git
  IdentityFile ~/.ssh/github_mfexpert
  IdentitiesOnly yes
EOF
chmod 600 ~/.ssh/config
cat ~/.ssh/github_mfexpert.pub
```

Copier la clé publique affichée dans GitHub : dépôt **Matth-Ben/M-F-Expert → Settings → Deploy keys → Add deploy key**, titre « Infomaniak », **sans** cocher « Allow write access ».
(En ligne de commande : `gh repo deploy-key add cle.pub --repo Matth-Ben/M-F-Expert --title Infomaniak`.)

Vérifier : `ssh -T git@github-mfexpert` → « Hi Matth-Ben/M-F-Expert! You've successfully authenticated… ».

Une clé de déploiement ne donne accès qu'à **un seul** dépôt : chaque projet hébergé sur le serveur a donc sa clé et son alias `github-<projet>` (jamais `Host github.com`, qui ferait utiliser la clé d'un autre projet). Le dépôt cloné garde l'alias dans son adresse : les `git pull` / `git fetch` suivants prennent la bonne clé.

## 2. Premier déploiement sur le serveur

La branche `production` est créée par le premier passage de la CI (push sur `main`, ou onglet Actions → « Build & deploy » → Run workflow).

```bash
cd ~/sites                                   # dossier du site chez Infomaniak
git clone -b production git@github-mfexpert:Matth-Ben/M-F-Expert.git mfexpert
cd mfexpert
cp .env.example .env                         # APP_ENV=production, WP_HOME, WP_SITEURL=…/wordpress, DB_*, salts, WP_DEBUG=false
mkdir -p public/app/uploads
```

Dans le Manager Infomaniak, faire pointer la **racine du site** sur `mfexpert/public` (jamais sur `mfexpert/` : `.env` et `vendor/` ne doivent pas être servis).
Importer la base et les médias (`public/app/uploads`), puis :

```bash
cd public && wp --path=wordpress search-replace 'https://mfexpert.local' 'https://<domaine>' --all-tables
wp --path=wordpress rewrite flush
```

## 3. Déploiements suivants

Manuel, sur le serveur :

```bash
cd ~/sites/mfexpert && git pull --ff-only
```

Automatique (facultatif) : la CI peut lancer cette mise à jour elle-même. Il faut une **seconde** clé, qui permet cette fois à GitHub de se connecter au serveur :

```bash
ssh-keygen -t ed25519 -C "github-actions-mfexpert" -f gha_mfexpert -N ""   # sur votre poste
```

- ajouter `gha_mfexpert.pub` dans `~/.ssh/authorized_keys` du serveur ;
- dans GitHub, **Settings → Secrets and variables → Actions**, créer :

| Secret | Valeur |
|---|---|
| `INFOMANIAK_SSH_HOST` | hôte SSH (Manager Infomaniak → FTP/SSH) |
| `INFOMANIAK_SSH_USER` | utilisateur SSH |
| `INFOMANIAK_SSH_KEY` | contenu de la clé **privée** `gha_mfexpert` |
| `INFOMANIAK_PATH` | chemin absolu du dépôt sur le serveur (ex. `/home/clients/…/sites/mfexpert`) |

Puis supprimer `gha_mfexpert` de votre poste. Sans ces secrets, l'étape « Deploy to Infomaniak » est simplement sautée.

## Mises à jour de WordPress et des plugins

Jamais depuis l'admin : en production (`APP_ENV=production`), `DISALLOW_FILE_MODS` masque les mises à jour et l'installation de plugins (sinon `git pull` bloquerait, ou le déploiement automatique annulerait la mise à jour après la migration de la base). En local :

```bash
composer update && git add composer.lock && git commit -m "Mise à jour WordPress et plugins" && git push
```

Puis, sur le serveur, après la CI : `git pull --ff-only` et les commandes ci-dessous.

`public/app/languages/` (traductions) n'est pas dans git : l'envoyer à la main (`tar` + `scp`) après un ajout de plugin ou une mise à jour majeure.

## Après un déploiement qui change les plugins ou les endpoints

```bash
cd public && wp --path=wordpress core update-db && wp --path=wordpress rewrite flush
```

## Cloudflare devant le site

Protection DDoS, pare-feu et en-têtes de sécurité gratuits. Le site reste hébergé chez Infomaniak ; seul le DNS passe chez Cloudflare.

1. dash.cloudflare.com > « Add a domain » > `mfexpert-antipoux.fr`, plan Free.
2. Comparer les enregistrements importés avec la zone DNS du Manager Infomaniak : A/AAAA de `@` et `www` en **proxied** (nuage orange) ; **tout ce qui touche aux mails en « DNS only »** (nuage gris) : MX, SPF, DKIM, DMARC, `autoconfig`/`autodiscover` (sinon la messagerie et l'envoi du formulaire de contact cassent).
3. Chez Infomaniak : désactiver DNSSEC, puis remplacer les serveurs de noms par ceux de Cloudflare (bascule en quelques minutes à 24 h, sans coupure). Une fois la zone active, DNSSEC peut être réactivé côté Cloudflare.
4. Réglages Cloudflare : SSL/TLS « Full (strict) » + « Always Use HTTPS » + TLS 1.2 minimum ; niveau de sécurité automatique (plus réglable) ; **pas de Bot Fight Mode** (bloque les tâches planifiées, sans exception possible en plan gratuit) ; pas de règle « Cache Everything » (admin, formulaire) ; Rocket Loader désactivé (casse les modules JS et Barba).
5. Règles (Sécurité › Règles de sécurité, Règles › Transform Rules) :
   - **Ignorer** (en premier) : Wordfence Central, `ip.src in {54.68.32.247 44.235.211.232 54.71.203.174}` → saute les autres règles personnalisées, la limite de débit, la vérification du navigateur et le niveau de sécurité (sinon le challenge sur `/wordpress/wp-admin/` bloque sa connexion). Liste à jour : Wordfence > Central.
   - **Bloquer** : `xmlrpc.php`, chemins en `/.` (sauf `/.well-known/`, renouvellement du certificat), `readme.html`, `license.txt`, `wp-config`, `debug.log`, `install.php`, `setup-config.php` ; tout `.php` sous `/app/uploads/`.
   - **Managed Challenge** : `wp-login.php` et `/wordpress/wp-admin/` (sauf `admin-ajax.php` et `admin-post.php` : le formulaire de contact passe par `admin-post.php`).
   - **Limite de débit** (une seule règle en plan gratuit) : `POST` sur `wp-login.php` ou `admin-post.php` (connexion + formulaire de contact), 5 par 10 s et par IP → blocage 10 s.
   - **En-têtes de réponse** : `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy: camera=(), microphone=(), geolocation=()`.
   - Ne jamais filtrer `/wp-json/` (éditeur de blocs, panneaux `wpg/v1/fragment`), `wp-cron.php` ni le suivi Matomo (`/app/plugins/matomo/`).

Expressions prêtes à coller (« Edit expression ») :

```
# Bloquer
(http.request.uri.path contains "xmlrpc.php")
or (http.request.uri.path contains "/." and not starts_with(http.request.uri.path, "/.well-known/"))
or (http.request.uri.path contains "readme.html") or (http.request.uri.path contains "license.txt")
or (http.request.uri.path contains "wp-config") or (http.request.uri.path contains "debug.log")
or (http.request.uri.path contains "install.php") or (http.request.uri.path contains "setup-config.php")
or (starts_with(http.request.uri.path, "/app/uploads/") and http.request.uri.path contains ".php")

# Managed Challenge
(http.request.uri.path contains "wp-login.php")
or (starts_with(http.request.uri.path, "/wordpress/wp-admin/")
    and not http.request.uri.path contains "admin-ajax.php"
    and not http.request.uri.path contains "admin-post.php")

# Limite de débit
http.request.method eq "POST" and (http.request.uri.path contains "wp-login.php" or http.request.uri.path contains "admin-post.php")
```

`wp-config.php` rétablit l'IP du visiteur (en-tête `CF-Connecting-IP`) seulement pour les requêtes venant des plages de Cloudflare : comparer de temps en temps la liste avec https://www.cloudflare.com/ips. Dans Wordfence > Tous les réglages > « How does Wordfence get IPs », garder **« Use PHP's built-in REMOTE_ADDR »** (déjà corrigé par `wp-config.php`). Force brute : blocage après 5 échecs de connexion et 5 demandes de mot de passe oublié (sur 4 h, blocage 4 h). Pare-feu en mode de base : ne pas lancer l'« optimisation » du WAF, elle écrirait dans `public/.user.ini` (versionné, écrasé au prochain déploiement). SSH et `git pull` ne changent pas.

Vérifier après la bascule :

```bash
curl -sI https://mfexpert-antipoux.fr/ | grep -i 'cf-ray\|x-frame\|x-content-type'   # Cloudflare + en-têtes de sécurité
curl -s -o /dev/null -w '%{http_code}\n' https://mfexpert-antipoux.fr/xmlrpc.php      # 403 attendu
```
