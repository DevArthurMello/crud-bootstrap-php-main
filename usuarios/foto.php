<?php
require_once __DIR__.'/functions.php';
$row=load_record('usuarios',$_GET['id'] ?? null,'usuarios/index.php');
$name=$row['foto'] ?? '';
if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|gif)$/D',$name) || !is_file(__DIR__.'/fotos/'.$name)) { redirect('usuarios/semimagem.svg'); }
$mime=['jpg'=>'image/jpeg','png'=>'image/png','gif'=>'image/gif'][pathinfo($name,PATHINFO_EXTENSION)];
header('Content-Type: '.$mime); header('X-Content-Type-Options: nosniff'); header('Cache-Control: private, no-store'); readfile(__DIR__.'/fotos/'.$name);
