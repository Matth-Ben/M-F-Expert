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
