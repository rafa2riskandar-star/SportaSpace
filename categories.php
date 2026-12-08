<?php
require __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/db.php';
wajibAdmin();

$pdo = db();
$map = sportColumnMap($pdo);
$errors = [];
$old = ['name' => '', 'description' => '', 'icon' => '🏅', 'status' => 'Aktif'];
$editingId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? 'save');
    if (!csrfValid($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        try {
            if ($action === 'delete') {
                $id = (int) ($_POST['id'] ?? 0);
                if ($id <= 0) {
                    throw new RuntimeException('ID kategori tidak valid.');
                }
                $delete = $pdo->prepare('DELETE FROM sports WHERE ' . dbIdentifier($map['id']) . ' = :id');
                $delete->execute(['id' => $id]);
                setFlash('Kategori olahraga berhasil dihapus.');
                redirect('categories.php');
            }

            $old['name'] = trim((string) ($_POST['name'] ?? ''));
            $old['description'] = trim((string) ($_POST['description'] ?? ''));
            $old['icon'] = trim((string) ($_POST['icon'] ?? ''));
            $old['status'] = (string) ($_POST['status'] ?? 'Aktif');

            if ($old['name'] === '') {
                $errors[] = 'Nama kategori wajib diisi.';
            } elseif (mb_strlen($old['name']) > 100) {
                $errors[] = 'Nama kategori maksimal 100 karakter.';
            }
            if (!in_array($old['status'], ['Aktif', 'Nonaktif'], true)) {
                $errors[] = 'Status kategori tidak valid.';
            }

            if (!$errors) {
                $values = [$map['name'] => $old['name']];
                if ($map['description']) {
                    $values[$map['description']] = $old['description'];
                }
                if ($map['icon']) {
                    $values[$map['icon']] = $old['icon'] !== '' ? $old['icon'] : '🏅';
                }
                if ($map['status']) {
                    $values[$map['status']] = sportStatusValue($pdo, $map['status'], $old['status'] === 'Aktif');
                }
                if ($map['updated']) {
                    $values[$map['updated']] = date('Y-m-d H:i:s');
                }
                if ($action !== 'update' && $map['created']) {
                    $values[$map['created']] = date('Y-m-d H:i:s');
                }

                if ($action === 'update') {
                    $id = (int) ($_POST['id'] ?? 0);
                    if ($id <= 0) {
                        throw new RuntimeException('ID kategori tidak valid.');
                    }
                    $sets = [];
                    $params = ['id' => $id];
                    $index = 0;
                    foreach ($values as $column => $value) {
                        $placeholder = 'v' . $index++;
                        $sets[] = dbIdentifier($column) . ' = :' . $placeholder;
                        $params[$placeholder] = $value;
                    }
                    $sql = 'UPDATE sports SET ' . implode(', ', $sets) . ' WHERE ' . dbIdentifier($map['id']) . ' = :id';
                    $statement = $pdo->prepare($sql);
                    $statement->execute($params);
                    setFlash('Kategori olahraga berhasil diperbarui.');
                } else {
                    $columns = [];
                    $placeholders = [];
                    $params = [];
                    $index = 0;
                    foreach ($values as $column => $value) {
                        $placeholder = 'v' . $index++;
                        $columns[] = dbIdentifier($column);
                        $placeholders[] = ':' . $placeholder;
                        $params[$placeholder] = $value;
                    }
                    $sql = 'INSERT INTO sports (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')';
                    $statement = $pdo->prepare($sql);
                    $statement->execute($params);
                    setFlash('Kategori olahraga berhasil ditambahkan.');
                }
                redirect('categories.php');
            }
        } catch (PDOException $error) {
            if ($action === 'delete' && str_contains($error->getMessage(), 'constraint')) {
                $errors[] = 'Kategori tidak dapat dihapus karena masih dipakai oleh data lapangan. Ubah statusnya menjadi Nonaktif.';
            } else {
                $errors[] = 'Perubahan data gagal. Periksa kolom wajib pada tabel sports. Detail: ' . $error->getMessage();
            }
        } catch (Throwable $error) {
            $errors[] = $error->getMessage();
        }
    }
}

