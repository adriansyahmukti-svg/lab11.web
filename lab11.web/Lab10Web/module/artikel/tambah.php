<?php
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$db = new Database();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'] ?? '';
    $isi = $_POST['isi'] ?? '';
    if ($db->insert('artikel', ['judul' => $judul, 'isi' => $isi])) {
        header("Location: " . $base . "/artikel/index");
        exit;
    }
}
?>
<h2>Tambah Artikel</h2>
<?php
$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel");
$form->addField("isi", "Isi Artikel");
$form->displayForm();
?>
