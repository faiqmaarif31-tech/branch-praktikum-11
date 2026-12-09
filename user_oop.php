<?php
require_once __DIR__.'/class/Form.php'; require_once __DIR__.'/class/Database.php';
$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $nama=trim((string)($_POST['nama']??'')); $email=trim((string)($_POST['email']??''));
 if($nama===''||!filter_var($email,FILTER_VALIDATE_EMAIL)) $message='Nama wajib diisi dan email harus valid.';
 else { try{$db=new Database('latihan_oop'); $message=$db->insertUser($nama,$email)?'Data berhasil disimpan.':'Data gagal disimpan.';}catch(Throwable $e){$message='Terjadi kesalahan. Periksa database latihan_oop dan tabel users.'; error_log($e->getMessage());} }
}
$form=new Form('user_oop.php','Simpan Pengguna'); $form->addField('nama','Nama Lengkap','text',[],['required'=>true]); $form->addField('email','Email','email',[],['required'=>true]);
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Integrasi Form dan Database</title><link rel="stylesheet" href="assets/css/style.css"></head><body><div class="container"><h1>Integrasi Form dan Database</h1><p><?=htmlspecialchars($message,ENT_QUOTES,'UTF-8')?></p><?php $form->displayForm($_POST); ?><p><a href="index.php">Kembali</a></p></div></body></html>
