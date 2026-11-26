<?php
require_once __DIR__.'/../config.php'; check_post();
$login = $_POST['login'] ?? ''; $senha = $_POST['senha'] ?? '';
if (!is_string($login) || !is_string($senha) || strlen($login)>80 || strlen($senha)>72 || $login==='' || $senha==='') { flash('Usuário ou senha inválidos.','danger'); redirect('inc/login.php'); }
if (time() < ($_SESSION['login_block_until'] ?? 0)) { flash('Muitas tentativas. Tente novamente em um minuto.','warning'); redirect('inc/login.php'); }
try {
    $row=db_query('SELECT id,nome,`user`,password,nivel FROM usuarios WHERE `user` = ? LIMIT 1',[trim($login)])[0] ?? null;
    if ($row && password_verify($senha,$row['password'])) {
        if (password_needs_rehash($row['password'],PASSWORD_DEFAULT)) db_query('UPDATE usuarios SET password=? WHERE id=?',[criptografia($senha),$row['id']]);
        session_regenerate_id(true); $_SESSION=[];
        foreach (['id','nome','user','nivel'] as $key) $_SESSION[$key]=$row[$key];
        flash('Bem-vindo, '.$row['nome'].'!','success'); redirect('index.php');
    }
    $_SESSION['login_failures']=($_SESSION['login_failures'] ?? 0)+1;
    if ($_SESSION['login_failures']>=5) { $_SESSION['login_block_until']=time()+60; $_SESSION['login_failures']=0; }
    flash('Usuário ou senha inválidos.','danger');
} catch (Throwable $ex) { error_log($ex->getMessage()); flash('Não foi possível entrar. Verifique a configuração do banco.','danger'); }
redirect('inc/login.php');
