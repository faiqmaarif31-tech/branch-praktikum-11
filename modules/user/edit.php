<?php
$pageTitle='Ubah Barang'; require_once __DIR__.'/../../class/Database.php'; require_once __DIR__.'/../../class/Form.php';
$db=new Database('latihan1');$conn=$db->getConnection();$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id||$id<1){http_response_code(404);require __DIR__.'/../../views/404.php';return;}
$stmt=mysqli_prepare($conn,'SELECT id_barang,nama,kategori,harga_jual,harga_beli,stok,gambar FROM data_barang WHERE id_barang=?');mysqli_stmt_bind_param($stmt,'i',$id);mysqli_stmt_execute($stmt);$data=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$data){http_response_code(404);require __DIR__.'/../../views/404.php';return;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!csrfValid())$error='Permintaan tidak valid. Muat ulang halaman dan coba lagi.';
 else{
  $nama=trim((string)($_POST['nama']??''));$kategori=trim((string)($_POST['kategori']??''));$hargaJual=filter_var($_POST['harga_jual']??null,FILTER_VALIDATE_FLOAT);$hargaBeli=filter_var($_POST['harga_beli']??null,FILTER_VALIDATE_FLOAT);$stok=filter_var($_POST['stok']??null,FILTER_VALIDATE_INT);
  try{
   if($nama===''||$kategori===''||$hargaJual===false||$hargaBeli===false||$stok===false||$hargaJual<0||$hargaBeli<0||$stok<0)throw new RuntimeException('Lengkapi data dengan benar. Harga dan stok tidak boleh negatif.');
   $gambarBaru=uploadGambar($_FILES['file_gambar']??[]);
   if($gambarBaru!==null){$stmt=mysqli_prepare($conn,'UPDATE data_barang SET nama=?,kategori=?,harga_jual=?,harga_beli=?,stok=?,gambar=? WHERE id_barang=?');mysqli_stmt_bind_param($stmt,'ssddisi',$nama,$kategori,$hargaJual,$hargaBeli,$stok,$gambarBaru,$id);}
   else{$stmt=mysqli_prepare($conn,'UPDATE data_barang SET nama=?,kategori=?,harga_jual=?,harga_beli=?,stok=? WHERE id_barang=?');mysqli_stmt_bind_param($stmt,'ssddii',$nama,$kategori,$hargaJual,$hargaBeli,$stok,$id);}
   mysqli_stmt_execute($stmt);$_SESSION['flash']='Data barang berhasil diperbarui.';redirect('user/list');
  }catch(Throwable $e){$error=$e->getMessage();}
 }
}
$form=new Form('index.php?page=user/edit&id='.(int)$id,'Simpan Perubahan');$form->setEnctype('multipart/form-data');
$form->addField('csrf_token','Token','hidden',[],['default'=>csrfToken()]);
$form->addField('nama','Nama Barang','text',[],['required'=>true,'default'=>$_POST['nama']??$data['nama']]);
$form->addField('kategori','Kategori','select',['Komputer'=>'Komputer','Elektronik'=>'Elektronik','Hand Phone'=>'Hand Phone'],['required'=>true,'default'=>$_POST['kategori']??$data['kategori']]);
$form->addField('harga_jual','Harga Jual','number',[],['required'=>true,'min'=>0,'default'=>$_POST['harga_jual']??$data['harga_jual']]);
$form->addField('harga_beli','Harga Beli','number',[],['required'=>true,'min'=>0,'default'=>$_POST['harga_beli']??$data['harga_beli']]);
$form->addField('stok','Stok','number',[],['required'=>true,'min'=>0,'default'=>$_POST['stok']??$data['stok']]);
$form->addField('file_gambar','File Gambar','file',[],['accept'=>'image/*']);
?>
<section><h2>Ubah Barang</h2><?php if($error!==''): ?><p class="error"><?=e($error)?></p><?php endif; ?><?php if(!empty($data['gambar'])): ?><p>Gambar saat ini: <img src="<?=e((string)$data['gambar'])?>" alt="Gambar barang" width="80"></p><?php endif; ?><?php $form->displayForm(); ?><p><a href="index.php?page=user/list">Kembali</a></p></section>
