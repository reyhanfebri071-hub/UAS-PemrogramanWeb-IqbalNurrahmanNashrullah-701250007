<?php
session_start();
require_once __DIR__ . '/src/Pesanan.php';

/* ---------- Data menu (Object dari class MenuItem) ---------- */
$daftarMenu = [
    new MenuItem(1, 'Nasi Goreng Spesial', 'Makanan', 18000),
    new MenuItem(2, 'Mie Ayam Bakso',      'Makanan', 15000),
    new MenuItem(3, 'Ayam Geprek',         'Makanan', 17000),
    new MenuItem(4, 'Sate Ayam (10 tusuk)', 'Makanan', 22000),
    new MenuItem(5, 'Es Teh Manis',        'Minuman', 5000),
    new MenuItem(6, 'Es Jeruk',            'Minuman', 7000),
    new MenuItem(7, 'Kopi Susu',           'Minuman', 12000),
];

function cariMenu(array $daftar, int $id): ?MenuItem
{
    foreach ($daftar as $menu) {
        if ($menu->getId() === $id) {
            return $menu;
        }
    }
    return null;
}

$tipeValid = ['dine-in' => 'Dine In', 'takeaway' => 'Take Away', 'delivery' => 'Delivery'];

/* ---------- Proses input (POST) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi   = $_POST['aksi'] ?? '';
    $errors = [];

    if ($aksi === 'tambah') {
        $pelanggan = trim($_POST['pelanggan'] ?? '');
        $tipe      = $_POST['tipe'] ?? '';
        $idMenu    = (int) ($_POST['menu'] ?? 0);
        $jumlah    = (int) ($_POST['jumlah'] ?? 0);

        // Validasi 1: nama pelanggan wajib diisi
        if ($pelanggan === '') {
            $errors[] = 'Nama pelanggan wajib diisi.';
        }
        // Validasi 2: tipe pesanan harus salah satu pilihan yang valid
        if (!array_key_exists($tipe, $tipeValid)) {
            $errors[] = 'Tipe pesanan tidak valid.';
        }
        // Validasi 3: menu harus ada di daftar
        if (cariMenu($daftarMenu, $idMenu) === null) {
            $errors[] = 'Menu yang dipilih tidak ditemukan.';
        }
        // Validasi 4: jumlah 1 - 20
        if ($jumlah < 1 || $jumlah > 20) {
            $errors[] = 'Jumlah harus antara 1 sampai 20.';
        }

        if (empty($errors)) {
            $_SESSION['pelanggan'] = $pelanggan;
            $_SESSION['tipe']      = $tipe;
            $_SESSION['keranjang'][$idMenu] = ($_SESSION['keranjang'][$idMenu] ?? 0) + $jumlah;
            $_SESSION['sukses'] = 'Menu berhasil ditambahkan ke pesanan.';
        } else {
            $_SESSION['errors'] = $errors;
        }
    } elseif ($aksi === 'hapus') {
        $idHapus = (int) ($_POST['id'] ?? 0);
        unset($_SESSION['keranjang'][$idHapus]);
    } elseif ($aksi === 'reset') {
        unset($_SESSION['keranjang'], $_SESSION['pelanggan'], $_SESSION['tipe']);
    }

    header('Location: index.php');
    exit;
}

/* ---------- Susun objek Pesanan dari session ---------- */
$pesanan = new Pesanan($_SESSION['pelanggan'] ?? '-', $_SESSION['tipe'] ?? 'takeaway');
foreach (($_SESSION['keranjang'] ?? []) as $id => $jml) {
    $menu = cariMenu($daftarMenu, (int) $id);
    if ($menu !== null) {
        $pesanan->tambahItem($menu, (int) $jml);
    }
}

$errors = $_SESSION['errors'] ?? [];
$sukses = $_SESSION['sukses'] ?? '';
unset($_SESSION['errors'], $_SESSION['sukses']);