$editRecord = null;
if ($editingId > 0) {
    $find = $pdo->prepare('SELECT * FROM sports WHERE ' . dbIdentifier($map['id']) . ' = :id LIMIT 1');
    $find->execute(['id' => $editingId]);
    $editRecord = $find->fetch() ?: null;
    if ($editRecord) {
        $old['name'] = (string) ($editRecord[$map['name']] ?? '');
        $old['description'] = $map['description'] ? (string) ($editRecord[$map['description']] ?? '') : '';
        $old['icon'] = $map['icon'] ? (string) ($editRecord[$map['icon']] ?? '🏅') : '🏅';
        $old['status'] = $map['status'] && !sportIsActive($editRecord[$map['status']] ?? '') ? 'Nonaktif' : 'Aktif';
    } else {
        $editingId = 0;
    }
}

$records = $pdo->query('SELECT * FROM sports ORDER BY ' . dbIdentifier($map['id']) . ' DESC')->fetchAll();
$search = trim((string) ($_GET['q'] ?? ''));
if ($search !== '') {
    $records = array_values(array_filter($records, static function (array $row) use ($map, $search): bool {
        $haystack = (string) ($row[$map['name']] ?? '') . ' ';
        if ($map['description']) {
            $haystack .= (string) ($row[$map['description']] ?? '');
        }
        return mb_stripos($haystack, $search) !== false;
    }));
}

$flash = ambilFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="utf-8"/>
 <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
 <title>Kategori Olahraga — SportaSpace Admin</title>
 <link href="https://fonts.googleapis.com" rel="preconnect"/>
 <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
 <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
 <link href="styles.css" rel="stylesheet"/>
 <link href="admin.css" rel="stylesheet"/>
