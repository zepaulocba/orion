<?php
require __DIR__.'/config.php';
$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = trim($_POST['user'] ?? '');
  $pass = $_POST['pass'] ?? '';
  if ($user === '' || $pass === '') {
    $err = 'Preencha usuário/email e senha.';
  } else {
    $sql = "SELECT id, username, email, senha_hash, role, is_active
            FROM users WHERE (username=:u OR email=:u) LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([':u'=>$user]);
    if ($row = $st->fetch()) {
      if ((int)$row['is_active'] === 1 && password_verify($pass, $row['senha_hash'])) {
        $_SESSION['uid']=(int)$row['id']; $_SESSION['user']=$row['username']; $_SESSION['role']=$row['role'];
        header('Location: /dashboard.php'); exit;
      }
    }
    $err = 'Credenciais inválidas.';
  }
}
?><!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Portal Orion — Login</title>
<style>
  :root{
    --green:#00ff88; --green2:#00d46d;
    --bg-scale:1.00;            /* zoom do fundo (1.00 = original) */
    --bg-offset-y:0vh;          /* ajuste fino vertical do fundo */
    --stack-bottom:14svh;         /* distância do conjunto (logo+card) da borda inferior */
    --logo-gap:-1.0rem;             /* distância ENTRE logo e card (seu pedido) */
    --logo-width:clamp(240px, calc(26vh), 560px); /* tamanho da logomarca */
  }
  *{box-sizing:border-box}
  html,body{
    height:100vh; margin:0; overflow:hidden;
    font-family:system-ui,Segoe UI,Roboto,Ubuntu,sans-serif; color:#eafff4; background:#000;
  }
  /* Fundo em tela cheia */
  #bg{
    position:fixed; inset:0; width:100vw; height:100vh; object-fit:cover;
    object-position:50% 40%;  /* enquadramento do blackhole */
    transform:translateY(var(--bg-offset-y)) scale(var(--bg-scale)); transform-origin:50% 50%;
    z-index:0;
  }
  /* Leve véu para contraste */
  .shade{ position:fixed; inset:0;
    background: radial-gradient(ellipse at 50% 38%, rgba(0,0,0,.08), rgba(0,0,0,.55) 55%, rgba(0,0,0,.78));
    backdrop-filter: saturate(115%) contrast(105%);
    z-index:1;
  }
  /* NOVO: bloco empilhado (logo em cima, card embaixo), sempre centralizados */
  .stack{
    position:fixed; left:50%; transform:translateX(-50%);
    bottom:var(--stack-bottom); display:flex; flex-direction:column; align-items:center;
    gap:var(--logo-gap); z-index:2; width:100%;
  }
  .logo-wrap{ width:var(--logo-width); display:flex; justify-content:center; align-items:center; pointer-events:none;  margin-bottom:-12px !important;}
  .logo-wrap img{ width:100%; height:auto; display:block; filter:drop-shadow(0 0 18px rgba(0,255,136,.25)); }

  .card{
    width:min(520px,92vw);
    background:rgba(0,20,12,.55);
    border:1px solid rgba(0,255,136,.25);
    border-radius:18px; padding:16px 18px 14px;
    box-shadow:0 10px 40px rgba(0,0,0,.6), 0 0 0 1px rgba(0,255,136,.08) inset;
    backdrop-filter: blur(3px);
  }
  h1{margin:0 0 6px; text-align:center; font-size:1.20rem; font-weight:800; letter-spacing:.2px}
  .field{margin:10px 0 12px}
  .label{display:block; font-size:.85rem; color:#bdf3d3; margin:0 0 6px}
  .input{
    width:100%; padding:12px; border-radius:12px;
    border:1px solid rgba(0,255,136,.25); background:rgba(3,12,8,.55); color:#eafff4; outline:none;
  }
  .input:focus{border-color:var(--green)}
  .btn{
    width:100%; padding:12px; margin-top:6px; border:0; border-radius:12px; cursor:pointer; font-weight:700;
    background:linear-gradient(180deg, var(--green), var(--green2)); color:#042; box-shadow:0 8px 24px rgba(0,255,136,.35);
  }
  .btn:hover{filter:brightness(1.06)}
  .err{ background:#330; color:#ffd7d7; border:1px solid #a44; padding:10px 12px; border-radius:10px; margin-bottom:10px; }
  .foot{ text-align:center; margin-top:10px; color:#bdf3d3; font-size:.9rem }

  /* Telas mais baixas: aproxima um pouco do rodapé e reduz levemente a logo */
  @media (max-height:700px){
    :root{ --stack-bottom:14svh; --logo-width:clamp(240px, calc(26vh), 560px); }
  }
  /* ===== Overrides de posição (desktop/f11) ===== */
  :root{ --stack-bottom:14svh; --stack-gap:0.6rem; --logo-size:clamp(200px,18vw,300px); }
  .stack{ position:fixed; left:50%; bottom:var(--stack-bottom); transform:translateX(-50%); 
          display:flex; flex-direction:column; align-items:center; gap:var(--stack-gap); 
          width:min(720px,92vw); z-index:2; }
  /* Força a logo a ficar acima do card e seguir o stack */
  .logo-wrap{ position:static !important; width:var(--logo-size); filter:drop-shadow(0 0 18px rgba(0,255,136,.25)); }
  /* Garante que o card não empurre nada e respeite o stack */
  .wrap{ display:contents; }
  .card{ margin-top:0 !important; width:min(560px,90vw); }

</style>
<style>
  @media (min-height: 760px) {
    :root{
      --logo-width:clamp(240px, calc(26vh), 560px);
      --stack-bottom:14svh;
    }
  }
  @media (min-height: 900px) {
    :root{
      --logo-width:clamp(240px, calc(26vh), 560px);
      --stack-bottom:14svh;
    }
  }
  /* ===== Overrides de posição (desktop/f11) ===== */
  :root{ --stack-bottom:14svh; --stack-gap:0.6rem; --logo-size:clamp(200px,18vw,300px); }
  .stack{ position:fixed; left:50%; bottom:var(--stack-bottom); transform:translateX(-50%); 
          display:flex; flex-direction:column; align-items:center; gap:var(--stack-gap); 
          width:min(720px,92vw); z-index:2; }
  /* Força a logo a ficar acima do card e seguir o stack */
  .logo-wrap{ position:static !important; width:var(--logo-size); filter:drop-shadow(0 0 18px rgba(0,255,136,.25)); }
  /* Garante que o card não empurre nada e respeite o stack */
  .wrap{ display:contents; }
  .card{ margin-top:0 !important; width:min(560px,90vw); }

</style>
<style>
  @media (min-height: 760px) {
    :root{
      --logo-width:clamp(240px, calc(26vh), 560px);
      --stack-bottom:14svh;
    }
  }
  @media (min-height: 900px) {
    :root{
      --logo-width:clamp(240px, calc(26vh), 560px);
      --stack-bottom:14svh;
    }
  }
  /* ===== Overrides de posição (desktop/f11) ===== */
  :root{ --stack-bottom:14svh; --stack-gap:0.6rem; --logo-size:clamp(200px,18vw,300px); }
  .stack{ position:fixed; left:50%; bottom:var(--stack-bottom); transform:translateX(-50%); 
          display:flex; flex-direction:column; align-items:center; gap:var(--stack-gap); 
          width:min(720px,92vw); z-index:2; }
  /* Força a logo a ficar acima do card e seguir o stack */
  .logo-wrap{ position:static !important; width:var(--logo-size); filter:drop-shadow(0 0 18px rgba(0,255,136,.25)); }
  /* Garante que o card não empurre nada e respeite o stack */
  .wrap{ display:contents; }
  .card{ margin-top:0 !important; width:min(560px,90vw); }

</style>
<style>
  @media (min-height: 760px) {
    :root{
      --logo-width: clamp(260px, calc(30vh), 600px);
      --stack-bottom:14svh;
    }
  }
  @media (min-height: 900px) {
    :root{
      --logo-width: clamp(280px, calc(32vh), 620px);
      --stack-bottom:14svh;
    }
  }
  /* ===== Overrides de posição (desktop/f11) ===== */
  :root{ --stack-bottom:14svh; --stack-gap:0.6rem; --logo-size:clamp(200px,18vw,300px); }
  .stack{ position:fixed; left:50%; bottom:var(--stack-bottom); transform:translateX(-50%); 
          display:flex; flex-direction:column; align-items:center; gap:var(--stack-gap); 
          width:min(720px,92vw); z-index:2; }
  /* Força a logo a ficar acima do card e seguir o stack */
  .logo-wrap{ position:static !important; width:var(--logo-size); filter:drop-shadow(0 0 18px rgba(0,255,136,.25)); }
  /* Garante que o card não empurre nada e respeite o stack */
  .wrap{ display:contents; }
  .card{ margin-top:0 !important; width:min(560px,90vw); }

</style>
<style id="orion-fix-bottom">
  /* Sem scroll e fundo sempre cobrindo */
  html,body{height:100svh;overflow:hidden}
  /* Pilha (logo acima do card) encostada no rodapé */
  .stack{position:fixed;left:50%;transform:translateX(-50%);bottom:calc(env(safe-area-inset-bottom) + 0px) !important;display:grid;grid-template-rows:auto auto;row-gap:0.25rem;}
  /* Logo centralizada, logo acima do formulário */
  .logo-wrap{position:static !important;justify-self:center !important;align-self:end !important;width:clamp(190px,17vw,300px) !important;}
  .logo-wrap img{width:100%;height:auto;display:block;}
  /* Card sem margens extras, encostando no rodapé */
  .card{margin:0 !important;justify-self:center;align-self:end;}
</style>
</head>
<body>
  <!-- Fundo -->
  <img id="bg" src="/public/img/bg_login.jpg" alt="">
  <div class="shade"></div>

  <!-- LOGO + CARD empilhados e centralizados -->
  <div class="stack">
    <div class="logo-wrap">
      <img src="/public/img/logo_orion.png" alt="Orion Robotics">
    </div>

    <section class="card">
      <h1>Portal Orion — Acesso</h1>
      <?php if ($err): ?><div class="err"><?=htmlspecialchars($err)?></div><?php endif; ?>
      <form method="post" action="/login.php" autocomplete="on" novalidate>
        <div class="field">
          <label class="label" for="id_user">Usuário ou Email</label>
          <input class="input" id="id_user" name="user" type="text" autocomplete="username" required>
        </div>
        <div class="field">
          <label class="label" for="id_pass">Senha</label>
          <input class="input" id="id_pass" name="pass" type="password" autocomplete="current-password" required>
        </div>
        <button class="btn" type="submit">ENTRAR</button>
      </form>
      <p class="foot">Mother permanece em prontidão.</p>
    </section>
</div><!-- /stack -->
  </div>
</body>
</html>
