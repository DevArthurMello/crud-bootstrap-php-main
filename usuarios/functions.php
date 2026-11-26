<?php
require_once __DIR__.'/../config.php';
// Nenhuma rota do módulo é acessível a visitantes ou usuários comuns.
require_admin();
$usuarios=[]; $usuario=[];
function index() { global $usuarios; try { $q=trim((string)($_GET['q'] ?? $_POST['users'] ?? '')); $usuarios=$q!==''?filter('usuarios',$q):find_all('usuarios'); } catch (Throwable $ex) { db_error($ex); } }
function view($id=null) { global $usuario; $usuario=load_record('usuarios',$id,'usuarios/index.php'); }
function user_data($data,$editing=false) {
    if (!is_array($data)) throw new InvalidArgumentException('Dados inválidos.');
    $v=[]; foreach (['nome'=>100,'user'=>80,'nivel'=>20] as $key=>$max) $v[$key]=post_text($data,$key,$max,true);
    if (!preg_match('/^[a-zA-Z0-9_.-]{3,80}$/',$v['user'])) throw new InvalidArgumentException('Login: use de 3 a 80 letras, números, pontos, hífens ou sublinhados.');
    if (!in_array($v['nivel'],['Admin','Usuario'],true)) throw new InvalidArgumentException('Nível inválido.');
    $pass=$data['password'] ?? '';
    if (!is_string($pass) || ((!$editing || $pass!=='') && (strlen($pass)<8 || strlen($pass)>72))) throw new InvalidArgumentException('Senha deve ter de 8 a 72 bytes.');
    if ($pass!=='') $v['password']=criptografia($pass);
    return $v;
}
function upload($file) {
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) return null;
    if (($file['error'] ?? null)!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']) || $file['size']>5000000) throw new InvalidArgumentException('Foto inválida ou maior que 5 MB.');
    $info=@getimagesize($file['tmp_name']); $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif'][$info['mime'] ?? ''] ?? null;
    if (!$ext || $info[0]>6000 || $info[1]>6000) throw new InvalidArgumentException('Envie uma imagem JPG, PNG ou GIF válida.');
    $name=bin2hex(random_bytes(16)).'.'.$ext;
    if (!move_uploaded_file($file['tmp_name'],__DIR__.'/fotos/'.$name)) throw new RuntimeException('Falha ao salvar a foto.');
    return $name;
}
function delete_photo($name) { if (is_string($name) && preg_match('/^[a-f0-9]{32}\.(jpg|png|gif)$/D',$name)) { $file=__DIR__.'/fotos/'.$name; if (is_file($file)) @unlink($file); } }
function add() {
    require_admin(); global $usuario;
    if (($_SERVER['REQUEST_METHOD'] ?? '')!=='POST') return;
    check_post(); $usuario=is_array($_POST['usuario'] ?? null)?$_POST['usuario']:[]; $foto=null;
    try { $v=user_data($usuario); $foto=upload($_FILES['foto'] ?? null); $v['foto']=$foto; if (save('usuarios',$v)) redirect('usuarios/index.php'); delete_photo($foto); }
    catch (InvalidArgumentException $ex) { delete_photo($foto); flash($ex->getMessage(),'danger'); } catch (Throwable $ex) { delete_photo($foto); db_error($ex); }
}
function edit() {
    require_admin(); global $usuario; $usuario=load_record('usuarios',$_GET['id'] ?? null,'usuarios/index.php');
    if (($_SERVER['REQUEST_METHOD'] ?? '')!=='POST') return;
    check_post(); $foto=null;
    try {
        $v=user_data($_POST['usuario'] ?? null,true);
        if ((int)$usuario['id']===(int)current_user()['id'] && $v['nivel']!=='Admin') throw new InvalidArgumentException('Não é possível remover seu próprio nível Admin.');
        $foto=upload($_FILES['foto'] ?? null); if ($foto) $v['foto']=$foto;
        if (update('usuarios',$usuario['id'],$v)) { if ($foto) delete_photo($usuario['foto']); redirect('usuarios/index.php'); }
        delete_photo($foto);
    } catch (InvalidArgumentException $ex) { delete_photo($foto); flash($ex->getMessage(),'danger'); } catch (Throwable $ex) { delete_photo($foto); db_error($ex); }
}
function delete($id=null) {
    require_admin(); check_post(); $row=load_record('usuarios',$id,'usuarios/index.php');
    if ((int)$row['id']===(int)current_user()['id']) { flash('Não é possível excluir sua própria conta.','danger'); redirect('usuarios/index.php'); }
    if (remove('usuarios',$row['id'])) delete_photo($row['foto']); redirect('usuarios/index.php');
}
function photo_url($usuario) { return !empty($usuario['foto']) && !empty($usuario['id']) ? BASEURL.'usuarios/foto.php?id='.(int)$usuario['id'] : BASEURL.'usuarios/semimagem.svg'; }
