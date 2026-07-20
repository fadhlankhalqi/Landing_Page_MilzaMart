<?php
session_start();

// --- CONFIGURATION ---
define('ADMIN_PASSWORD', 'admin123'); // Ganti kata sandi ini untuk keamanan tambahan
$promoFile = __DIR__ . '/promos.json';
$testimonialFile = __DIR__ . '/testimonials.json';
$uploadDir = __DIR__ . '/assets/images/';

// Ensure upload directory exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Generate CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';
$messageType = '';

// --- HANDLE LOGIN ---
if (isset($_POST['login_password'])) {
    if ($_POST['login_password'] === ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $message = "Kata sandi salah!";
        $messageType = "danger";
    }
}

// --- HANDLE LOGOUT ---
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_logged_in']);
    header("Location: admin_promo.php");
    exit;
}

$isLoggedIn = $_SESSION['admin_logged_in'] ?? false;

// If logged in, process actions
if ($isLoggedIn) {
    // 1. Load promos data safely
    $promos = [];
    if (file_exists($promoFile)) {
        $jsonContent = file_get_contents($promoFile);
        $promos = json_decode($jsonContent, true) ?? [];
    }

    // 2. Load testimonials data safely
    $testimonials = [];
    if (file_exists($testimonialFile)) {
        $jsonContent = file_get_contents($testimonialFile);
        $testimonials = json_decode($jsonContent, true) ?? [];
    }

    // --- HANDLE PROMO DELETE ACTION ---
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
        // Validate CSRF Token
        $token = $_GET['token'] ?? '';
        if ($token !== $_SESSION['csrf_token']) {
            die("Validasi keamanan CSRF gagal. Silakan muat ulang halaman.");
        }

        $deleteId = (int)$_GET['id'];
        $filteredPromos = [];
        $imageToDelete = '';

        foreach ($promos as $item) {
            if ($item['id'] === $deleteId) {
                $imageToDelete = $item['image'];
            } else {
                $filteredPromos[] = $item;
            }
        }

        $promos = $filteredPromos;

        // Save back to JSON
        if (file_put_contents($promoFile, json_encode($promos, JSON_PRETTY_PRINT))) {
            // Try to delete the local image file if it exists and is stored locally
            if ($imageToDelete && strpos($imageToDelete, 'assets/images/') === 0) {
                $fullImagePath = __DIR__ . '/' . $imageToDelete;
                $realPath = realpath($fullImagePath);
                if ($realPath && strpos($realPath, realpath($uploadDir)) === 0 && file_exists($realPath)) {
                    @unlink($realPath);
                }
            }
            $message = "Promo berhasil dihapus!";
            $messageType = "success";
        } else {
            $message = "Gagal menghapus promo.";
            $messageType = "danger";
        }
    }

    // --- HANDLE PROMO ADD ACTION ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
        // Validate CSRF Token
        $token = $_POST['csrf_token'] ?? '';
        if ($token !== $_SESSION['csrf_token']) {
            die("Validasi keamanan CSRF gagal. Silakan muat ulang halaman.");
        }

        $name = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8');
        $category = htmlspecialchars(trim($_POST['category'] ?? 'sembako'), ENT_QUOTES, 'UTF-8');
        $normalPrice = (int)($_POST['normal_price'] ?? 0);
        $promoPrice = (int)($_POST['promo_price'] ?? 0);
        $description = htmlspecialchars(trim($_POST['description'] ?? ''), ENT_QUOTES, 'UTF-8');
        
        // Calculate discount percentage automatically
        $discount = "Promo";
        if ($normalPrice > 0 && $promoPrice > 0 && $normalPrice > $promoPrice) {
            $pct = round((($normalPrice - $promoPrice) / $normalPrice) * 100);
            $discount = "$pct%";
        }

        $imageUrl = '';

        // Handle File Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileName = $_FILES['image']['name'];
            $fileSize = $_FILES['image']['size'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            // Security Checks:
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $maxFileSize = 2 * 1024 * 1024; // 2MB max

            if (!in_array($fileExtension, $allowedExtensions)) {
                $message = "Format file gambar tidak diperbolehkan. Hanya JPG, JPEG, PNG, WEBP, GIF.";
                $messageType = "danger";
            }
            else if ($fileSize > $maxFileSize) {
                $message = "Ukuran file terlalu besar. Maksimum 2 MB.";
                $messageType = "danger";
            }
            else {
                $imgInfo = @getimagesize($fileTmpPath);
                if ($imgInfo === false) {
                    $message = "File yang diunggah bukan merupakan file gambar yang valid.";
                    $messageType = "danger";
                } else {
                    $newFileName = time() . '_' . bin2hex(random_bytes(8)) . '.' . $fileExtension;
                    $destPath = $uploadDir . $newFileName;

                    if (move_uploaded_file($fileTmpPath, $destPath)) {
                        $imageUrl = 'assets/images/' . $newFileName;
                    } else {
                        $message = "Gagal memindahkan file gambar produk.";
                        $messageType = "danger";
                    }
                }
            }
        } else {
            $rawUrl = trim($_POST['image_url'] ?? 'assets/hero_groceries.png');
            $imageUrl = filter_var($rawUrl, FILTER_SANITIZE_URL);
            if (empty($imageUrl)) {
                $imageUrl = 'assets/hero_groceries.png';
            }
        }

        if ($name && $promoPrice > 0 && !$message) {
            $nextId = 1;
            if (count($promos) > 0) {
                $ids = array_column($promos, 'id');
                $nextId = max($ids) + 1;
            }

            $newPromo = [
                "id" => $nextId,
                "name" => $name,
                "category" => $category,
                "normal_price" => $normalPrice,
                "promo_price" => $promoPrice,
                "discount" => $discount,
                "image" => $imageUrl,
                "description" => $description
            ];

            $promos[] = $newPromo;

            if (file_put_contents($promoFile, json_encode($promos, JSON_PRETTY_PRINT))) {
                $message = "Promo baru berhasil ditambahkan!";
                $messageType = "success";
                $_POST = [];
            } else {
                $message = "Gagal menyimpan data promo ke JSON.";
                $messageType = "danger";
            }
        } else if (!$message) {
            $message = "Harap isi nama produk dan harga promo dengan benar.";
            $messageType = "danger";
        }
    }

    // --- HANDLE TESTIMONIAL APPROVE ACTION ---
    if (isset($_GET['action']) && $_GET['action'] === 'approve_testimonial' && isset($_GET['id'])) {
        $token = $_GET['token'] ?? '';
        if ($token !== $_SESSION['csrf_token']) {
            die("Validasi keamanan CSRF gagal. Silakan muat ulang halaman.");
        }

        $approveId = (int)$_GET['id'];
        $found = false;
        foreach ($testimonials as &$item) {
            if ($item['id'] === $approveId) {
                $item['status'] = 'approved';
                $found = true;
                break;
            }
        }

        if ($found && file_put_contents($testimonialFile, json_encode($testimonials, JSON_PRETTY_PRINT))) {
            $message = "Ulasan berhasil disetujui dan dipublikasikan!";
            $messageType = "success";
        } else {
            $message = "Gagal menyetujui ulasan.";
            $messageType = "danger";
        }
    }

    // --- HANDLE TESTIMONIAL DELETE ACTION ---
    if (isset($_GET['action']) && $_GET['action'] === 'delete_testimonial' && isset($_GET['id'])) {
        $token = $_GET['token'] ?? '';
        if ($token !== $_SESSION['csrf_token']) {
            die("Validasi keamanan CSRF gagal. Silakan muat ulang halaman.");
        }

        $deleteId = (int)$_GET['id'];
        $filtered = [];
        foreach ($testimonials as $item) {
            if ($item['id'] !== $deleteId) {
                $filtered[] = $item;
            }
        }
        $testimonials = $filtered;

        if (file_put_contents($testimonialFile, json_encode($testimonials, JSON_PRETTY_PRINT))) {
            $message = "Ulasan berhasil dihapus.";
            $messageType = "success";
        } else {
            $message = "Gagal menghapus ulasan.";
            $messageType = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Promo - Milza Mart</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --color-primary: #e67817;
            --color-primary-dark: #c2410c;
            --color-accent: #2596be;
            --color-bg: #f1f5f9;
            --color-text-dark: #0f172a;
            --color-border: #e2e8f0;
            --font-primary: 'Jost', sans-serif;
            --font-heading: 'Bricolage Grotesque', sans-serif;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: var(--font-primary);
            background-color: var(--color-bg);
            color: var(--color-text-dark);
            padding: 40px 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
            border-bottom: 2px solid var(--color-border);
            padding-bottom: 20px;
        }

        h1 {
            font-family: var(--font-heading);
            font-weight: 800;
            font-size: 2rem;
        }
        h1 span { color: var(--color-primary); }

        .btn-view-site {
            background-color: var(--color-accent);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            transition: opacity 0.2s;
        }
        .btn-view-site:hover { opacity: 0.9; }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
            font-weight: 600;
        }
        .alert-success { background-color: #d1fae5; color: #065f46; }
        .alert-danger { background-color: #fee2e2; color: #991b1b; }

        .admin-grid {
            display: grid;
            grid-template-columns: 1.2fr 1.8fr;
            gap: 30px;
        }

        @media (max-width: 768px) {
            .admin-grid { grid-template-columns: 1fr; }
        }

        .card {
            background-color: white;
            border-radius: 12px;
            padding: 30px;
            border: 1px solid var(--color-border);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        .card h2 {
            font-family: var(--font-heading);
            font-size: 1.4rem;
            margin-bottom: 20px;
            color: var(--color-primary-dark);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--color-border);
            border-radius: 8px;
            font-family: var(--font-primary);
            font-size: 0.95rem;
            outline: none;
        }
        .form-control:focus {
            border-color: var(--color-primary);
        }

        .btn-submit {
            background-color: var(--color-primary);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.2s;
            border: none;
        }
        .btn-submit:hover { background-color: var(--color-primary-dark); }

        /* PROMO LIST TABLE */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid var(--color-border);
        }

        th {
            font-weight: 700;
            background-color: #f8fafc;
        }

        .product-thumb {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
        }

        .price-normal {
            text-decoration: line-through;
            color: #94a3b8;
            font-size: 0.85rem;
        }

        .price-promo {
            font-weight: 700;
            color: var(--color-primary-dark);
        }

        .badge-discount {
            background-color: #ffedd5;
            color: #c2410c;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .btn-delete {
            background-color: #ef4444;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 700;
            transition: background-color 0.2s;
        }
        .btn-delete:hover { background-color: #b91c1c; }

        .btn-approve {
            background-color: #10b981;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 700;
            transition: background-color 0.2s;
            margin-right: 5px;
        }
        .btn-approve:hover { background-color: #059669; }

        .badge-status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .badge-approved {
            background-color: #d1fae5;
            color: #065f46;
        }
        .badge-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        
        .empty-state {
            text-align: center;
            color: #64748b;
            padding: 30px 0;
        }

        /* LOGIN SCREEN */
        .login-card {
            max-width: 400px;
            margin: 100px auto 0 auto;
        }
        .btn-logout {
            background-color: #f1f5f9;
            color: #475569;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 700;
            border: 1px solid #cbd5e1;
        }
        .btn-logout:hover {
            background-color: #e2e8f0;
        }
    </style>
</head>
<body>

<div class="container">
    <?php if (!$isLoggedIn): ?>
        <!-- LAYAR LOGIN -->
        <div class="card login-card">
            <h2 style="text-align: center;">Login Admin <span>Milza Mart</span></h2>
            
            <?php if ($message): ?>
                <div class="alert alert-danger" style="padding: 10px; margin-bottom: 15px;">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label for="login_password">Kata Sandi Akses</label>
                    <input type="password" id="login_password" name="login_password" class="form-control" placeholder="Masukkan password admin" required autofocus>
                </div>
                <button type="submit" class="btn-submit">Masuk ke Dasbor</button>
            </form>
            <p style="text-align: center; font-size: 0.8rem; color: #64748b; margin-top: 15px;">
                Secured by OWASP Security Check
            </p>
        </div>

    <?php else: ?>
        <!-- DASBOR UTAMA ADMIN -->
        <header>
            <div>
                <h1>Kelola Promo & Ulasan <span>Milza Mart</span></h1>
                <p>Form Penginputan & Manajemen Data Tanpa Database</p>
            </div>
            <div style="display: flex; gap: 10px; align-items: center;">
                <a href="index.html" target="_blank" class="btn-view-site">Buka Landing Page</a>
                <a href="../milzamart_web/" target="_blank" class="btn-view-site" style="background-color: var(--color-primary);">Aplikasi Kasir (Login)</a>
                <a href="?action=logout" class="btn-logout">Keluar (Logout)</a>
            </div>
        </header>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="admin-grid">
            <!-- FORM TAMBAH PROMO -->
            <div class="card">
                <h2>Tambah Promo Baru</h2>
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

                    <div class="form-group">
                        <label for="name">Nama Produk</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Contoh: Minyak Goreng Bimoli 2L" required>
                    </div>

                    <div class="form-group">
                        <label for="category">Kategori</label>
                        <select id="category" name="category" class="form-control">
                            <option value="sembako">Sembako / Kebutuhan Pokok</option>
                            <option value="makanan">Makanan / Snack</option>
                            <option value="minuman">Minuman Segar</option>
                            <option value="kebersihan">Kebersihan / Kebersihan Rumah</option>
                            <option value="lainnya">Lain-lain</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="normal_price">Harga Normal (Coret) - Rp</label>
                        <input type="number" id="normal_price" name="normal_price" class="form-control" placeholder="Contoh: 38500" required>
                    </div>

                    <div class="form-group">
                        <label for="promo_price">Harga Promo - Rp</label>
                        <input type="number" id="promo_price" name="promo_price" class="form-control" placeholder="Contoh: 32900" required>
                    </div>

                    <div class="form-group">
                        <label for="image">Foto Produk (Upload File)</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        <p style="font-size: 0.75rem; color: #64748b; margin-top: 4px;">Pilih file foto (JPG, JPEG, PNG, WEBP, GIF - Maks. 2MB).</p>
                    </div>

                    <div class="form-group">
                        <label for="image_url">Atau URL Gambar Eksternal (Opsional)</label>
                        <input type="text" id="image_url" name="image_url" class="form-control" placeholder="Isi jika tidak upload file (https://...)">
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi Singkat</label>
                        <textarea id="description" name="description" class="form-control" rows="3" placeholder="Deskripsi atau info tambahan..."></textarea>
                    </div>

                    <button type="submit" class="btn-submit">Simpan Promo</button>
                </form>
            </div>

            <!-- DAFTAR PROMO YANG ADA -->
            <div class="card">
                <h2>Daftar Promo Aktif saat Ini</h2>
                
                <div class="table-responsive">
                    <?php if (count($promos) === 0): ?>
                        <div class="empty-state">
                            Belum ada barang promo aktif. Silakan tambahkan lewat form di sebelah kiri.
                        </div>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($promos as $item): ?>
                                    <tr>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Foto" class="product-thumb">
                                                <div>
                                                    <strong style="font-size: 0.9rem;"><?php echo htmlspecialchars($item['name']); ?></strong>
                                                    <div style="margin-top: 4px;">
                                                        <span class="badge-discount">Hemat <?php echo htmlspecialchars($item['discount']); ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span style="font-size: 0.85rem; text-transform: capitalize;"><?php echo htmlspecialchars($item['category']); ?></span></td>
                                        <td>
                                            <div class="price-normal">Rp <?php echo number_format($item['normal_price'], 0, ',', '.'); ?></div>
                                            <div class="price-promo">Rp <?php echo number_format($item['promo_price'], 0, ',', '.'); ?></div>
                                        </td>
                                        <td>
                                            <a href="?action=delete&id=<?php echo $item['id']; ?>&token=<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus promo produk ini?')">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- PANEL MODERASI TESTIMONI -->
        <div class="card" style="grid-column: 1 / -1; margin-top: 40px;">
            <h2>Kelola Ulasan Pelanggan (Moderasi)</h2>
            <div class="table-responsive">
                <?php if (count($testimonials) === 0): ?>
                    <div class="empty-state">
                        Belum ada ulasan yang dikirimkan oleh pelanggan.
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Pengirim</th>
                                <th>Status / Peran</th>
                                <th>Rating</th>
                                <th style="width: 40%;">Isi Ulasan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($testimonials as $item): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
                                    <td><span style="font-size: 0.85rem; color: #475569;"><?php echo htmlspecialchars($item['role']); ?></span></td>
                                    <td>
                                        <div style="color: #fbbf24; font-size: 0.9rem;">
                                            <?php echo str_repeat('⭐', $item['rating']); ?>
                                        </div>
                                    </td>
                                    <td><span style="font-size: 0.9rem; line-height: 1.4; display: block; color: #334155;"><?php echo htmlspecialchars($item['text']); ?></span></td>
                                    <td>
                                        <?php if ($item['status'] === 'approved'): ?>
                                            <span class="badge-status badge-approved">Disetujui</span>
                                        <?php else: ?>
                                            <span class="badge-status badge-pending">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="display: flex;">
                                            <?php if ($item['status'] !== 'approved'): ?>
                                                <a href="?action=approve_testimonial&id=<?php echo $item['id']; ?>&token=<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>" class="btn-approve">Setujui</a>
                                            <?php endif; ?>
                                            <a href="?action=delete_testimonial&id=<?php echo $item['id']; ?>&token=<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus ulasan dari pelanggan ini?')">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
