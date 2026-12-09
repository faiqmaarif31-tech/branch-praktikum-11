<?php
$db=new Database('latihan_oop'); $cats=$db->fetchAll('kategori','nama'); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $judul=trim((string)($_POST['judul']??''));$isi=trim((string)($_POST['isi']??''));$kategori=(int)($_POST['kategori_id']??0);$status=(string)($_POST['status']??'Draft');$tag=trim((string)($_POST['tag']??''));
 if($judul===''||$isi==='')$error='Judul dan isi wajib diisi.'; else { $db->insert('artikel',['judul'=>$judul,'kategori_id'=>$kategori?:null,'status'=>$status,'tag'=>$tag,'isi'=>$isi]); header('Location: '.$baseUrl.'/artikel/index'); exit; }
}
?><section><h2>Tambah Artikel</h2><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?><form method="post"><label>Judul</label><input name="judul" required value="<?=e($_POST['judul']??'')?>"><label>Kategori</label><select name="kategori_id"><option value="0">Pilih kategori</option><?php foreach($cats as $cat): ?><option value="<?=(int)$cat['id']?>"><?=e($cat['nama'])?></option><?php endforeach; ?></select><label>Status</label><select name="status"><option>Draft</option><option>Publikasi</option></select><label>Tag</label><input name="tag" value="<?=e($_POST['tag']??'')?>"><label>Isi</label><textarea name="isi" rows="6" required><?=e($_POST['isi']??'')?></textarea><button type="submit">Simpan</button> <a href="<?= $baseUrl ?>/artikel/index">Kembali</a></form></section>
