<?php
// API original: find, find_all, save, update, remove; agora com parâmetros preparados.
function open_database() {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT);
    $conn->set_charset('utf8mb4');
    return $conn;
}
function close_database($conn) { if ($conn instanceof mysqli) $conn->close(); }
function db_columns($table) {
    $schema = [
        'customers'=>['id','name','cpf_cnpj','birthdate','address','hood','zip_code','city','state','phone','mobile','ie','created','modified'],
        'animais'=>['id','customer_id','nome','especie','raca','sexo','nascimento','created','modified'],
        'usuarios'=>['id','nome','user','password','foto','nivel']
    ];
    if (!isset($schema[$table])) throw new InvalidArgumentException('Tabela inválida.');
    return $schema[$table];
}
function db_query($sql, $params = []) {
    $db = null; $stmt = null;
    try {
        $db = open_database(); $stmt = $db->prepare($sql);
        if ($params) $stmt->bind_param(str_repeat('s', count($params)), ...$params);
        $stmt->execute();
        if ($stmt->field_count) return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        return $stmt->affected_rows;
    } finally { if ($stmt) $stmt->close(); if ($db) close_database($db); }
}
function find($table = null, $id = null) {
    db_columns($table);
    if ($id === null) return db_query("SELECT * FROM `$table` ORDER BY id DESC");
    return db_query("SELECT * FROM `$table` WHERE id = ?", [(int)$id])[0] ?? null;
}
function find_all($table) { return find($table); }
// Busca conforme a referência da aula, sem aceitar SQL vindo do formulário.
function filter($table = null, $p = null, $column = null) {
    $columns = db_columns($table);
    $column = $column ?? ($table === 'customers' ? 'name' : 'nome');
    if (!in_array($column,$columns,true) || $column === 'password') throw new InvalidArgumentException('Campo inválido.');
    return db_query("SELECT * FROM `$table` WHERE `$column` LIKE ? ORDER BY id DESC", ['%' . (string)$p . '%']);
}
function db_data($table, $data) {
    $allowed = db_columns($table); $clean = [];
    foreach ($data as $key=>$value) {
        $key = trim($key,"'");
        if ($key !== 'id' && in_array($key,$allowed,true) && (is_scalar($value) || $value === null)) $clean[$key] = $value;
    }
    if (!$clean) throw new InvalidArgumentException('Dados vazios.');
    return $clean;
}
function db_error($e) {
    error_log($e->getMessage());
    flash('Não foi possível realizar a operação. Verifique os dados e vínculos do registro.', 'danger');
    return false;
}
function save($table = null, $data = null) {
    try {
        $data = db_data($table,$data); $cols = '`'.implode('`,`',array_keys($data)).'`';
        $marks = implode(',',array_fill(0,count($data),'?'));
        db_query("INSERT INTO `$table` ($cols) VALUES ($marks)",array_values($data));
        flash('Registro cadastrado com sucesso!', 'success'); return true;
    } catch (Throwable $e) { return db_error($e); }
}
function update($table = null, $id = 0, $data = null) {
    try {
        $data = db_data($table,$data); $items = implode(',',array_map(fn($key)=>"`$key` = ?",array_keys($data)));
        db_query("UPDATE `$table` SET $items WHERE id = ?",array_merge(array_values($data),[(int)$id]));
        flash('Registro atualizado com sucesso!', 'success'); return true;
    } catch (Throwable $e) { return db_error($e); }
}
function remove($table = null, $id = null) {
    try {
        db_columns($table);
        if (!db_query("DELETE FROM `$table` WHERE id = ?",[(int)$id])) { flash('Registro não encontrado.','danger'); return false; }
        flash('Registro removido com sucesso!', 'success'); return true;
    } catch (Throwable $e) { return db_error($e); }
}
