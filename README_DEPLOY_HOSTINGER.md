# Deploy na Hostinger Compartilhada (GitHub + ZIP) — Flow Up • CNI

Este projeto já foi reestruturado no padrão seguro para a **Hostinger**, onde a **raiz do repositório é exatamente a pasta `public_html/`** (eliminando o erro clássico de `public_html/public_html/` ao usar deploy automático pelo GitHub).

---

## Estrutura pronta para `public_html/`

```text
public_html/                 <-- Raiz do repositório GitHub
├── index.php                <-- Carrega o Laravel de ./sistema e fixa publicPath na raiz
├── .htaccess                <-- Camada 1 de segurança (bloqueia sistema/, .git, .env; mantém .well-known p/ SSL)
├── build/                   <-- CSS e JS compilados pelo Vite (versionados no Git)
├── images/                  <-- logo-cni.png e hero-classroom.jpg
├── favicon.ico
└── sistema/                 <-- Aplicação Laravel protegida
    ├── .htaccess            <-- Camada 2 de segurança (Require all denied)
    ├── .env.hostinger       <-- Modelo de produção (renomear para .env no servidor)
    ├── app/, config/, database/, resources/, routes/, storage/ ...
    └── vendor/              <-- Ignorado no Git (vai no ZIP de 1ª vez ou via Composer SSH)
```

---

## Opção A — Subir pelo GitHub (Deploy Automático na Hostinger) [Recomendado]

### Passo 1 — Enviar o projeto para o GitHub (no seu PC)
No terminal dentro desta pasta:
```powershell
git init
git branch -M main
git add -A
git commit -m "Deploy inicial Flow Up CNI estruturado para public_html Hostinger"
git remote add origin https://github.com/SEU-USUARIO/SEU-REPOSITORIO.git
git push -u origin main
```
> O `.gitignore` já protege `sistema/.env`, `sistema/vendor/`, `node_modules/` e os arquivos `.zip`. A pasta `build/` **vai junto no Git** para não precisar de Node.js na Hostinger.

### Passo 2 — Configurar Versão do PHP na Hostinger (hPanel)
1. Acesse o **hPanel** → **Avançado** → **Configuração de PHP**.
2. Selecione **PHP 8.3** ou **PHP 8.4** (obrigatório: Laravel 13 exige `PHP >= 8.3`).
3. Em **Extensões PHP**, garanta que `pdo_sqlite`, `sqlite3`, `pdo_mysql`, `fileinfo`, `mbstring`, `openssl` e `zip` estão marcados.

### Passo 3 — Conectar o GitHub direto no `public_html`
1. Antes do 1º pull, abra **Arquivos → Gerenciador de Arquivos → `public_html/`** e **apague** qualquer `default.php` ou `.htaccess` antigo criado manualmente (para não dar conflito com o `.htaccess` do Git).
2. No hPanel, vá em **Avançado → Git**.
3. Preencha:
   - **Endereço do repositório:** URL do seu repositório GitHub
   - **Branch:** `main`
   - **Diretório de instalação:** deixe em **branco** (isso instala direto em `public_html/` — NÃO digite `public_html` para não duplicar!).
4. Clique em **Criar** e depois em **Implantar** (e ative **Implantação Automática** copiando o Webhook para o GitHub se desejar push automático).

### Passo 4 — Subir o ZIP único de 1ª vez (`hostinger-primeira-vez-github.zip`)
Como o GitHub não guarda `vendor/`, `.env` nem o banco já preenchido, faça isso **uma única vez**:
1. Abra o **Gerenciador de Arquivos** da Hostinger e entre em **`public_html/`**.
2. Clique em **Upload → Arquivo** e envie **`hostinger-primeira-vez-github.zip`**.
3. Clique com o botão direito no ZIP → **Extrair** → informe `.` (ponto, ou seja, extrair na raiz de `public_html/`).
4. Apague o arquivo `.zip` depois de extrair.
5. Entre em `public_html/sistema/`:
   - Renomeie `.env.hostinger` para **`.env`**
   - Edite `.env` e troque `APP_URL=https://SEU-DOMINIO.com.br` pelo seu domínio real (com `https://`).
6. Confira permissões (755 para pastas, 644 para arquivos) em:
   - `public_html/sistema/storage/` (e subpastas)
   - `public_html/sistema/bootstrap/cache/`
   - `public_html/sistema/database/` (e `database.sqlite` com 664/644 gravável).

> **Pronto!** A partir de agora o site já abre com o Prof. Victor Breno, os 3 cursos (126 aulas) e os 3 PDFs reais. Nas próximas atualizações, basta rodar no seu PC:
> - Só PHP/Blade: `git add -A` → `git commit -m "..."` → `git push`
> - Alterou CSS/JS: `npm run build` → `git add -A` → `git commit -m "..."` → `git push`

---

## Opção B — Subir Tudo Direto por ZIP (sem GitHub)
1. Limpe a pasta `public_html/` no Gerenciador de Arquivos da Hostinger.
2. Envie **`flowup-cni-hostinger-completo.zip`** para dentro de `public_html/`.
3. Extraia na raiz de `public_html/` e apague o `.zip`.
4. Em `public_html/sistema/`, renomeie `.env.hostinger` para **`.env`** e ajuste `APP_URL=https://SEU-DOMINIO.com.br`.
5. Defina **PHP 8.3 ou 8.4** em *Avançado → Configuração de PHP*.

---

## Verificação Pós-Deploy (Segurança e Funcionamento)
1. Acesse `https://SEU-DOMINIO.com.br/` → deve abrir **HTTP 200** com logo CNI, CSS e os 3 cursos.
2. Teste a proteção abrindo `https://SEU-DOMINIO.com.br/sistema/.env` e `https://SEU-DOMINIO.com.br/.git/config` → ambos devem retornar **403 Forbidden**.
3. Faça login em `/entrar`:
   - **Admin:** `admin@flowupcni.com.br` / `admin123`
   - **Prof. Victor Breno:** `victor.breno@flowupcni.com.br` / `prof123`
   - **Aluno:** `lucas.aluno@flowupcni.com.br` / `aluno123`
   - **Pai / Responsável:** `roberto.pai@flowupcni.com.br` / `pais123`

*(Importante: após entrar em produção, altere as senhas de demonstração ou cadastre novos usuários reais no painel Admin.)*