</head>
<body class="admin-body">
 <aside class="admin-sidebar">
  <a class="brand admin-brand" href="index.php"><span class="brand-mark">S</span><span>Sporta<span class="brand-light">Space</span></span></a>
  <p class="sidebar-label">MENU UTAMA</p>
  <a class="side-link" href="admin.php"><span>▦</span>Dashboard</a>
  <a class="side-link active" href="categories.php"><span>◈</span>Kategori Olahraga <b><?= count($records) ?></b></a>
  <a class="side-link" href="transactions.php"><span>▤</span>Transaksi</a>
  <div class="sidebar-bottom">
   <div class="admin-user"><div class="avatar">AD</div><div><strong><?= e(namaPengguna()) ?></strong><small>Administrator</small></div></div>
   <a class="back-site" href="index.php">&larr; Kembali ke Website</a>
   <form action="logout.php" method="post"><button class="back-site logout-link" type="submit">Keluar</button></form>
  </div>
 </aside>
 <div class="admin-shell">
  <header class="admin-topbar">
   <div class="admin-crumb"><a href="admin.php">Dashboard</a><span>/</span><strong>Kategori Olahraga</strong></div>
   <div class="topbar-right"><span class="live-dot"></span><span>Data tersimpan di database</span><div class="avatar">AD</div></div>
  </header>
  <main class="admin-main">
   <div class="page-heading">
    <div><span class="eyebrow">DATA MASTER</span><h1>Kategori Olahraga</h1><p>Tambah, lihat, ubah, dan hapus kategori olahraga.</p></div>
    <a class="btn btn-primary" href="#form-kategori">＋ Tambah Kategori</a>
   </div>

   <?php if ($flash): ?><div class="notice-box"><strong><?= e($flash['pesan']) ?></strong></div><?php endif; ?>
   <?php if ($errors): ?><div class="notice-box"><strong>Data belum berhasil diproses</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

   <section class="admin-card">
    <div class="table-toolbar">
     <form action="categories.php" method="get" class="search-box"><span>⌕</span><input aria-label="Cari kategori" name="q" placeholder="Cari kategori..." type="search" value="<?= e($search) ?>"/><button class="btn btn-primary" type="submit">Cari</button></form>
     <span class="table-count"><?= count($records) ?> kategori</span>
    </div>
    <div class="table-wrap">
     <table>
      <thead><tr><th>KATEGORI</th><th>DESKRIPSI</th><th>STATUS</th><th>AKSI</th></tr></thead>
      <tbody>
       <?php if (!$records): ?>
        <tr><td colspan="4">Belum ada data kategori olahraga.</td></tr>
       <?php else: foreach ($records as $record):
        $recordId = (int) ($record[$map['id']] ?? 0);
        $active = !$map['status'] || sportIsActive($record[$map['status']] ?? '');
       ?>
        <tr>
         <td><span class="category-icon-cell"><?= e($map['icon'] ? (string) ($record[$map['icon']] ?? '🏅') : '🏅') ?></span><span class="table-main"><?= e((string) ($record[$map['name']] ?? '')) ?></span></td>
         <td><?= e($map['description'] ? (string) ($record[$map['description']] ?? '') : '—') ?></td>
         <td><span class="status-badge <?= $active ? 'status-lunas' : 'status-pending' ?>"><?= $active ? 'Aktif' : 'Nonaktif' ?></span></td>
         <td><div class="row-actions">
          <a class="action-btn" href="categories.php?edit=<?= $recordId ?>#form-kategori" aria-label="Edit kategori">✎</a>
          <form action="categories.php" method="post" onsubmit="return confirm('Hapus kategori ini?')">
           <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/>
           <input type="hidden" name="action" value="delete"/>
           <input type="hidden" name="id" value="<?= $recordId ?>"/>
           <button class="action-btn delete" type="submit" aria-label="Hapus kategori">⌫</button>
          </form>
         </div></td>
        </tr>
       <?php endforeach; endif; ?>
      </tbody>
     </table>
    </div>
   </section>

   <section class="admin-card form-preview" id="form-kategori">
    <div class="card-heading"><div><h2><?= $editingId > 0 ? 'Edit Kategori Olahraga' : 'Tambah Kategori Olahraga' ?></h2><p>Formulir ini menyimpan perubahan langsung ke tabel <code>sports</code>.</p></div></div>
    <form action="categories.php<?= $editingId > 0 ? '?edit=' . $editingId . '#form-kategori' : '#form-kategori' ?>" method="post">
     <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"/>
     <input type="hidden" name="action" value="<?= $editingId > 0 ? 'update' : 'create' ?>"/>
     <?php if ($editingId > 0): ?><input type="hidden" name="id" value="<?= $editingId ?>"/><?php endif; ?>
     <div class="dialog-form-grid">
      <label class="form-label">Nama Kategori
       <input class="control" name="name" maxlength="100" placeholder="Contoh: Futsal" type="text" value="<?= e($old['name']) ?>" required/>
      </label>
      <label class="form-label">Ikon / Emoji
       <input class="control" name="icon" maxlength="30" placeholder="⚽" type="text" value="<?= e($old['icon']) ?>"/>
      </label>
      <label class="form-label form-label-full">Deskripsi
       <input class="control" name="description" placeholder="Deskripsi singkat kategori" type="text" value="<?= e($old['description']) ?>"/>
      </label>
      <label class="form-label form-label-full">Status
       <select class="control" name="status"><option value="Aktif"<?= $old['status'] === 'Aktif' ? ' selected' : '' ?>>Aktif</option><option value="Nonaktif"<?= $old['status'] === 'Nonaktif' ? ' selected' : '' ?>>Nonaktif</option></select>
      </label>
     </div>
     <div class="dialog-actions">
      <?php if ($editingId > 0): ?><a class="btn btn-cancel" href="categories.php">Batal Edit</a><?php else: ?><button class="btn btn-cancel" type="reset">Reset Form</button><?php endif; ?>
      <button class="btn btn-primary" type="submit"><?= $editingId > 0 ? 'Simpan Perubahan' : 'Tambah Kategori' ?></button>
     </div>
    </form>
   </section>
  </main>
 </div>
</body>
</html>
