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
      --bg:#f3f6fb;--surface:#ffffff;--surface-soft:#f8fafc;--line:#e2e8f0;--line-strong:#cbd5e1;--text:#0f172a;--muted:#475569;
      --primary:#1d4ed8;--primary-soft:#dbeafe;--primary-dark:#0b3aa4;--accent:#0f172a;--success:#15803d;--danger:#b91c1c;--warning:#92400e;
      --shadow:0 18px 40px rgba(15,23,42,.08);--radius:20px;--radius-sm:14px;
    }
    *{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;font-family:Inter,ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:linear-gradient(180deg,#f8fbff 0%,#f3f6fb 45%,#eef2f7 100%);color:var(--text)}
    a{text-decoration:none;color:inherit}button,input,textarea{font:inherit}
    .shell{width:min(1200px,94vw);margin:0 auto;padding:26px 0 42px}
    .topbar{display:flex;justify-content:space-between;align-items:center;gap:18px;margin-bottom:22px}
    .brand{display:flex;align-items:center;gap:14px}.logo{width:48px;height:48px;border-radius:16px;background:linear-gradient(135deg,#0f172a,#2563eb);display:grid;place-items:center;color:#fff;font-weight:800;box-shadow:0 12px 28px rgba(37,99,235,.22)}
    .brand-title{font-size:18px;font-weight:800}.brand-subtitle{color:var(--muted);font-size:13px;margin-top:3px}
    .nav{display:flex;gap:10px;flex-wrap:wrap}
    .btn{appearance:none;border:1px solid transparent;border-radius:999px;padding:11px 16px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:.18s ease;background:var(--primary);color:#fff;box-shadow:0 8px 20px rgba(29,78,216,.18)}
    .btn:hover{transform:translateY(-1px)} .btn.secondary{background:#fff;color:var(--text);border-color:var(--line);box-shadow:none} .btn.ghost{background:transparent;color:var(--text);border-color:var(--line)} .btn.pro{background:#0f172a;color:#fff}
    .hero{display:grid;grid-template-columns:1.2fr .8fr;gap:20px;margin-bottom:20px}
    .card{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);box-shadow:var(--shadow)}
    .hero-main{padding:34px 34px 30px}.hero-side{padding:24px;display:grid;gap:14px}.eyebrow{display:inline-flex;align-items:center;gap:8px;border-radius:999px;background:var(--primary-soft);color:var(--primary-dark);padding:8px 12px;font-size:12px;font-weight:800}.eyebrow-dot{width:8px;height:8px;border-radius:50%;background:var(--success)}
    h1{margin:18px 0 14px;font-size:clamp(34px,6vw,60px);line-height:.98;letter-spacing:-.05em}h2{margin:0 0 8px;font-size:24px;letter-spacing:-.03em}h3{margin:0 0 8px;font-size:17px}p{margin:0;color:var(--muted);line-height:1.68}
    .hero-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:22px}
    .stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:22px}.stat{padding:16px;border:1px solid var(--line);border-radius:18px;background:var(--surface-soft)}.stat strong{display:block;font-size:15px;margin-bottom:6px}.stat span{color:var(--muted);font-size:13px;line-height:1.45}
    .notice,.pro-banner{padding:18px;border-radius:18px;border:1px solid var(--line)}.notice{background:#fff7ed;border-color:#fed7aa}.notice strong{color:var(--warning)}.pro-banner{background:linear-gradient(180deg,#0f172a 0%,#16213e 100%);border-color:#1e293b;color:#fff}.pro-banner p{color:#cbd5e1}.pro-banner .mini{font-size:12px;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.08em}
    .mini-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}.mini-card{border:1px solid var(--line);background:var(--surface-soft);border-radius:16px;padding:14px}.mini-card strong{display:block;font-size:14px;margin-bottom:4px}.mini-card span{font-size:13px;color:var(--muted);line-height:1.45}
    .grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}.section-card{padding:24px}.section-head{display:flex;justify-content:space-between;gap:14px;align-items:flex-start;margin-bottom:8px}.section-kicker{font-size:12px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#64748b}
    label{display:block;margin:14px 0 8px;font-size:13px;font-weight:700;color:#334155}
    input[type=text],input[type=password],input[type=file],textarea{width:100%;border:1px solid var(--line-strong);border-radius:14px;background:#fff;color:var(--text);padding:12px 14px;outline:none;transition:.16s ease}
    input:focus,textarea:focus{border-color:#93c5fd;box-shadow:0 0 0 4px rgba(147,197,253,.28)}
    .field-action{display:grid;grid-template-columns:1fr auto;gap:10px;align-items:end}.field-action .btn{border-radius:14px}
    .actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}.helper{font-size:13px;color:var(--muted);line-height:1.6;margin-top:12px}.helper code,.copy-inline{background:var(--surface-soft);border:1px solid var(--line);border-radius:9px;padding:2px 6px;color:var(--accent)}
    .status{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px}.pill{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:999px;background:var(--surface-soft);border:1px solid var(--line);font-size:12px;font-weight:700;color:#334155}
    .result-toolbar{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:10px}.status-badge{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:999px;background:var(--surface-soft);border:1px solid var(--line);font-size:13px;font-weight:700;color:#334155}.status-badge.ok{background:#ecfdf3;border-color:#bbf7d0;color:var(--success)}.status-badge.error{background:#fef2f2;border-color:#fecaca;color:var(--danger)}
    pre{margin:0;white-space:pre-wrap;word-break:break-word;background:#0f172a;color:#e2e8f0;border-radius:18px;padding:18px;min-height:220px;max-height:420px;overflow:auto;border:1px solid #1e293b;line-height:1.55}
    .files-wrap{display:grid;gap:12px}.file-item{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;padding:16px;border:1px solid var(--line);border-radius:18px;background:var(--surface-soft)}.file-item strong{display:block;font-size:15px;margin-bottom:4px}.file-item small{display:block;color:var(--muted);line-height:1.45}.file-actions{display:flex;gap:8px;flex-wrap:wrap}.empty{padding:18px;border:1px dashed var(--line-strong);border-radius:18px;background:var(--surface-soft);color:var(--muted)}
    .docs-card{display:grid;grid-template-columns:1.1fr .9fr;gap:18px;align-items:stretch}.code-card pre{min-height:140px}.footer-note{margin-top:18px;color:#64748b;font-size:13px;line-height:1.6}
    .toast{position:fixed;right:18px;bottom:18px;z-index:40;max-width:440px;padding:14px 16px;background:#0f172a;color:#fff;border-radius:16px;box-shadow:0 20px 50px rgba(15,23,42,.28);display:none}.toast.show{display:block}
    @media(max-width:980px){.hero,.grid,.docs-card,.stats{grid-template-columns:1fr}.hero-main{padding:28px}.hero-side{padding:20px}.topbar{flex-direction:column;align-items:flex-start}}
    @media(max-width:620px){.shell{width:min(94vw,1200px)}.field-action{grid-template-columns:1fr}.btn{width:100%}.nav{width:100%}.nav .btn{width:auto}.actions .btn{width:100%}.file-item{flex-direction:column}}
  </style>
</head>
<body>
<div class="shell">
  <header class="topbar">
    <div class="brand">
      <div class="logo">S</div>
      <div>
        <div class="brand-title"><?= htmlspecialchars((string)$cfg['app_name']) ?></div>
        <div class="brand-subtitle">Community Edition · Self-hosted</div>
      </div>
    </div>
    <nav class="nav">
      <a class="btn secondary" href="/docs">Docs</a>
      <a class="btn secondary" href="/health" target="_blank" rel="noopener">Health</a>
      <a class="btn secondary" href="/about" target="_blank" rel="noopener">About</a>
      <?php if (!empty($cfg['pro_link_enabled'])): ?><a class="btn pro" href="<?= htmlspecialchars((string)($cfg['pro_url'] ?? 'https://storage.notreve.com.br')) ?>" target="_blank" rel="noopener">Versão PRO</a><?php endif; ?>
    </nav>
  </header>

  <section class="hero">
    <div class="card hero-main">
      <span class="eyebrow"><span class="eyebrow-dot"></span> API pronta para uso local ou em VPS</span>
      <h1>Upload, gestão e teste de arquivos em uma interface direta.</h1>
      <p>Crie buckets, gere tokens por bucket e valide upload, listagem e exclusão direto pelo navegador. A aplicação detecta automaticamente o domínio onde está instalada, sem exigir <code>APP_URL</code>.</p>
      <div class="hero-actions">
        <a class="btn" href="#bucket-card">Criar bucket</a>
        <a class="btn secondary" href="/docs">Ver documentação</a>
      </div>
      <div class="stats">
        <div class="stat"><strong>Master token</strong><span>Controle total da instalação e criação de buckets.</span></div>
        <div class="stat"><strong>Tokens por bucket</strong><span>Acesso isolado por bucket com permissões próprias.</span></div>
        <div class="stat"><strong>Docker ready</strong><span>Pronto para Docker, EasyPanel e servidores próprios.</span></div>
      </div>
    </div>
    <aside class="card hero-side">
      <?php if (!master_token_configured()): ?>
      <div class="notice">
        <strong>Configure o token master antes de usar em produção</strong>
        <p>Defina <code>APP_MASTER_TOKEN</code> no arquivo <code>.env</code>. Sem isso, a criação e a gestão de buckets não ficam protegidas.</p>
      </div>
      <?php endif; ?>

      <?php if (!empty($cfg['pro_link_enabled'])): ?>
      <div class="pro-banner">
        <div class="mini">Versão gerenciada disponível</div>
        <h3 style="margin-top:10px;color:#fff"><?= htmlspecialchars((string)($cfg['pro_name'] ?? 'Notreve Storage')) ?></h3>
        <p>Painel para clientes, quota, projetos lógicos, URLs assinadas, suporte técnico e infraestrutura gerenciada para ambientes profissionais.</p>
        <div class="actions"><a class="btn" href="<?= htmlspecialchars((string)($cfg['pro_url'] ?? 'https://storage.notreve.com.br')) ?>" target="_blank" rel="noopener">Conhecer solução oficial</a></div>
      </div>
      <?php endif; ?>

      <div class="mini-grid">
        <div class="mini-card"><strong>Rotas principais</strong><span>/buckets, /upload, /files, /docs e endpoints auxiliares.</span></div>
        <div class="mini-card"><strong>Compatível com proxy</strong><span>Interface usa Authorization e X-API-Token para facilitar testes.</span></div>
      </div>
    </aside>
  </section>

  <section class="grid">
    <div class="card section-card" id="bucket-card">
      <div class="section-head">
        <div>
          <div class="section-kicker">Etapa 1</div>
          <h2>Criar e listar buckets</h2>
          <p>Use o token master para criar buckets e receber um token próprio para cada um.</p>
        </div>
      </div>

      <label for="masterToken">Master token</label>
      <div class="field-action">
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

      <div class="helper">Se o retorno for <code>401</code>, confira se o valor digitado é exatamente o mesmo de <code>APP_MASTER_TOKEN</code> no <code>.env</code>.</div>
      <div class="status">
        <span class="pill">Token master obrigatório</span>
        <span class="pill">Token do bucket exibido uma única vez</span>
      </div>
    </div>

    <div class="card section-card">
      <div class="section-head">
        <div>
          <div class="section-kicker">Etapa 2</div>
          <h2>Testar arquivos</h2>
          <p>Use o token do bucket para enviar, listar e excluir arquivos no bucket correspondente.</p>
        </div>
      </div>

      <label for="bucketToken">Token do bucket</label>
      <div class="field-action">
        <input id="bucketToken" type="password" placeholder="ssa_live_..." autocomplete="off">
        <button class="btn secondary" type="button" onclick="toggleInput('bucketToken')">Mostrar</button>
      </div>

      <label for="folder">Pasta / caminho</label>
      <input id="folder" type="text" value="default" autocomplete="off">

      <label for="file">Arquivo</label>
      <input id="file" type="file">

      <div class="actions">
        <button class="btn" type="button" onclick="uploadFile()">Enviar arquivo</button>
        <button class="btn secondary" type="button" onclick="listFiles()">Listar arquivos</button>
      </div>

      <div class="helper">A interface envia os headers <span class="copy-inline">Authorization: Bearer</span> e <span class="copy-inline">X-API-Token</span> para reduzir problemas com proxy reverso.</div>
      <div class="status">
        <span class="pill">Bucket isolado por token</span>
        <span class="pill">Suporte a upload, leitura, listagem e exclusão</span>
      </div>
    </div>
  </section>

  <section class="grid" style="margin-top:20px">
    <div class="card section-card">
      <div class="result-toolbar">
        <div>
          <div class="section-kicker">Resposta da API</div>
          <h2 style="font-size:22px;margin-top:2px">Resultado</h2>
        </div>
        <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
          <span id="statusBadge" class="status-badge">Aguardando teste</span>
          <button class="btn secondary" type="button" onclick="copyOutput()">Copiar</button>
        </div>
      </div>
      <pre id="output">Pronto para testar.</pre>
    </div>

    <div class="card section-card">
      <div class="section-head">
        <div>
          <div class="section-kicker">Arquivos do bucket</div>
          <h2 style="font-size:22px;margin-top:2px">Listagem</h2>
        </div>
        <button class="btn secondary" type="button" onclick="listFiles()">Atualizar</button>
      </div>
      <div id="files" class="files-wrap">
        <div class="empty">Nenhum arquivo listado ainda.</div>
      </div>
    </div>
  </section>

  <section class="grid" style="margin-top:20px">
    <div class="card section-card">
      <div class="section-kicker">Documentação</div>
      <h2>Rotas e exemplos</h2>
      <p>Abra a página de documentação para consultar autenticação, payloads, exemplos cURL e respostas esperadas.</p>
      <div class="actions"><a class="btn" href="/docs">Abrir documentação</a></div>
      <div class="footer-note">A documentação local acompanha a aplicação e usa o domínio atual automaticamente.</div>
    </div>

    <div class="card section-card code-card">
      <div class="result-toolbar">
        <div>
          <div class="section-kicker">Exemplo cURL</div>
          <h2 style="font-size:22px;margin-top:2px">Criar bucket</h2>
        </div>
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
  showToast.timer = setTimeout(() => toast.classList.remove('show'), 3600);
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

function setStatus(status, ok){
  statusBadge.textContent = 'HTTP ' + status;
  statusBadge.className = 'status-badge ' + (ok ? 'ok' : 'error');
}

function setOutput(data, status = null, ok = null){
  out.textContent = typeof data === 'string' ? data : JSON.stringify(data, null, 2);
  if(status !== null){
    setStatus(status, ok);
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
    document.getElementById('bucketToken').value = res.data.data.token;
    showToast('Bucket criado com sucesso. Salve o token retornado.');
  }
}

async function listBuckets(){
  const token = required('masterToken', 'o token master'); if(!token) return;
  const res = await apiFetch('/buckets', { headers: tokenHeaders(token) });
  setOutput(res.data, res.status, res.ok);
}

async function uploadFile(){
  const token = required('bucketToken', 'o token do bucket'); if(!token) return;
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
  const res = await apiFetch('/upload', { method:'POST', headers: tokenHeaders(token), body: formData });
  setOutput(res.data, res.status, res.ok);
  if(res.ok){ showToast('Upload concluído.'); }
  await listFiles(false);
}

async function listFiles(showValidation = true){
  const token = showValidation ? required('bucketToken', 'o token do bucket') : document.getElementById('bucketToken').value.trim();
  if(!token) return;
  const folder = document.getElementById('folder').value.trim() || 'default';
  const res = await apiFetch('/files?path=' + encodeURIComponent(folder), { headers: tokenHeaders(token) });
  setOutput(res.data, res.status, res.ok);

  filesEl.innerHTML = '';
  const items = Array.isArray(res.data && res.data.items) ? res.data.items : [];
  if(items.length === 0){
    filesEl.innerHTML = '<div class="empty">Nenhum arquivo encontrado para o caminho informado.</div>';
    return;
  }

  items.forEach(item => {
    const filename = String(item.filename || 'arquivo');
    const row = document.createElement('div');
    row.className = 'file-item';
    row.innerHTML = `
      <div>
        <strong>${escapeHtml(filename)}</strong>
        <small>${formatBytes(item.size)} · ${escapeHtml(item.mime || 'application/octet-stream')}</small>
        <small>${escapeHtml(item.url || '')}</small>
      </div>
      <div class="file-actions">
        <a class="btn secondary" href="${escapeAttribute(item.url || '#')}" target="_blank" rel="noopener">Abrir</a>
        <button class="btn secondary" type="button">Excluir</button>
      </div>
    `;
    row.querySelector('button').addEventListener('click', () => deleteFile(filename));
    filesEl.appendChild(row);
  });
}

async function deleteFile(filename){
  const token = required('bucketToken', 'o token do bucket'); if(!token) return;
  const folder = document.getElementById('folder').value.trim() || 'default';
  const res = await apiFetch('/files/' + encodeURIComponent(filename) + '?path=' + encodeURIComponent(folder), {
    method:'DELETE',
    headers: tokenHeaders(token)
  });
  setOutput(res.data, res.status, res.ok);
  if(res.ok){ showToast('Arquivo excluído.'); }
  await listFiles(false);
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
