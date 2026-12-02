<?php
// =====================================================
// includes/functions.php — fungsi bantu (helper)
// =====================================================

// Mengamankan teks sebelum ditampilkan di HTML (mencegah XSS)
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Format angka menjadi Rupiah. Contoh: 52000 -> Rp 52.000
function rupiah($angka): string
{
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}

// Format angka biasa dengan titik ribuan. Contoh: 1250 -> 1.250
function angka($angka): string
{
    return number_format((int) $angka, 0, ',', '.');
}

// Memberi class "active" pada menu sidebar yang sedang dibuka
function menuAktif(string $menu, string $activeMenu): string
{
    return $menu === $activeMenu ? 'active' : '';
}

// =====================================================
// Tambahan pertemuan 11
// =====================================================

// Mengambil satu isian form dari $_POST sebagai teks yang sudah di-trim.
// Jika field tidak dikirim atau bukan teks (misalnya array), hasilnya ''.
function inputTeks(string $nama): string
{
    $nilai = $_POST[$nama] ?? '';
    return is_string($nilai) ? trim($nilai) : '';
}

// Menyimpan pesan sekali tampil (flash message), atau mengambilnya.
// flash('success', 'Pesan')  -> menyimpan pesan ke session
// flash()                    -> mengambil pesan lalu langsung menghapusnya
function flash(?string $jenis = null, ?string $pesan = null): ?array
{
    if ($jenis !== null) {
        $_SESSION['flash'] = ['jenis' => $jenis, 'pesan' => $pesan];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// Mengalihkan browser ke halaman lain (pola Post/Redirect/Get), lalu berhenti.
// Contoh: redirect('/barang/index.php')
function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path, true, 303);
    exit;
}

// Menghasilkan class "is-invalid" jika field punya error (kotak jadi merah)
function kelasError(array $errors, string $field): string
{
    return isset($errors[$field]) ? 'is-invalid' : '';
}

// Menghasilkan HTML pesan error di bawah field (teks sudah di-escape)
function pesanError(array $errors, string $field): string
{
    if (!isset($errors[$field])) {
        return '';
    }
    return '<div class="invalid-feedback">' . e($errors[$field]) . '</div>';
}