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
    :root{
      --bg:#f3f6fb;--surface:#ffffff;--surface-soft:#f8fafc;--line:#e2e8f0;--line-strong:#cbd5e1;--text:#0f172a;--muted:#475569;
      --primary:#1d4ed8;--primary-soft:#dbeafe;--accent:#0f172a;--success:#15803d;--danger:#b91c1c;--shadow:0 18px 40px rgba(15,23,42,.08);--radius:20px;
    }
    *{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;font-family:Inter,ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:linear-gradient(180deg,#f8fbff 0%,#f3f6fb 45%,#eef2f7 100%);color:var(--text)}a{text-decoration:none;color:inherit}code{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace}
    .shell{width:min(1220px,94vw);margin:0 auto;padding:28px 0 44px}.topbar{display:flex;justify-content:space-between;align-items:flex-start;gap:18px;margin-bottom:20px}.badge{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:999px;background:var(--primary-soft);color:#1e40af;font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.06em}.title h1{margin:14px 0 10px;font-size:clamp(34px,6vw,58px);line-height:.98;letter-spacing:-.05em}.title p{margin:0;color:var(--muted);line-height:1.7;max-width:760px}
    .btn{appearance:none;border:1px solid transparent;border-radius:999px;padding:11px 16px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--primary);color:#fff;box-shadow:0 8px 20px rgba(29,78,216,.18)}.btn.secondary{background:#fff;color:var(--text);border-color:var(--line);box-shadow:none}
    .layout{display:grid;grid-template-columns:280px 1fr;gap:20px}.card{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);box-shadow:var(--shadow)}
    .sidebar{padding:18px;position:sticky;top:18px;height:max-content}.sidebar h3{margin:0 0 12px;font-size:14px;text-transform:uppercase;letter-spacing:.08em;color:#64748b}.sidebar a{display:block;padding:10px 12px;border-radius:12px;color:#334155;font-weight:600}.sidebar a:hover{background:var(--surface-soft)}
    .content{display:grid;gap:20px}.section{padding:24px}.section h2{margin:0 0 10px;font-size:26px;letter-spacing:-.03em}.section p,.section li{color:var(--muted);line-height:1.7}.section ul{padding-left:20px;margin:10px 0 0}
    .pro-banner{padding:18px;border-radius:18px;background:linear-gradient(180deg,#0f172a 0%,#16213e 100%);color:#fff;border:1px solid #1e293b}.pro-banner p{color:#cbd5e1}.pro-banner .mini{font-size:12px;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.08em}
    .route-list{display:grid;gap:10px}.route{display:grid;grid-template-columns:88px 1fr;gap:12px;align-items:center;padding:12px 14px;border:1px solid var(--line);border-radius:16px;background:var(--surface-soft)}.method{display:inline-flex;align-items:center;justify-content:center;padding:8px 10px;border-radius:999px;font-size:12px;font-weight:800}.get{background:#dcfce7;color:#166534}.post{background:#dbeafe;color:#1d4ed8}.del{background:#fee2e2;color:#b91c1c}
    pre{margin:12px 0 0;white-space:pre-wrap;word-break:break-word;background:#0f172a;color:#e2e8f0;border-radius:18px;padding:18px;overflow:auto;border:1px solid #1e293b;line-height:1.55}.split{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}.note{padding:14px 16px;border:1px solid var(--line);border-radius:16px;background:var(--surface-soft)}.note strong{display:block;margin-bottom:6px}.config-list{display:grid;gap:10px}.config-item{padding:12px 14px;border:1px solid var(--line);border-radius:16px;background:var(--surface-soft)}.config-item code{display:block;color:#1e293b;font-weight:800;margin-bottom:4px}.footer-note{color:#64748b;font-size:13px;line-height:1.6}
    @media(max-width:980px){.layout{grid-template-columns:1fr}.sidebar{position:static}.split{grid-template-columns:1fr}.topbar{flex-direction:column;align-items:flex-start}}
  </style>
</head>
<body>
<div class="shell">
  <header class="topbar">
    <div class="title">
      <span class="badge">Documentação local</span>
      <h1><?= htmlspecialchars((string)$cfg['app_name']) ?></h1>
      <p>Referência rápida das rotas, autenticação, configuração e exemplos de uso. A aplicação detecta automaticamente o domínio atual e monta os exemplos a partir dele.</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap">
      <a class="btn secondary" href="/">Voltar</a>
      <a class="btn" href="/health" target="_blank" rel="noopener">Health</a>
    </div>
  </header>

  <div class="layout">
    <aside class="card sidebar">
      <h3>Navegação</h3>
      <a href="#overview">Visão geral</a>
      <a href="#auth">Autenticação</a>
      <a href="#routes">Rotas</a>
      <a href="#buckets">Buckets</a>
      <a href="#files">Arquivos</a>
      <a href="#config">Configuração</a>
      <a href="#examples">Exemplos</a>
    </aside>

    <main class="content">
      <?php if (!empty($cfg['pro_link_enabled'])): ?>
      <section class="card section">
        <div class="pro-banner">
          <div class="mini">Solução gerenciada</div>
          <h2 style="color:#fff;margin-top:10px"><?= htmlspecialchars((string)($cfg['pro_name'] ?? 'Notreve Storage')) ?></h2>
          <p>Para painel para clientes, quota, projetos lógicos, URLs assinadas e suporte técnico, a versão oficial pode ser usada como evolução natural da edição Community.</p>
          <div style="margin-top:14px"><a class="btn" href="<?= htmlspecialchars((string)($cfg['pro_url'] ?? 'https://storage.notreve.com.br')) ?>" target="_blank" rel="noopener">Conhecer versão oficial</a></div>
        </div>
      </section>
      <?php endif; ?>

      <section class="card section" id="overview">
        <h2>Visão geral</h2>
        <p>O <strong><?= htmlspecialchars((string)$cfg['app_name']) ?></strong> é uma API self-hosted para armazenar arquivos em disco local com organização por buckets, autenticação via token master, tokens dedicados por bucket e uma interface web simples para testes.</p>
        <div class="split" style="margin-top:16px">
          <div class="note"><strong>Token master</strong><span>Cria buckets, lista buckets, gera tokens e pode operar em qualquer bucket.</span></div>
          <div class="note"><strong>Token do bucket</strong><span>Restringe acesso a um bucket específico e às permissões atribuídas.</span></div>
        </div>
      </section>

      <section class="card section" id="auth">
        <h2>Autenticação</h2>
        <p>As rotas protegidas aceitam token pelo header <code>Authorization: Bearer SEU_TOKEN</code>. Para facilitar o uso por trás de proxies, a interface web também envia <code>X-API-Token</code>.</p>
        <pre>Authorization: Bearer SEU_TOKEN</pre>
        <ul>
          <li><strong>Master token:</strong> definido em <code>APP_MASTER_TOKEN</code> no arquivo <code>.env</code>.</li>
          <li><strong>Token do bucket:</strong> gerado pela própria API ao criar buckets ou novos tokens.</li>
          <li>O token do bucket é mostrado apenas uma vez. O sistema armazena apenas o hash.</li>
        </ul>
      </section>

      <section class="card section" id="routes">
        <h2>Rotas principais</h2>
        <div class="route-list">
          <div class="route"><span class="method get">GET</span><div><code>/</code><br><span class="footer-note">Interface web para teste rápido</span></div></div>
          <div class="route"><span class="method get">GET</span><div><code>/docs</code><br><span class="footer-note">Documentação local</span></div></div>
          <div class="route"><span class="method get">GET</span><div><code>/health</code><br><span class="footer-note">Status da aplicação</span></div></div>
          <div class="route"><span class="method get">GET</span><div><code>/about</code><br><span class="footer-note">Informações da edição Community</span></div></div>
          <div class="route"><span class="method get">GET</span><div><code>/pro</code><br><span class="footer-note">Informações da solução oficial</span></div></div>
          <div class="route"><span class="method post">POST</span><div><code>/buckets</code><br><span class="footer-note">Criar bucket</span></div></div>
          <div class="route"><span class="method get">GET</span><div><code>/buckets</code><br><span class="footer-note">Listar buckets</span></div></div>
          <div class="route"><span class="method get">GET</span><div><code>/buckets/{bucket}</code><br><span class="footer-note">Detalhar bucket</span></div></div>
          <div class="route"><span class="method del">DELETE</span><div><code>/buckets/{bucket}</code><br><span class="footer-note">Excluir bucket</span></div></div>
          <div class="route"><span class="method post">POST</span><div><code>/buckets/{bucket}/tokens</code><br><span class="footer-note">Criar token para o bucket</span></div></div>
          <div class="route"><span class="method get">GET</span><div><code>/buckets/{bucket}/tokens</code><br><span class="footer-note">Listar tokens do bucket</span></div></div>
          <div class="route"><span class="method del">DELETE</span><div><code>/buckets/{bucket}/tokens/{token_id}</code><br><span class="footer-note">Revogar token do bucket</span></div></div>
          <div class="route"><span class="method post">POST</span><div><code>/upload</code><br><span class="footer-note">Enviar arquivo</span></div></div>
          <div class="route"><span class="method get">GET</span><div><code>/files</code><br><span class="footer-note">Listar arquivos</span></div></div>
          <div class="route"><span class="method get">GET</span><div><code>/files/{filename}</code><br><span class="footer-note">Detalhar/baixar arquivo</span></div></div>
          <div class="route"><span class="method del">DELETE</span><div><code>/files/{filename}</code><br><span class="footer-note">Excluir arquivo</span></div></div>
        </div>
      </section>

      <section class="card section" id="buckets">
        <h2>Buckets</h2>
        <p>Os buckets organizam os arquivos e concentram seus tokens de acesso. A criação sempre exige o token master.</p>
        <pre>curl -X POST <?= htmlspecialchars($base) ?>/buckets \
  -H "Authorization: Bearer SEU_MASTER_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"cliente-a","permissions":["upload","list","read","delete"]}'</pre>
        <pre>curl <?= htmlspecialchars($base) ?>/buckets \
  -H "Authorization: Bearer SEU_MASTER_TOKEN"</pre>
        <pre>curl -X POST <?= htmlspecialchars($base) ?>/buckets/cliente-a/tokens \
  -H "Authorization: Bearer SEU_MASTER_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Token leitura","permissions":["list","read"]}'</pre>
      </section>

      <section class="card section" id="files">
        <h2>Arquivos</h2>
        <p>As rotas de arquivo aceitam token do bucket. O token master também pode operar, desde que o parâmetro <code>bucket</code> seja enviado quando necessário.</p>
        <pre>curl -X POST <?= htmlspecialchars($base) ?>/upload \
  -H "Authorization: Bearer TOKEN_DO_BUCKET" \
  -F "file=@arquivo.pdf" \
  -F "path=default"</pre>
        <pre>curl "<?= htmlspecialchars($base) ?>/files?path=default" \
  -H "Authorization: Bearer TOKEN_DO_BUCKET"</pre>
        <pre>curl -X DELETE "<?= htmlspecialchars($base) ?>/files/arquivo.pdf?path=default" \
  -H "Authorization: Bearer TOKEN_DO_BUCKET"</pre>
      </section>

      <section class="card section" id="config">
        <h2>Configuração</h2>
        <div class="config-list">
          <div class="config-item"><code>APP_MASTER_TOKEN</code>Token master da instalação. Deve ser trocado antes de publicar em produção.</div>
          <div class="config-item"><code>STORAGE_ROOT</code>Pasta base onde os arquivos serão armazenados.</div>
          <div class="config-item"><code>DATA_ROOT</code>Pasta base onde o banco local em JSON será salvo.</div>
          <div class="config-item"><code>APP_PRO_LINK_ENABLED</code>Ativa ou desativa o bloco visual da solução oficial nas páginas web.</div>
          <div class="config-item"><code>UPLOAD_MAX_SIZE</code>Limite global de tamanho por upload.</div>
          <div class="config-item"><code>UPLOAD_ALLOWED_EXTENSIONS / UPLOAD_BLOCKED_EXTENSIONS</code>Permitem controlar tipos de arquivo aceitos e bloqueados.</div>
        </div>
        <pre>APP_MASTER_TOKEN=troque-por-um-token-forte
APP_PRO_LINK_ENABLED=true
APP_PRO_NAME="Notreve Storage"
APP_PRO_URL=https://storage.notreve.com.br
UPLOAD_MAX_SIZE=104857600
UPLOAD_ALLOWED_EXTENSIONS=
UPLOAD_BLOCKED_EXTENSIONS=php,phtml,phar,htaccess,exe,sh,bash,bat,cmd,com,scr,msi,dll,so,jar</pre>
      </section>

      <section class="card section" id="examples">
        <h2>Observações importantes</h2>
        <ul>
          <li>A aplicação identifica automaticamente o domínio atual. Não é necessário configurar <code>APP_URL</code>.</li>
          <li>O upload aceita todos os tipos de arquivo por padrão, respeitando limites e blocklists de segurança.</li>
          <li>Se usar proxy reverso, mantenha o repasse dos headers <code>Authorization</code> e <code>X-Forwarded-Proto</code>.</li>
        </ul>
      </section>
    </main>
  </div>
</div>
</body>
</html>
