<?php
session_start();

$testimonialFile = __DIR__ . '/testimonials.json';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    $token = $_POST['csrf_token'] ?? '';
    if (empty($token) || empty($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        die("Validasi keamanan CSRF gagal. Silakan muat ulang halaman.");
    }

    $name = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $role = htmlspecialchars(trim($_POST['role'] ?? 'Pelanggan'), ENT_QUOTES, 'UTF-8');
    $rating = (int)($_POST['rating'] ?? 5);
    $text = htmlspecialchars(trim($_POST['text'] ?? ''), ENT_QUOTES, 'UTF-8');

    if ($name && $text && $rating >= 1 && $rating <= 5) {
        // Load existing testimonials
        $testimonials = [];
        if (file_exists($testimonialFile)) {
            $jsonContent = file_get_contents($testimonialFile);
            $testimonials = json_decode($jsonContent, true) ?? [];
        }

        // Determine next ID
        $nextId = 1;
        if (count($testimonials) > 0) {
            $ids = array_column($testimonials, 'id');
            $nextId = max($ids) + 1;
        }

        $newTestimonial = [
            "id" => $nextId,
            "name" => $name,
            "role" => empty($role) ? "Pelanggan" : $role,
            "rating" => $rating,
            "text" => $text,
            "status" => "pending" // Awalnya status pending (butuh persetujuan admin)
        ];

        $testimonials[] = $newTestimonial;

        // Save back
        if (file_put_contents($testimonialFile, json_encode($testimonials, JSON_PRETTY_PRINT))) {
            // Redirect dengan parameter sukses
            header("Location: index.html?testimonial=success");
            exit;
        }
    }
}

// Redirect dengan parameter error jika ada data kosong
header("Location: index.html?testimonial=error");
exit;
?>
