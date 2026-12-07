<?php
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$db = new Database();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = $db->get('artikel', "id = $id");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'] ?? '';
    $isi = $_POST['isi'] ?? '';
    if ($db->update('artikel', ['judul' => $judul, 'isi' => $isi], "id = $id")) {
        header("Location: " . $base . "/artikel/index");
        exit;
    }
}
?>
<h2>Ubah Artikel</h2>
<?php
$form = new Form("", "Update Artikel");
$form->addField("judul", "Judul Artikel", "text", $data['judul'] ?? '');
$form->addField("isi", "Isi Artikel", "text", $data['isi'] ?? '');
$form->displayForm();
?>
