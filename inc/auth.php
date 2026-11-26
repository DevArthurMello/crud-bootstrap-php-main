<?php
require_once DBAPI;
function e($value) { return htmlspecialchars(is_scalar($value) ? (string)$value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function flash($message,$type='info') { $_SESSION['message']=$message; $_SESSION['type']=$type; }
function clear_messages() { unset($_SESSION['message'],$_SESSION['type']); }
function redirect($path) { header('Location: '.BASEURL.$path); exit; }
function csrf_token() { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_field() { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function check_post() {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { http_response_code(405); header('Allow: POST'); exit('Método não permitido.'); }
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals(csrf_token(),$_POST['csrf'])) { http_response_code(403); exit('Solicitação inválida. Atualize a página e tente novamente.'); }
}
function current_user() {
    static $loaded=false, $user=null;
    if ($loaded) return $user;
    $loaded=true;
    if (empty($_SESSION['id'])) return null;
    try {
        $user = db_query('SELECT id,nome,`user`,nivel FROM usuarios WHERE id = ?',[(int)$_SESSION['id']])[0] ?? null;
    } catch (Throwable $ex) { error_log($ex->getMessage()); }
    if (!$user) unset($_SESSION['id'],$_SESSION['nome'],$_SESSION['user'],$_SESSION['nivel']);
    return $user;
}
function is_logged_in() { return current_user() !== null; }
function is_admin() { return (current_user()['nivel'] ?? '') === 'Admin'; }
function require_login() { if (!is_logged_in()) { flash('Faça login para acessar este recurso.','warning'); redirect('inc/login.php'); } }
function require_admin() { require_login(); if (!is_admin()) { flash('Acesso restrito a administradores.','danger'); redirect('index.php'); } }
function record_id($value) { $id=filter_var($value,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); return $id ?: 0; }
function load_record($table,$id,$back) {
    $id=record_id($id);
    try { $row=$id ? find($table,$id) : null; } catch (Throwable $ex) { error_log($ex->getMessage()); $row=null; }
    if (!$row) { flash('Registro não encontrado ou indisponível.','danger'); redirect($back); }
    return $row;
}
function post_text($data,$key,$max,$required=false) {
    $value=$data[$key] ?? '';
    if (!is_string($value)) throw new InvalidArgumentException('Campo inválido.');
    $value=trim($value);
    if (($required && $value==='') || strlen($value)>$max) throw new InvalidArgumentException('Confira o campo '.$key.'.');
    return $value;
}
function valid_date($s) { $d=DateTime::createFromFormat('!Y-m-d',$s); return $d && $d->format('Y-m-d')===$s; }
function now_br() { return (new DateTime('now',new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d H:i:s'); }
function criptografia($senha) { return password_hash($senha,PASSWORD_DEFAULT); }
