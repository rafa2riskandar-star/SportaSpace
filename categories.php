<?php
// Menjaga tautan lama agar tetap menuju modul kategori yang baru.
$idEdit = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
if ($idEdit && $idEdit > 0) {
    header('Location: kategori/kategori-edit.php?id=' . $idEdit);
} else {
    header('Location: kategori/kategori.php');
}
exit;
