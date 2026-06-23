<?php

class AdminController
{
    public static function dashboard(PDO $pdo): void
    {
        $bookingModel = new Booking($pdo);
        $lapanganModel = new Lapangan($pdo);

        $allBookings = $bookingModel->getAll();

        $data['total_booking']  = count($allBookings);
        $data['total_pending']  = count(array_filter($allBookings, fn($b) => $b['status'] === 'pending'));
        $data['total_lapangan'] = count($lapanganModel->getAll());
        $data['total_pendapatan'] = array_sum(
            array_map(
                fn($b) => $b['status'] === 'selesai' ? $b['total_harga'] : 0,
                $allBookings
            )
        );
        $data['recent_bookings'] = array_slice($allBookings, 0, 5);

        require 'views/pages/admin/dashboard.php';
    }

    // ─── Lapangan CRUD ────────────────────────────────────────

    public static function lapangan(PDO $pdo): void
    {
        $lapanganModel    = new Lapangan($pdo);
        $data['lapangan'] = $lapanganModel->getAll();
        require 'views/pages/admin/lapangan.php';
    }

    public static function editLapangan(PDO $pdo): void
    {
        $lapanganModel    = new Lapangan($pdo);
        $data['lapangan'] = $lapanganModel->findById((int)$_GET['id']);
        require 'views/pages/admin/lapangan_form.php';
    }

    public static function storeLapangan(PDO $pdo): void
    {
        $lapanganModel = new Lapangan($pdo);
        $lapanganModel->create([
            'nama_lapangan' => trim($_POST['nama_lapangan']),
            'tipe_lapangan' => trim($_POST['tipe_lapangan']),
            'harga_per_jam' => (int)$_POST['harga_per_jam'],
            'deskripsi'     => trim($_POST['deskripsi'] ?? ''),
        ]);
        setFlash('success', 'Lapangan berhasil ditambahkan.');
        header('Location: index.php?action=admin_lapangan');
        exit;
    }

    public static function updateLapangan(PDO $pdo): void
    {
        $lapanganModel = new Lapangan($pdo);
        $lapanganModel->update((int)$_POST['id'], [
            'nama_lapangan' => trim($_POST['nama_lapangan']),
            'tipe_lapangan' => trim($_POST['tipe_lapangan']),
            'harga_per_jam' => (int)$_POST['harga_per_jam'],
            'deskripsi'     => trim($_POST['deskripsi'] ?? ''),
        ]);
        setFlash('success', 'Lapangan berhasil diperbarui.');
        header('Location: index.php?action=admin_lapangan');
        exit;
    }

    public static function deleteLapangan(PDO $pdo): void
    {
        $lapanganModel = new Lapangan($pdo);
        $lapanganModel->delete((int)$_GET['id']);
        setFlash('success', 'Lapangan berhasil dihapus.');
        header('Location: index.php?action=admin_lapangan');
        exit;
    }

    // ─── Booking Management ───────────────────────────────────

    public static function bookings(PDO $pdo): void
    {
        $bookingModel    = new Booking($pdo);
        $data['bookings'] = $bookingModel->getAll();
        require 'views/pages/admin/bookings.php';
    }

    public static function approveBooking(PDO $pdo): void
    {
        $bookingModel = new Booking($pdo);
        $bookingModel->updateStatus((int)$_GET['id'], 'disetujui');
        setFlash('success', 'Booking disetujui.');
        header('Location: index.php?action=admin_bookings');
        exit;
    }

    public static function rejectBooking(PDO $pdo): void
    {
        $bookingModel = new Booking($pdo);
        $bookingModel->updateStatus((int)$_GET['id'], 'ditolak');
        setFlash('success', 'Booking ditolak.');
        header('Location: index.php?action=admin_bookings');
        exit;
    }

    // ─── Laporan ──────────────────────────────────────────────

    public static function laporan(PDO $pdo): void
    {
        $bookingModel   = new Booking($pdo);
        $filter         = $_GET['filter'] ?? 'bulanan';
        $data['filter'] = $filter;
        $data['laporan'] = $bookingModel->getLaporan($filter);
        require 'views/pages/admin/laporan.php';
    }
}
