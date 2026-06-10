<?php

declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';
$cfg = config();
$base = base_url();
?><!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars((string)$cfg['app_name']) ?></title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%230f172a'/%3E%3Cpath d='M20 18h18l8 8v20H20z' fill='%232563eb'/%3E%3Cpath d='M38 18v10h10' fill='%2393c5fd'/%3E%3C/svg%3E">
  <style>
    :root{
      --bg:#f6f8fb;--card:#fff;--soft:#f8fafc;--text:#111827;--muted:#64748b;--line:#e5e7eb;
      --primary:#2563eb;--primary-dark:#1d4ed8;--dark:#0f172a;--ok:#15803d;--bad:#b91c1c;
      --shadow:0 14px 34px rgba(15,23,42,.07);--radius:18px;
    }
    *{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--text);font-family:Inter,ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif}
    a{text-decoration:none;color:inherit}button,input{font:inherit}
    .wrap{width:min(1120px,94vw);margin:0 auto;padding:22px 0 38px}
    .top{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:18px}
    .brand{display:flex;align-items:center;gap:12px}.logo{width:42px;height:42px;border-radius:14px;background:linear-gradient(135deg,#111827,#2563eb);color:white;display:grid;place-items:center;font-weight:800}
    .brand b{display:block}.brand span{display:block;color:var(--muted);font-size:13px;margin-top:2px}
    .nav{display:flex;gap:8px;flex-wrap:wrap}
    .btn{border:0;border-radius:12px;padding:11px 14px;background:var(--primary);color:white;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px}
    .btn:hover{background:var(--primary-dark)}.btn.secondary{background:white;color:var(--text);border:1px solid var(--line)}.btn.dark{background:var(--dark);color:white}.btn.danger{background:#fee2e2;color:var(--bad)}.btn.full{width:100%}
    .hero{background:var(--card);border:1px solid var(--line);border-radius:var(--radius);box-shadow:var(--shadow);padding:28px;margin-bottom:16px;display:grid;grid-template-columns:1fr auto;gap:20px;align-items:center}
    h1{font-size:clamp(30px,5vw,50px);line-height:1;margin:0 0 10px;letter-spacing:-.04em}p{margin:0;color:var(--muted);line-height:1.55}.hero-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
    .pro{background:#0f172a;color:white;border-radius:16px;padding:18px;max-width:330px}.pro p{color:#cbd5e1;font-size:14px;margin:6px 0 14px}.pro small{color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.06em}
    .alert{margin-bottom:16px;background:#fff7ed;border:1px solid #fed7aa;border-radius:16px;padding:14px;color:#92400e}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.card{background:var(--card);border:1px solid var(--line);border-radius:var(--radius);box-shadow:var(--shadow);padding:20px}
    .card-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:14px}.step{width:30px;height:30px;border-radius:10px;background:#dbeafe;color:#1d4ed8;font-weight:800;display:grid;place-items:center;flex:0 0 auto}
    h2{font-size:21px;margin:0 0 4px;letter-spacing:-.02em}.small{font-size:13px;color:var(--muted)}
    label{display:block;margin:12px 0 6px;font-size:13px;font-weight:700;color:#374151}input{width:100%;border:1px solid #cbd5e1;border-radius:12px;padding:12px 13px;background:white;color:var(--text);outline:none}input:focus{border-color:#93c5fd;box-shadow:0 0 0 4px #dbeafe}
    .input-action{display:grid;grid-template-columns:1fr auto;gap:8px}.actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:14px}
    .token-box{display:none;margin-top:14px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:14px;padding:14px}.token-box b{color:#1e40af}.token-box .input-action{margin-top:10px}
    .result-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:10px}.badge{display:inline-flex;align-items:center;border:1px solid var(--line);border-radius:999px;padding:7px 10px;font-size:13px;font-weight:700;color:#475569;background:var(--soft)}.badge.ok{background:#ecfdf5;color:var(--ok);border-color:#bbf7d0}.badge.error{background:#fef2f2;color:var(--bad);border-color:#fecaca}
    pre{margin:0;background:#0f172a;color:#e2e8f0;border-radius:14px;padding:15px;min-height:220px;max-height:390px;overflow:auto;white-space:pre-wrap;word-break:break-word;line-height:1.5}
    .files{display:grid;gap:10px}.empty{background:var(--soft);border:1px dashed #cbd5e1;border-radius:14px;padding:15px;color:var(--muted)}
    .file{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;background:var(--soft);border:1px solid var(--line);border-radius:14px;padding:13px}.file b{display:block}.file small{display:block;color:var(--muted);margin-top:3px}.file-actions{display:flex;gap:7px;flex-wrap:wrap}
    .docs{margin-top:16px;display:grid;grid-template-columns:1fr 1fr;gap:16px}.code pre{min-height:150px}
    .toast{position:fixed;right:18px;bottom:18px;max-width:420px;background:#0f172a;color:white;border-radius:14px;padding:13px 15px;box-shadow:var(--shadow);display:none}.toast.show{display:block}
    code{background:#f1f5f9;border:1px solid #e2e8f0;border-radius:7px;padding:1px 5px;color:#0f172a}
    @media(max-width:900px){.hero,.grid,.docs{grid-template-columns:1fr}.pro{max-width:none}.top{align-items:flex-start;flex-direction:column}}
    @media(max-width:560px){.input-action{grid-template-columns:1fr}.btn{width:100%}.nav .btn{width:auto}.file{flex-direction:column}}
  </style>
</head>
<body>
<div class="wrap">
  <header class="top">
    <div class="brand">
      <div class="logo">S</div>
      <div>
        <b><?= htmlspecialchars((string)$cfg['app_name']) ?></b>
        <span>Community Edition · Self-hosted</span>
      </div>
    </div>
    <nav class="nav">
      <a class="btn secondary" href="/docs">Docs</a>
      <a class="btn secondary" href="/health" target="_blank" rel="noopener">Health</a>
      <a class="btn secondary" href="/about" target="_blank" rel="noopener">About</a>
    </nav>
  </header>

  <section class="hero">
    <div>
      <h1>API simples para armazenar arquivos.</h1>
      <p>Crie um bucket, copie o token e teste upload, listagem e exclusão direto nesta tela.</p>
      <div class="hero-actions">
        <a class="btn" href="#create">Começar</a>
        <a class="btn secondary" href="/docs">Ver documentação</a>
      </div>
    </div>

    <?php if (!empty($cfg['pro_link_enabled'])): ?>
    <aside class="pro">
      <small>Versão gerenciada</small>
      <h2 style="color:white;margin-top:8px"><?= htmlspecialchars((string)($cfg['pro_name'] ?? 'Notreve Storage')) ?></h2>
      <p>Painel, quota, projetos lógicos, URLs assinadas e suporte técnico.</p>
      <a class="btn" href="<?= htmlspecialchars((string)($cfg['pro_url'] ?? 'https://storage.notreve.com.br')) ?>" target="_blank" rel="noopener">Conhecer PRO</a>
    </aside>
    <?php endif; ?>
  </section>

  <?php if (!master_token_configured()): ?>
  <div class="alert">
    Configure <code>APP_MASTER_TOKEN</code> no <code>.env</code> antes de usar em produção.
  </div>
  <?php endif; ?>

  <section class="grid">
    <div class="card" id="create">
      <div class="card-head">
        <div>
          <h2>Criar bucket</h2>
          <p class="small">Use o token master do <code>.env</code>.</p>
        </div>
        <div class="step">1</div>
      </div>

      <label for="masterToken">Master token</label>
      <div class="input-action">
        <input id="masterToken" type="password" placeholder="APP_MASTER_TOKEN" autocomplete="off">
        <button class="btn secondary" type="button" onclick="toggleInput('masterToken')">Mostrar</button>
      </div>

      <label for="bucketName">Nome do bucket</label>
      <input id="bucketName" type="text" value="meu-bucket" autocomplete="off">

      <label for="permissions">Permissões</label>
      <input id="permissions" type="text" value="upload,list,read,delete" autocomplete="off">

      <div class="actions">
        <button class="btn" type="button" onclick="createBucket()">Criar bucket</button>
        <button class="btn secondary" type="button" onclick="listBuckets()">Listar buckets</button>
      </div>

      <div id="createdTokenBox" class="token-box">
        <b>Token do bucket</b>
        <div class="input-action">
          <input id="createdToken" type="text" readonly>
          <button class="btn secondary" type="button" onclick="copyCreatedToken()">Copiar</button>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-head">
        <div>
          <h2>Testar arquivos</h2>
          <p class="small">Use o token gerado para o bucket.</p>
        </div>
        <div class="step">2</div>
      </div>

      <label for="bucketToken">Token do bucket</label>
      <div class="input-action">
        <input id="bucketToken" type="password" placeholder="ssa_live_..." autocomplete="off">
        <button class="btn secondary" type="button" onclick="toggleInput('bucketToken')">Mostrar</button>
      </div>

      <label for="activeBucket">Bucket</label>
      <input id="activeBucket" type="text" value="meu-bucket" autocomplete="off">

      <label for="folder">Pasta</label>
      <input id="folder" type="text" value="default" autocomplete="off">

      <label for="file">Arquivo</label>
      <input id="file" type="file">

      <div class="actions">
        <button class="btn" type="button" onclick="uploadFile()">Enviar</button>
        <button class="btn secondary" type="button" onclick="listFiles()">Listar</button>
      </div>
    </div>
  </section>

  <section class="grid" style="margin-top:16px">
    <div class="card">
      <div class="result-head">
        <h2>Resultado</h2>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <span id="statusBadge" class="badge">Aguardando</span>
          <button class="btn secondary" type="button" onclick="copyOutput()">Copiar</button>
        </div>
      </div>
      <pre id="output">Pronto para testar.</pre>
    </div>

    <div class="card">
      <div class="result-head">
        <h2>Arquivos</h2>
        <button class="btn secondary" type="button" onclick="listFiles()">Atualizar</button>
      </div>
      <div id="files" class="files">
        <div class="empty">Nenhum arquivo listado ainda.</div>
      </div>
    </div>
  </section>

  <section class="docs">
    <div class="card">
      <h2>Documentação</h2>
      <p>Rotas, autenticação, exemplos cURL e configuração.</p>
      <div class="actions">
        <a class="btn" href="/docs">Abrir documentação</a>
      </div>
    </div>

    <div class="card code">
      <div class="result-head">
        <h2>Exemplo cURL</h2>
        <button class="btn secondary" type="button" onclick="copyCurl()">Copiar</button>
      </div>
      <pre id="curlExample">curl -X POST <?= htmlspecialchars($base) ?>/buckets \
  -H "Authorization: Bearer SEU_MASTER_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"cliente-a","permissions":["upload","list","read","delete"]}'</pre>
    </div>
  </section>
</div>

<div id="toast" class="toast"></div>

<script>
const out = document.getElementById('output');
const filesEl = document.getElementById('files');
const toast = document.getElementById('toast');
const statusBadge = document.getElementById('statusBadge');

function showToast(message){
  toast.textContent = message;
  toast.classList.add('show');
  clearTimeout(showToast.timer);
  showToast.timer = setTimeout(() => toast.classList.remove('show'), 3200);
}

function toggleInput(id){
  const el = document.getElementById(id);
  el.type = el.type === 'password' ? 'text' : 'password';
}

function required(id, label){
  const value = document.getElementById(id).value.trim();
  if(!value){
    setOutput('Informe ' + label + '.');
    showToast('Informe ' + label + '.');
    return '';
  }
  return value;
}

function tokenHeaders(token){
  return {
    'Authorization': 'Bearer ' + token,
    'X-API-Token': token
  };
}

async function readResponse(res){
  const text = await res.text();
  let data = text;
  try { data = JSON.parse(text); } catch (e) {}
  return { status: res.status, ok: res.ok, data };
}

function setOutput(data, status = null, ok = null){
  out.textContent = typeof data === 'string' ? data : JSON.stringify(data, null, 2);
  if(status !== null){
    statusBadge.textContent = 'HTTP ' + status;
    statusBadge.className = 'badge ' + (ok ? 'ok' : 'error');
  }
}

function formatBytes(bytes){
  const value = Number(bytes || 0);
  if(value < 1024) return value + ' B';
  const units = ['KB','MB','GB','TB'];
  let size = value / 1024;
  let unit = 0;
  while(size >= 1024 && unit < units.length - 1){ size /= 1024; unit++; }
  return size.toFixed(size >= 100 ? 0 : size >= 10 ? 1 : 2) + ' ' + units[unit];
}

async function apiFetch(url, options = {}){
  const response = await fetch(url, options);
  return readResponse(response);
}

async function createBucket(){
  const token = required('masterToken', 'o token master'); if(!token) return;
  const name = required('bucketName', 'o nome do bucket'); if(!name) return;
  const permissions = document.getElementById('permissions').value.split(',').map(v => v.trim()).filter(Boolean);

  const res = await apiFetch('/buckets', {
    method: 'POST',
    headers: { ...tokenHeaders(token), 'Content-Type': 'application/json' },
    body: JSON.stringify({ name, permissions })
  });

  setOutput(res.data, res.status, res.ok);

  if(res.data && res.data.data && res.data.data.token){
    const generatedToken = res.data.data.token;
    const bucket = res.data.data.bucket || name;
    document.getElementById('bucketToken').value = generatedToken;
    document.getElementById('createdToken').value = generatedToken;
    document.getElementById('createdTokenBox').style.display = 'block';
    document.getElementById('activeBucket').value = bucket;
    showToast('Bucket criado. Token aplicado no teste.');
  }
}

async function listBuckets(){
  const token = required('masterToken', 'o token master'); if(!token) return;
  const res = await apiFetch('/buckets', { headers: tokenHeaders(token) });
  setOutput(res.data, res.status, res.ok);
}

async function uploadFile(){
  const token = required('bucketToken', 'o token do bucket'); if(!token) return;
  const bucket = document.getElementById('activeBucket').value.trim();
  const folder = document.getElementById('folder').value.trim() || 'default';
  const file = document.getElementById('file').files[0];

  if(!file){
    setOutput('Selecione um arquivo antes de enviar.');
    showToast('Selecione um arquivo.');
    return;
  }

  const formData = new FormData();
  formData.append('file', file);
  formData.append('path', folder);
  if(bucket){ formData.append('bucket', bucket); }

  const res = await apiFetch('/upload', { method:'POST', headers: tokenHeaders(token), body: formData });
  setOutput(res.data, res.status, res.ok);
  if(res.ok){ showToast('Upload concluído.'); }
  await listFiles(false);
}

async function listFiles(showValidation = true){
  const token = showValidation ? required('bucketToken', 'o token do bucket') : document.getElementById('bucketToken').value.trim();
  if(!token) return;

  const bucket = document.getElementById('activeBucket').value.trim();
  const folder = document.getElementById('folder').value.trim() || 'default';
  const query = new URLSearchParams({ path: folder });
  if(bucket){ query.set('bucket', bucket); }

  const res = await apiFetch('/files?' + query.toString(), { headers: tokenHeaders(token) });
  setOutput(res.data, res.status, res.ok);

  filesEl.innerHTML = '';
  const items = Array.isArray(res.data && res.data.items) ? res.data.items : [];
  if(items.length === 0){
    filesEl.innerHTML = '<div class="empty">Nenhum arquivo encontrado.</div>';
    return;
  }

  items.forEach(item => {
    const filename = String(item.filename || 'arquivo');
    const row = document.createElement('div');
    row.className = 'file';
    row.innerHTML = `
      <div>
        <b>${escapeHtml(filename)}</b>
        <small>${formatBytes(item.size)} · ${escapeHtml(item.mime || 'application/octet-stream')}</small>
      </div>
      <div class="file-actions">
        <a class="btn secondary" href="${escapeAttribute(item.url || '#')}" target="_blank" rel="noopener">Abrir</a>
        <button class="btn danger" type="button">Excluir</button>
      </div>
    `;
    row.querySelector('button').addEventListener('click', () => deleteFile(filename));
    filesEl.appendChild(row);
  });
}

async function deleteFile(filename){
  const token = required('bucketToken', 'o token do bucket'); if(!token) return;
  const bucket = document.getElementById('activeBucket').value.trim();
  const folder = document.getElementById('folder').value.trim() || 'default';
  const query = new URLSearchParams({ path: folder });
  if(bucket){ query.set('bucket', bucket); }

  const res = await apiFetch('/files/' + encodeURIComponent(filename) + '?' + query.toString(), {
    method:'DELETE',
    headers: tokenHeaders(token)
  });

  setOutput(res.data, res.status, res.ok);
  if(res.ok){ showToast('Arquivo excluído.'); }
  await listFiles(false);
}

function copyCreatedToken(){
  const value = document.getElementById('createdToken').value || document.getElementById('bucketToken').value || '';
  if(!value){ showToast('Nenhum token gerado ainda.'); return; }
  navigator.clipboard.writeText(value).then(() => showToast('Token copiado.'));
}

function copyOutput(){
  navigator.clipboard.writeText(out.textContent || '').then(() => showToast('Resultado copiado.'));
}

function copyCurl(){
  navigator.clipboard.writeText(document.getElementById('curlExample').textContent || '').then(() => showToast('Exemplo cURL copiado.'));
}

function escapeHtml(value){
  return String(value).replace(/[&<>"']/g, chr => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;' }[chr]));
}

function escapeAttribute(value){
  return String(value).replace(/"/g, '&quot;');
}
</script>
</body>
</html>