function e(string $teks): string { return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Pemesanan Makanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-success mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">🍽️ Sistem Pemesanan Makanan</span>
        <span class="text-white-50 small">UAS Pemrograman Web 2 – Iqbal Nurrahman Nashrullah (701250007)</span>
    </div>
</nav>

<div class="container pb-5">
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-danger py-2"><?= e($err) ?></div>
    <?php endforeach; ?>
    <?php if ($sukses !== ''): ?>
        <div class="alert alert-success py-2"><?= e($sukses) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- INPUT -->
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">1. Input Pesanan</div>
                <div class="card-body">
                    <form method="post">
                        <input type="hidden" name="aksi" value="tambah">
                        <div class="mb-3">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text" name="pelanggan" class="form-control"
                                   value="<?= e($_SESSION['pelanggan'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tipe Pesanan</label>
                            <select name="tipe" class="form-select">
                                <?php foreach ($tipeValid as $kode => $label): ?>
                                    <option value="<?= $kode ?>" <?= ($pesanan->getTipe() === $kode) ? 'selected' : '' ?>>
                                        <?= $label ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Menu</label>
                            <select name="menu" class="form-select">
                                <?php foreach ($daftarMenu as $m): ?>
                                    <option value="<?= $m->getId() ?>">
                                        <?= e($m->getNama()) ?> – <?= $m->getHargaFormat() ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" value="1" min="1" max="20">
                        </div>
                        <button class="btn btn-success w-100">Tambah ke Pesanan</button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm mt-4">
                <div class="card-header fw-bold">Daftar Menu</div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($daftarMenu as $m): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><?= e($m->getNama()) ?> <span class="badge text-bg-secondary"><?= e($m->getKategori()) ?></span></span>
                            <span><?= $m->getHargaFormat() ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- OUTPUT -->
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">2. Output – Rincian Pesanan</div>
                <div class="card-body">
                    <?php if (count($pesanan->getItems()) === 0): ?>
                        <p class="text-muted mb-0">Belum ada pesanan. Silakan tambahkan menu.</p>
                    <?php else: ?>
                        <p class="mb-1"><strong>Pelanggan:</strong> <?= e($pesanan->getPelanggan()) ?></p>
                        <p><strong>Tipe:</strong> <?= e($tipeValid[$pesanan->getTipe()]) ?></p>

                        <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr><th>#</th><th>Menu</th><th class="text-end">Harga</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th><th></th></tr>
                            </thead>
                            <tbody>
                            <?php $no = 1; foreach ($pesanan->getItems() as $item): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= e($item->getMenu()->getNama()) ?></td>
                                    <td class="text-end"><?= $item->getMenu()->getHargaFormat() ?></td>
                                    <td class="text-center"><?= $item->getJumlah() ?></td>
                                    <td class="text-end"><?= Pesanan::rupiah($item->getSubtotal()) ?></td>
                                    <td>
                                        <form method="post" class="m-0">
                                            <input type="hidden" name="aksi" value="hapus">
                                            <input type="hidden" name="id" value="<?= $item->getMenu()->getId() ?>">
                                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between"><span>Subtotal</span><span><?= Pesanan::rupiah($pesanan->hitungSubtotal()) ?></span></div>
                        <div class="d-flex justify-content-between text-success">
                            <span>Diskon (<?= $pesanan->getPersenDiskon() ?>%)</span>
                            <span>- <?= Pesanan::rupiah($pesanan->hitungDiskon()) ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><?= e($pesanan->getLabelBiaya()) ?></span>
                            <span><?= Pesanan::rupiah($pesanan->hitungBiayaTambahan()) ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fs-5 fw-bold">
                            <span>TOTAL BAYAR</span><span><?= Pesanan::rupiah($pesanan->hitungTotal()) ?></span>
                        </div>

                        <form method="post" class="mt-3">
                            <input type="hidden" name="aksi" value="reset">
                            <button class="btn btn-outline-secondary">Reset Pesanan</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
