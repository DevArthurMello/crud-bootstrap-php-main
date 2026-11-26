<?php require_once __DIR__.'/../config.php'; if (is_logged_in()) redirect('index.php'); include HEADER_TEMPLATE; ?>
<div class="page-header"><div><span class="eyebrow text-primary">Acesso ao sistema</span><h1>Entrar no VetCare</h1><p>Use seu usuário e senha para gerenciar os cadastros.</p></div></div>
<form action="valida.php" method="post" class="form-card auth-card"><?= csrf_field() ?>
<div class="mb-3"><label class="form-label" for="log">Usuário</label><input class="form-control" name="login" id="log" required maxlength="80" autocomplete="username"></div>
<div class="mb-4"><label class="form-label" for="pass">Senha</label><input type="password" class="form-control" name="senha" id="pass" required autocomplete="current-password"></div>
<button class="btn btn-primary" type="submit"><i class="fa-solid fa-user-check"></i> Conectar</button> <a class="btn btn-outline-secondary" href="<?= BASEURL ?>index.php">Cancelar</a>
</form><?php include FOOTER_TEMPLATE; ?>