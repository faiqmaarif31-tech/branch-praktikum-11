<?php
$pageTitle = 'Tambah Barang';
require_once __DIR__ . '/../../class/Database.php';
require_once __DIR__ . '/../../class/Form.php';
$db = new Database('latihan1'); $conn = $db->getConnection();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValid()) $error = 'Permintaan tidak valid. Muat ulang halaman dan coba lagi.';
    else {
        $nama=trim((string)($_POST['nama']??'')); $kategori=trim((string)($_POST['kategori']??''));
        $hargaJual=filter_var($_POST['harga_jual']??null,FILTER_VALIDATE_FLOAT); $hargaBeli=filter_var($_POST['harga_beli']??null,FILTER_VALIDATE_FLOAT); $stok=filter_var($_POST['stok']??null,FILTER_VALIDATE_INT);
        try {
            if($nama===''||$kategori===''||$hargaJual===false||$hargaBeli===false||$stok===false||$hargaJual<0||$hargaBeli<0||$stok<0) throw new RuntimeException('Lengkapi data dengan benar. Harga dan stok tidak boleh negatif.');
            $gambar=uploadGambar($_FILES['file_gambar']??[]);
            $stmt=mysqli_prepare($conn,'INSERT INTO data_barang (nama,kategori,harga_jual,harga_beli,stok,gambar) VALUES (?,?,?,?,?,?)');
            mysqli_stmt_bind_param($stmt,'ssddis',$nama,$kategori,$hargaJual,$hargaBeli,$stok,$gambar); mysqli_stmt_execute($stmt);
            $_SESSION['flash']='Data barang berhasil ditambahkan.'; redirect('user/list');
        } catch(Throwable $e) { $error=$e->getMessage(); }
    }
}
$form=new Form('index.php?page=user/add','Simpan Barang'); $form->setEnctype('multipart/form-data');
$form->addField('csrf_token','Token','hidden',[],['default'=>csrfToken()]);
$form->addField('nama','Nama Barang','text',[],['required'=>true,'default'=>$_POST['nama']??'']);
$form->addField('kategori','Kategori','select',['Komputer'=>'Komputer','Elektronik'=>'Elektronik','Hand Phone'=>'Hand Phone'],['required'=>true,'default'=>$_POST['kategori']??'Elektronik']);
$form->addField('harga_jual','Harga Jual','number',[],['required'=>true,'min'=>0,'step'=>1,'default'=>$_POST['harga_jual']??'']);
$form->addField('harga_beli','Harga Beli','number',[],['required'=>true,'min'=>0,'step'=>1,'default'=>$_POST['harga_beli']??'']);
$form->addField('stok','Stok','number',[],['required'=>true,'min'=>0,'step'=>1,'default'=>$_POST['stok']??'']);
$form->addField('file_gambar','File Gambar','file',[],['accept'=>'image/*']);
?>
<section><h2>Tambah Barang</h2><?php if($error!==''): ?><p class="error"><?=e($error)?></p><?php endif; ?><?php $form->displayForm(); ?><p><a href="index.php?page=user/list">Kembali</a></p></section>
