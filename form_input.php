<?php
require_once __DIR__.'/class/Form.php';
$form=new Form('form_process.php','Kirim Data Mahasiswa');
$form->addField('nama','Nama Lengkap','text',[],['required'=>true]);
$form->addField('email','Email','email',[],['required'=>true]);
$form->addField('pass','Password','password',[],['required'=>true]);
$form->addField('tanggal_lahir','Tanggal Lahir','date',[],['required'=>true]);
$form->addField('jenis_kelamin','Jenis Kelamin','radio',['L'=>'Laki-laki','P'=>'Perempuan'],['required'=>true]);
$form->addField('agama','Agama','select',['Islam'=>'Islam','Kristen'=>'Kristen','Katolik'=>'Katolik','Hindu'=>'Hindu','Budha'=>'Budha'],['default'=>'Islam','required'=>true]);
$form->addField('hobi','Hobi','checkbox',['Membaca'=>'Membaca','Coding'=>'Coding','Traveling'=>'Traveling']);
$form->addField('alamat','Alamat Lengkap','textarea',[],['default'=>'Indonesia']);
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Form Input Mahasiswa</title><link rel="stylesheet" href="assets/css/style.css"></head><body><div class="container"><h1>Form Input Mahasiswa (Class Form)</h1><?php $form->displayForm(); ?><p><a href="index.php">Kembali ke aplikasi</a></p></div></body></html>
