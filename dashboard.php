<?php
require __DIR__.'/config.php';
if (!isset($_SESSION['uid'])) {
  header('Location: /login.php'); exit;
}
?><!doctype html>
<html lang="pt-br"><meta charset="utf-8">
<title>Portal Orion — Dashboard</title>
<style>
  body{margin:0;font-family:system-ui,Segoe UI,Roboto,Ubuntu,sans-serif;background:#0a0f0a;color:#d8ffe8}
  .wrap{min-height:100vh;display:grid;place-items:center}
  .card{background:#0c1b14cc;border:1px solid #17ff90; padding:24px 28px; border-radius:14px; max-width:920px}
  h1{margin:0 0 8px}
  .muted{color:#9fe7c7}
</style>
<div class="wrap"><div class="card">
  <h1>Bem-vindo(a), <?=htmlspecialchars($_SESSION['user']??'')?>!</h1>
  <p class="muted">Função: <?=htmlspecialchars($_SESSION['role']??'')?>.</p>
  <p>Dashboard em construção.</p>
  <form method="post" action="/logout.php"><button>SAIR</button></form>
</div></div>
