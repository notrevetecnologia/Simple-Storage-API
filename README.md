# Simple Storage API

API simples de armazenamento de arquivos, **self-hosted**, com Docker, token master, buckets, tokens por bucket, página web para teste rápido e documentação local em `/docs`.

[English version](./README.en.md)

---

## O que é

O **Simple Storage API** é uma versão Community/Self-hosted para quem precisa de uma API básica para:

- criar buckets;
- gerar tokens por bucket;
- enviar arquivos via API;
- listar arquivos;
- excluir arquivos;
- testar tudo pelo navegador;
- consultar rotas e exemplos em `/docs`;
- rodar localmente ou em VPS com Docker.

O projeto foi pensado para ser simples, portátil e fácil de subir.

A aplicação detecta automaticamente o domínio onde está instalada, então não é necessário configurar `APP_URL`. A pasta local `./storage` é criada automaticamente para guardar arquivos e dados dos buckets.

---

## Community e versão PRO

Esta é a versão **Community/Self-hosted**.

Para empresas que precisam de uma solução online gerenciada, com painel para clientes, projetos lógicos, quota por cliente, URLs assinadas, suporte técnico e capacidade profissional, conheça a versão oficial:

**Notreve Storage**  
https://storage.notreve.com.br

### Community Edition

- Self-hosted
- Armazenamento em disco local na pasta `./storage`
- Token master no `.env`
- Buckets locais
- Tokens por bucket
- Upload, listagem e exclusão
- Página web para teste rápido
- Documentação local em `/docs`
- Banner opcional da versão PRO controlado pelo `.env`
- Docker e Docker Compose

### Notreve Storage PRO

- Plataforma online gerenciada
- Painel para clientes
- Projetos lógicos
- Quota por cliente
- URLs assinadas
- API versionada
- Suporte técnico
- Planos com buckets de até 50 TB

### Banner da versão PRO

Por padrão, a página inicial e a documentação exibem um bloco discreto indicando a versão PRO oficial. Isso pode ser desligado pelo `.env`:

```env
APP_PRO_LINK_ENABLED=false
```

Também é possível alterar o nome e a URL:

```env
APP_PRO_NAME="Notreve Storage"
APP_PRO_URL=https://storage.notreve.com.br
```

---

## Instalação com Docker

Clone o repositório e crie o arquivo `.env`:

```bash
git clone https://github.com/SEU_USUARIO/simple-storage-api.git
cd simple-storage-api
cp .env.example .env
```

Edite o `.env` e altere o token master:

```env
APP_MASTER_TOKEN=troque-por-um-token-forte
```

Sugestão para gerar um token forte:

```bash
openssl rand -hex 32
```

Suba o projeto:

```bash
docker compose up -d --build
```

Acesse:

```txt
http://localhost:8080
```

A página inicial permite criar buckets, testar upload, listar arquivos e excluir arquivos pelo navegador. A documentação local fica em `http://localhost:8080/docs`.

---

## Como funciona a autenticação

A API usa dois tipos de token.

### Token master

Fica no `.env`:

```env
APP_MASTER_TOKEN=troque-por-um-token-forte
```

Ele pode:

- criar buckets;
- listar buckets;
- excluir buckets;
- criar tokens para buckets;
- revogar tokens;
- acessar arquivos de qualquer bucket, informando o parâmetro `bucket`.

### Token do bucket

É gerado pela API quando você cria um bucket ou cria um novo token para um bucket.

Ele pode:

- acessar somente o bucket dele;
- executar somente as permissões definidas;
- fazer upload, listagem, leitura e/ou exclusão conforme configurado.

O token do bucket é exibido **uma única vez**. A API salva apenas o hash do token.

---

## Criar bucket

```bash
curl -X POST http://localhost:8080/buckets \
  -H "Authorization: Bearer SEU_MASTER_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "cliente-a",
    "permissions": ["upload", "list", "read", "delete"]
  }'
```

Resposta:

