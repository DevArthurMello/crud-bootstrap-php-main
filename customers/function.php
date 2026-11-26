<?php
require_once __DIR__ . '/../config.php';
$customers = null;
$customer = null;
function formatData($data, $formato)
{
    if (empty($data) || substr((string)$data,0,10) === "0000-00-00") {
        return '';
    }

    try { $dt = new Datetime($data, new DateTimeZone("America/Sao_Paulo")); return $dt->format($formato); } catch (Throwable $ex) { return ""; }
}

function telefone($tel)
{
    $digits = preg_replace('/\D+/', '', (string) $tel);

    if (strlen($digits) === 11) {
        return "(" . substr($digits, 0, 2) . ") " . substr($digits, 2, 5) . "-" . substr($digits, 7, 4);
    }

    if (strlen($digits) === 10) {
        return "(" . substr($digits, 0, 2) . ") " . substr($digits, 2, 4) . "-" . substr($digits, 6, 4);
    }

    return $tel;
}

function cep($cep)
{
    $digits = preg_replace('/\D+/', '', (string) $cep);

    if (strlen($digits) === 8) {
        return substr($digits, 0, 5) . "-" . substr($digits, 5, 3);
    }

    return $cep;
}

function index() {
    global $customers;
    try { $customers=find_all('customers'); } catch (Throwable $ex) { db_error($ex); $customers=[]; }
}
function view($id = null) { global $customer; $customer=load_record('customers',$id,'customers/index.php'); }
function customer_data($data) {
    if (!is_array($data)) throw new InvalidArgumentException('Formulário inválido.');
    $result=[];
    foreach (['name'=>255,'cpf_cnpj'=>14,'birthdate'=>10,'address'=>255,'hood'=>100,'zip_code'=>8,'city'=>100,'state'=>2,'phone'=>11,'mobile'=>11,'ie'=>15] as $key=>$max) {
        $result[$key]=post_text($data,$key,$max,in_array($key,['name','birthdate'],true));
    }
    if (!valid_date($result['birthdate']) || $result['birthdate']>date('Y-m-d')) throw new InvalidArgumentException('Informe uma data de nascimento válida.');
    foreach (['zip_code','phone','mobile','ie'] as $key) if ($result[$key]!=='' && !ctype_digit($result[$key])) throw new InvalidArgumentException('Use apenas números em '.$key.'.');
    if ($result['zip_code']!=='' && strlen($result['zip_code'])!==8) throw new InvalidArgumentException('CEP deve ter 8 dígitos.');
    foreach (['phone','mobile'] as $key) if ($result[$key]!=='' && !in_array(strlen($result[$key]),[10,11],true)) throw new InvalidArgumentException('Telefone deve ter 10 ou 11 dígitos.');
    if ($result['state']!=='' && !preg_match('/^[A-Za-z]{2}$/',$result['state'])) throw new InvalidArgumentException('UF inválida.');
    $result['state']=strtoupper($result['state']);
    $result['zip_code']=$result['zip_code'] ?: 0; $result['ie']=$result['ie'] ?: 0;
    if ((float)$result['ie']>2147483647) throw new InvalidArgumentException('Inscrição estadual excede o limite da tabela original.');
    return $result;
}
function add() {
    require_login(); global $customer;
    if (($_SERVER['REQUEST_METHOD'] ?? '')==='POST') {
        check_post(); $customer=is_array($_POST['customer'] ?? null)?$_POST['customer']:[];
        try { $data=customer_data($customer); $data['created']=$data['modified']=now_br(); if (save('customers',$data)) redirect('customers/index.php'); }
        catch (InvalidArgumentException $ex) { flash($ex->getMessage(),'danger'); }
    }
}
function edit() {
    require_login(); global $customer; $customer=load_record('customers',$_GET['id'] ?? null,'customers/index.php');
    if (($_SERVER['REQUEST_METHOD'] ?? '')==='POST') {
        check_post();
        try { $data=customer_data($_POST['customer'] ?? null); $data['modified']=now_br(); if (update('customers',$customer['id'],$data)) redirect('customers/index.php'); }
        catch (InvalidArgumentException $ex) { flash($ex->getMessage(),'danger'); }
    }
}
function delete($id = null) { require_login(); check_post(); $row=load_record('customers',$id,'customers/index.php'); remove('customers',$row['id']); redirect('customers/index.php'); }
