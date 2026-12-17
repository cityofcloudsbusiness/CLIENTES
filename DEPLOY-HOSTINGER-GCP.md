# Guia de Deploy — GitHub → Hostinger (`public_html`) e Google Cloud Platform (Cloud Run)

Este repositório já está estruturado no padrão **Raiz = `public_html`** (idêntico ao padrão `hostinger-laravel-git-deploy`), com o núcleo do Laravel protegido dentro de `logtrf-app/` e dupla camada de bloqueio `.htaccess`, além de empacotamento completo em container otimizado com **PHP 8.3 + OPcache JIT** para o **Google Cloud Platform (Cloud Run)**.

---

## 1. Subir para o GitHub (1ª vez)

```powershell
git remote add origin https://github.com/SEU_USUARIO/SEU_REPOSITORIO.git
git push -u origin main
```

> **Atenção:** A pasta `build/` (gerada pelo `npm run build`) **vai no Git propositalmente**, assim a Hostinger não precisa de Node.js. Já `logtrf-app/vendor/`, `logtrf-app/.env` e `logtrf-app/database/*.sqlite` ficam no `.gitignore` para nunca sobrescrever dados de produção.

---

## 2. Deploy Automático na Hostinger (hPanel + GitHub)

### Checklist Único (feito só na 1ª vez no servidor)
1. **Limpar `public_html` antes do 1º pull:** Se existir algum `.htaccess` ou `default.php` criado manualmente pela Hostinger em `public_html/`, apague-o no Gerenciador de Arquivos para evitar conflito do Git.
2. **Conectar Git no hPanel (`Avançado → Git`):**
   - Repositório: URL do seu GitHub
   - Branch: `main`
   - Diretório de instalação: deixe em branco (raiz = `public_html`)
   - Clique em **Implantar** e ative a **Implantação Automática (Webhook)**.
3. **Configurar Versão do PHP (`Avançado → Configuração de PHP`):**
   - Selecione **PHP 8.3** ou **PHP 8.4** (compatível com Laravel 13; verificado no `composer.lock`).
4. **Criar `public_html/logtrf-app/.env`:**
   - Copie o modelo `logtrf-app/.env.production.example` para `logtrf-app/.env`.
   - Preencha `APP_URL=https://seudominio.com.br` e gere uma `APP_KEY` (via SSH `php artisan key:generate` ou localmente com `php logtrf-app/artisan key:generate --show`).
   - Escolha **SQLite** (`DB_CONNECTION=sqlite` — zero configuração de servidor) ou **MySQL da Hostinger** (`DB_CONNECTION=mysql` com os dados criados no hPanel).
5. **Instalar `vendor/` e inicializar o banco (via SSH na Hostinger — `Avançado → Acesso SSH`):**
   ```bash
   cd domains/SEUDOMINIO.COM.BR/public_html/logtrf-app
   composer install --no-dev --optimize-autoloader
   touch database/database.sqlite   # apenas se usar SQLite
   php artisan key:generate --force
   php artisan migrate --seed --force
   php artisan optimize
   ```
   *(Se o plano não tiver SSH, rode `composer install --no-dev --optimize-autoloader` localmente dentro de `logtrf-app/`, compacte `vendor/` em `vendor.zip`, suba pelo Gerenciador de Arquivos e extraia em `public_html/logtrf-app/`.)*

### Validação de Produção
- `https://seudominio.com.br/` → **HTTP 200** (App completo + mapa 2D + áudio)
- `https://seudominio.com.br/api/v1/health` → **HTTP 200** (`{"status":"ok","db":"connected"}`)
- `https://seudominio.com.br/logtrf-app/.env` → **HTTP 403 Forbidden** (proteção confirmada!)
- `https://seudominio.com.br/.git/config` → **HTTP 403 Forbidden** (proteção confirmada!)

### Próximas Atualizações (só `git push`!)
- Alterou PHP / rotas / seeders: `git add -A` → `git commit -m "..."` → `git push`
- Alterou React / Tailwind / áudio: `npm run build` → `git add -A` → `git commit -m "..."` → `git push`

---

## 3. Deploy no Google Cloud Platform (GCP Cloud Run — São Paulo `southamerica-east1`)

O projeto inclui `Dockerfile` multi-stage (Node 22 + Composer + PHP 8.3 Apache + OPcache JIT) e `cloudbuild.yaml`:

```bash
# 1. Criar repositório no Artifact Registry (uma única vez)
gcloud artifacts repositories create logtrf \
  --repository-format=docker \
  --location=southamerica-east1

# 2. Build + Push + Deploy automático no Cloud Run
gcloud builds submit --config cloudbuild.yaml .

# 3. Configurar segredos no Cloud Run (APP_KEY, APP_URL e Cloud SQL / MySQL)
gcloud run services update logtrf-seguranca-em-jogo \
  --region southamerica-east1 \
  --update-env-vars "APP_URL=https://SUA-URL.run.app,APP_KEY=base64:SUA_CHAVE,RUN_INITIAL_SEED=true"
```

> **Produção Enterprise no GCP:** conecte uma instância **Cloud SQL (MySQL 8)** via `--add-cloudsql-instances` + **Secret Manager** para `APP_KEY`/`DB_PASSWORD` + opcional **Memorystore (Redis)** para cache e sessões distribuídas.
