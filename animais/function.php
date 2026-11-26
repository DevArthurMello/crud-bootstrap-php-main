<?php
require_once __DIR__.'/../config.php';
$animais=[]; $animal=[];
function index() { global $animais; try { $q=trim((string)($_GET['q'] ?? '')); $animais=$q!==''?filter('animais',$q):find_all('animais'); } catch (Throwable $ex) { db_error($ex); } }
function view($id=null) { global $animal; $animal=load_record('animais',$id,'animais/index.php'); }
function animal_data($data) {
    if (!is_array($data)) throw new InvalidArgumentException('Dados inválidos.');
    $v=[]; foreach (['nome'=>100,'especie'=>50,'raca'=>100,'sexo'=>20,'nascimento'=>10] as $key=>$max) $v[$key]=post_text($data,$key,$max,in_array($key,['nome','especie','sexo'],true));
    if (!in_array($v['sexo'],['Macho','Fêmea','Não informado'],true)) throw new InvalidArgumentException('Sexo inválido.');
    if ($v['nascimento']!=='' && (!valid_date($v['nascimento']) || $v['nascimento']>date('Y-m-d'))) throw new InvalidArgumentException('Nascimento inválido.');
    $v['nascimento']=$v['nascimento'] ?: null;
    $v['customer_id']=record_id($data['customer_id'] ?? null);
    if (!$v['customer_id'] || !find('customers',$v['customer_id'])) throw new InvalidArgumentException('Selecione um tutor existente.');
    return $v;
}
function add() { require_login(); global $animal; if (($_SERVER['REQUEST_METHOD'] ?? '')==='POST') { check_post(); $animal=is_array($_POST['animal'] ?? null)?$_POST['animal']:[]; try { $v=animal_data($animal); $v['created']=$v['modified']=now_br(); if (save('animais',$v)) redirect('animais/index.php'); } catch (InvalidArgumentException $ex) { flash($ex->getMessage(),'danger'); } catch (Throwable $ex) { db_error($ex); } } }
function edit() { require_login(); global $animal; $animal=load_record('animais',$_GET['id'] ?? null,'animais/index.php'); if (($_SERVER['REQUEST_METHOD'] ?? '')==='POST') { check_post(); try { $v=animal_data($_POST['animal'] ?? null); $v['modified']=now_br(); if (update('animais',$animal['id'],$v)) redirect('animais/index.php'); } catch (InvalidArgumentException $ex) { flash($ex->getMessage(),'danger'); } catch (Throwable $ex) { db_error($ex); } } }
function delete($id=null) { require_login(); check_post(); $row=load_record('animais',$id,'animais/index.php'); remove('animais',$row['id']); redirect('animais/index.php'); }
function tutores() { try { return db_query('SELECT id,name FROM customers ORDER BY name'); } catch (Throwable $ex) { db_error($ex); return []; } }