```json
{
  "status": "ok",
  "message": "Bucket created successfully. Save this token now; it will not be shown again.",
  "data": {
    "bucket": "cliente-a",
    "token_id": "tok_xxxxxxxxxxxxxxxx",
    "token": "ssa_live_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
    "permissions": ["upload", "list", "read", "delete"]
  }
}
```

Guarde o `token`. Ele será usado para enviar, listar e excluir arquivos daquele bucket.

---

## Enviar arquivo

Com token do bucket:

```bash
curl -X POST http://localhost:8080/upload \
  -H "Authorization: Bearer TOKEN_DO_BUCKET" \
  -F "file=@arquivo.pdf" \
  -F "path=default"
```

Com token master:

```bash
curl -X POST http://localhost:8080/upload \
  -H "Authorization: Bearer SEU_MASTER_TOKEN" \
  -F "bucket=cliente-a" \
  -F "file=@arquivo.pdf" \
  -F "path=default"
```

---

## Listar arquivos

Com token do bucket:

```bash
curl http://localhost:8080/files?path=default \
  -H "Authorization: Bearer TOKEN_DO_BUCKET"
```

Com token master:

```bash
curl "http://localhost:8080/files?bucket=cliente-a&path=default" \
  -H "Authorization: Bearer SEU_MASTER_TOKEN"
```

---

## Excluir arquivo

```bash
curl -X DELETE "http://localhost:8080/files/arquivo.pdf?path=default" \
  -H "Authorization: Bearer TOKEN_DO_BUCKET"
```

## Rotas principais

```txt
GET    /
GET    /health
GET    /docs
GET    /about
GET    /pro

POST   /buckets
GET    /buckets
GET    /buckets/{bucket}
DELETE /buckets/{bucket}

POST   /buckets/{bucket}/tokens
GET    /buckets/{bucket}/tokens
DELETE /buckets/{bucket}/tokens/{token_id}

POST   /upload
GET    /files
GET    /files/{filename}
DELETE /files/{filename}
```

---

## Uploads e tipos de arquivo

Por padrão, a API aceita qualquer tipo de arquivo, respeitando o limite global definido em `UPLOAD_MAX_SIZE`.

Por segurança, algumas extensões perigosas são bloqueadas por padrão.

```env
UPLOAD_MAX_SIZE=104857600
UPLOAD_ALLOWED_EXTENSIONS=
UPLOAD_BLOCKED_EXTENSIONS=php,phtml,phar,htaccess,exe,sh,bash,bat,cmd,com,scr,msi,dll,so,jar
UPLOAD_ALLOWED_MIME_TYPES=
UPLOAD_BLOCKED_MIME_TYPES=text/x-php,application/x-httpd-php,application/x-msdownload,application/x-msdos-program
```

Se `UPLOAD_ALLOWED_EXTENSIONS` e `UPLOAD_ALLOWED_MIME_TYPES` estiverem vazios, a API aceita todos os tipos, exceto os bloqueados.

---

## Armazenamento

Por padrão, o Docker salva os dados em:

```txt
./storage
```

Estrutura:

```txt
storage/
  data/
    buckets.json
  files/
    cliente-a/
      default/
        arquivo.pdf
```

O arquivo `buckets.json` salva os buckets e os hashes dos tokens. Tokens reais não são salvos em texto puro.

---

## Segurança para contribuidores e forks

Nunca envie tokens reais, senhas, credenciais, nomes de clientes, arquivos privados ou dados internos para o repositório.

Antes de abrir um Pull Request, publicar um fork ou distribuir uma versão modificada, execute uma verificação simples:

```bash
grep -RInE "token|secret|password|senha|bearer|api_key" . \
  --exclude-dir=.git \
  --exclude=README.md \
  --exclude=README.en.md
```

Esse comando não substitui uma revisão manual, mas ajuda a encontrar possíveis dados sensíveis antes da publicação.

---

## Créditos

Projeto originalmente desenvolvido por **NOTREVE TECNOLOGIA LTDA**.

- Vila Velha, Espírito Santo, Brasil
- CNPJ: 51.648.031/0001-94
- Versão oficial gerenciada: https://storage.notreve.com.br

---

## Licença

Consulte o arquivo [LICENSE](./LICENSE).
