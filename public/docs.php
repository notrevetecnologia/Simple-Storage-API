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
  <title>Docs · <?= htmlspecialchars((string)$cfg['app_name']) ?></title>
  <style>
    :root{--bg:#f6f8fb;--card:#fff;--soft:#f8fafc;--text:#111827;--muted:#64748b;--line:#e5e7eb;--primary:#2563eb;--dark:#0f172a;--shadow:0 14px 34px rgba(15,23,42,.07);--radius:18px}
    *{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--text);font-family:Inter,ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif}a{text-decoration:none;color:inherit}
    .wrap{width:min(1080px,94vw);margin:0 auto;padding:24px 0 42px}.top{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;margin-bottom:18px}
    h1{font-size:clamp(32px,5vw,52px);line-height:1;margin:0 0 10px;letter-spacing:-.04em}h2{font-size:23px;margin:0 0 12px;letter-spacing:-.02em}h3{font-size:16px;margin:18px 0 8px}p,li{color:var(--muted);line-height:1.6}
    .btn{border:0;border-radius:12px;padding:11px 14px;background:var(--primary);color:white;font-weight:700;display:inline-flex}.btn.secondary{background:white;color:var(--text);border:1px solid var(--line)}
    .card{background:var(--card);border:1px solid var(--line);border-radius:var(--radius);box-shadow:var(--shadow);padding:22px;margin-bottom:16px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
    .routes{display:grid;gap:8px}.route{display:grid;grid-template-columns:80px 1fr;gap:10px;align-items:center;background:var(--soft);border:1px solid var(--line);border-radius:14px;padding:11px}.method{font-size:12px;font-weight:800;border-radius:999px;padding:7px 10px;text-align:center}.get{background:#dcfce7;color:#166534}.post{background:#dbeafe;color:#1d4ed8}.del{background:#fee2e2;color:#b91c1c}
    pre{white-space:pre-wrap;word-break:break-word;background:#0f172a;color:#e2e8f0;border-radius:14px;padding:15px;overflow:auto;line-height:1.5}.pro{background:#0f172a;color:white}.pro p{color:#cbd5e1}code{background:#f1f5f9;border:1px solid #e2e8f0;border-radius:7px;padding:1px 5px;color:#0f172a}
    @media(max-width:850px){.grid{grid-template-columns:1fr}.top{flex-direction:column}}
  </style>
</head>
<body>
<div class="wrap">
  <header class="top">
    <div>
      <h1>Documentação</h1>
      <p><?= htmlspecialchars((string)$cfg['app_name']) ?> · rotas principais e exemplos rápidos.</p>
    </div>
    <a class="btn secondary" href="/">Voltar</a>
  </header>

  <?php if (!empty($cfg['pro_link_enabled'])): ?>
  <section class="card pro">
    <h2><?= htmlspecialchars((string)($cfg['pro_name'] ?? 'Notreve Storage')) ?></h2>
    <p>Versão gerenciada com painel, quota, projetos lógicos, URLs assinadas e suporte técnico.</p>
    <a class="btn" href="<?= htmlspecialchars((string)($cfg['pro_url'] ?? 'https://storage.notreve.com.br')) ?>" target="_blank" rel="noopener">Conhecer PRO</a>
  </section>
  <?php endif; ?>

  <section class="grid">
    <div class="card">
      <h2>Autenticação</h2>
      <p>Use o header:</p>
      <pre>Authorization: Bearer SEU_TOKEN</pre>
      <ul>
        <li><strong>Master token:</strong> cria buckets e gerencia tudo.</li>
        <li><strong>Token do bucket:</strong> acessa somente o bucket permitido.</li>
      </ul>
    </div>
    <div class="card">
      <h2>Configuração básica</h2>
      <pre>APP_MASTER_TOKEN=troque-por-um-token-forte
APP_PRO_LINK_ENABLED=true
UPLOAD_MAX_SIZE=104857600</pre>
      <p>A pasta <code>./storage</code> é criada automaticamente. Não precisa configurar caminho no <code>.env</code>.</p>
    </div>
  </section>

  <section class="card">
    <h2>Rotas</h2>
    <div class="routes">
      <div class="route"><span class="method get">GET</span><div><code>/</code> · painel de teste</div></div>
      <div class="route"><span class="method get">GET</span><div><code>/docs</code> · documentação</div></div>
      <div class="route"><span class="method get">GET</span><div><code>/health</code> · status</div></div>
      <div class="route"><span class="method post">POST</span><div><code>/buckets</code> · criar bucket</div></div>
      <div class="route"><span class="method get">GET</span><div><code>/buckets</code> · listar buckets</div></div>
      <div class="route"><span class="method post">POST</span><div><code>/buckets/{bucket}/tokens</code> · criar token</div></div>
      <div class="route"><span class="method post">POST</span><div><code>/upload</code> · enviar arquivo</div></div>
      <div class="route"><span class="method get">GET</span><div><code>/files</code> · listar arquivos</div></div>
      <div class="route"><span class="method del">DELETE</span><div><code>/files/{filename}</code> · excluir arquivo</div></div>
    </div>
  </section>

  <section class="grid">
    <div class="card">
      <h2>Criar bucket</h2>
      <pre>curl -X POST <?= htmlspecialchars($base) ?>/buckets \
  -H "Authorization: Bearer SEU_MASTER_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"cliente-a","permissions":["upload","list","read","delete"]}'</pre>
    </div>
    <div class="card">
      <h2>Upload</h2>
      <pre>curl -X POST <?= htmlspecialchars($base) ?>/upload \
  -H "Authorization: Bearer TOKEN_DO_BUCKET" \
  -F "bucket=cliente-a" \
  -F "path=default" \
  -F "file=@arquivo.pdf"</pre>
    </div>
  </section>

  <section class="grid">
    <div class="card">
      <h2>Listar arquivos</h2>
      <pre>curl "<?= htmlspecialchars($base) ?>/files?bucket=cliente-a&path=default" \
  -H "Authorization: Bearer TOKEN_DO_BUCKET"</pre>
    </div>
    <div class="card">
      <h2>Excluir arquivo</h2>
      <pre>curl -X DELETE "<?= htmlspecialchars($base) ?>/files/arquivo.pdf?bucket=cliente-a&path=default" \
  -H "Authorization: Bearer TOKEN_DO_BUCKET"</pre>
    </div>
  </section>
</div>
</body>
</html>
