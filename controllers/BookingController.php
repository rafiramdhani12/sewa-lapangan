<?php

class BookingController
{
    /** Halaman cek ketersediaan lapangan */
    public static function index(PDO $pdo): void
    {
        $lapanganModel = new Lapangan($pdo);
        $bookingModel  = new Booking($pdo);

        $data['lapangan']     = $lapanganModel->getAll();
        $data['booked_slots'] = [];

        // Jika user memilih lapangan & tanggal, ambil slot yang sudah dipesan
        if (!empty($_GET['lapangan_id']) && !empty($_GET['tanggal'])) {
            $data['selected_lapangan'] = $lapanganModel->findById((int)$_GET['lapangan_id']);
            $data['selected_tanggal']  = $_GET['tanggal'];
            $data['booked_slots']      = $bookingModel->getBookedSlots(
                (int)$_GET['lapangan_id'],
                $_GET['tanggal']
            );
        }

        require 'views/pages/booking/index.php';
    }

    /** Halaman form booking */
    public static function create(PDO $pdo): void
    {
        $lapanganModel = new Lapangan($pdo);
        $lapanganId    = (int)($_GET['lapangan_id'] ?? 0);

        if (!$lapanganId) {
            header('Location: index.php?action=booking');
            exit;
        }

        $data['lapangan'] = $lapanganModel->findById($lapanganId);
        $data['tanggal']  = $_GET['tanggal'] ?? '';
        $data['jam_mulai']   = $_GET['jam_mulai'] ?? '';
        $data['jam_selesai'] = $_GET['jam_selesai'] ?? '';

        require 'views/pages/booking/create.php';
    }

    /** Simpan booking baru */
    public static function store(PDO $pdo): void
    {
        $bookingModel  = new Booking($pdo);
        $lapanganModel = new Lapangan($pdo);

        $lapanganId  = (int)($_POST['lapangan_id'] ?? 0);
        $tanggal     = $_POST['tanggal'] ?? '';
        $jamMulai    = $_POST['jam_mulai'] ?? '';
        $jamSelesai  = $_POST['jam_selesai'] ?? '';

        // Validasi input
        if (!$lapanganId || !$tanggal || !$jamMulai || !$jamSelesai) {
            setFlash('error', 'Data booking tidak lengkap.');
            header('Location: index.php?action=booking');
            exit;
        }

        // Validasi tanggal tidak di masa lalu
        if ($tanggal < date('Y-m-d')) {
            setFlash('error', 'Tidak bisa memesan tanggal yang sudah lewat.');
            header('Location: index.php?action=booking');
            exit;
        }

        // Cek slot bentrok
        if ($bookingModel->isSlotTaken($lapanganId, $tanggal, $jamMulai, $jamSelesai)) {
            setFlash('error', 'Slot jam tersebut sudah dipesan. Pilih jam lain.');
            header("Location: index.php?action=booking&lapangan_id=$lapanganId&tanggal=$tanggal");
            exit;
        }

        // Hitung total harga
        $lapangan  = $lapanganModel->findById($lapanganId);
        $start     = new DateTime($jamMulai);
        $end       = new DateTime($jamSelesai);
        $jamDurasi = ($end->getTimestamp() - $start->getTimestamp()) / 3600;
        $totalHarga = $jamDurasi * $lapangan['harga_per_jam'];

        $bookingModel->create([
            'user_id'     => $_SESSION['user_id'],
            'lapangan_id' => $lapanganId,
            'tanggal'     => $tanggal,
            'jam_mulai'   => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'total_harga' => $totalHarga,
        ]);

        $bookingId = $bookingModel->getLastInsertId();

        setFlash('success', 'Booking berhasil! Silakan upload bukti pembayaran.');
        header("Location: index.php?action=booking_upload&id=$bookingId");
        exit;
    }

    /** Halaman & proses upload bukti pembayaran */
    public static function uploadBukti(PDO $pdo): void
    {
        $bookingModel = new Booking($pdo);
        $bookingId    = (int)($_POST['booking_id'] ?? $_GET['id'] ?? 0);

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $data['booking'] = $bookingModel->findById($bookingId);
            require 'views/pages/booking/upload.php';
            return;
        }

        // Validasi file
        if (empty($_FILES['bukti']['name'])) {
            setFlash('error', 'File bukti pembayaran wajib diunggah.');
            header("Location: index.php?action=booking_upload&id=$bookingId");
            exit;
        }

        $allowed    = ['jpg', 'jpeg', 'png'];
        $ext        = strtolower(pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION));
        $maxSize    = 2 * 1024 * 1024; // 2MB

        if (!in_array($ext, $allowed)) {
            setFlash('error', 'Format file harus JPG atau PNG.');
            header("Location: index.php?action=booking_upload&id=$bookingId");
            exit;
        }

        if ($_FILES['bukti']['size'] > $maxSize) {
            setFlash('error', 'Ukuran file maksimal 2MB.');
            header("Location: index.php?action=booking_upload&id=$bookingId");
            exit;
        }

        $filename = 'bukti_' . $bookingId . '_' . time() . '.' . $ext;
        $dest     = 'public/uploads/' . $filename;

        if (!move_uploaded_file($_FILES['bukti']['tmp_name'], $dest)) {
            setFlash('error', 'Gagal mengunggah file. Coba lagi.');
            header("Location: index.php?action=booking_upload&id=$bookingId");
            exit;
        }

        $bookingModel->uploadBukti($bookingId, $filename);

        setFlash('success', 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi admin.');
        header('Location: index.php?action=booking_history');
        exit;
    }

    /** Riwayat booking milik customer yang login */
    public static function history(PDO $pdo): void
    {
        $bookingModel    = new Booking($pdo);
        $data['history'] = $bookingModel->getByUser($_SESSION['user_id']);
        require 'views/pages/booking/history.php';
    }
}
