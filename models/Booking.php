<?php

class Booking
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** Cek apakah slot sudah dipesan (untuk mencegah double booking) */
    public function isSlotTaken(int $lapanganId, string $tanggal, string $jamMulai, string $jamSelesai): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM booking
             WHERE lapangan_id = ?
               AND tanggal = ?
               AND status NOT IN ('ditolak')
               AND (
                   (jam_mulai < ? AND jam_selesai > ?)
               )"
        );
        $stmt->execute([$lapanganId, $tanggal, $jamSelesai, $jamMulai]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** Ambil semua slot yang sudah dipesan pada tanggal & lapangan tertentu */
    public function getBookedSlots(int $lapanganId, string $tanggal): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT jam_mulai, jam_selesai FROM booking
             WHERE lapangan_id = ? AND tanggal = ? AND status NOT IN ('ditolak')"
        );
        $stmt->execute([$lapanganId, $tanggal]);
        return $stmt->fetchAll();
    }

    public function create(array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO booking (user_id, lapangan_id, tanggal, jam_mulai, jam_selesai, total_harga, status)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        return $stmt->execute([
            $data['user_id'],
            $data['lapangan_id'],
            $data['tanggal'],
            $data['jam_mulai'],
            $data['jam_selesai'],
            $data['total_harga'],
            'pending',
        ]);
    }

    public function getLastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }

    public function uploadBukti(int $bookingId, string $filePath): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE booking SET bukti_pembayaran = ? WHERE id = ?'
        );
        return $stmt->execute([$filePath, $bookingId]);
    }

    public function getByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT b.*, l.nama_lapangan, l.tipe_lapangan
             FROM booking b
             JOIN lapangan l ON b.lapangan_id = l.id
             WHERE b.user_id = ?
             ORDER BY b.tanggal DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getAll(): array
    {
        return $this->pdo->query(
            "SELECT b.*, u.username, u.email, l.nama_lapangan
             FROM booking b
             JOIN users u ON b.user_id = u.id
             JOIN lapangan l ON b.lapangan_id = l.id
             ORDER BY b.tanggal DESC"
        )->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT b.*, u.username, l.nama_lapangan, l.harga_per_jam
             FROM booking b
             JOIN users u ON b.user_id = u.id
             JOIN lapangan l ON b.lapangan_id = l.id
             WHERE b.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->pdo->prepare('UPDATE booking SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $id]);
    }

    public function getLaporan(string $filter = 'bulanan'): array
    {
        $groupBy = match ($filter) {
            'harian'   => "DATE(tanggal)",
            'mingguan' => "YEARWEEK(tanggal, 1)",
            default    => "DATE_FORMAT(tanggal, '%Y-%m')",
        };

        return $this->pdo->query(
            "SELECT $groupBy AS periode, COUNT(*) AS total_booking, SUM(total_harga) AS total_pendapatan
             FROM booking
             WHERE status = 'selesai'
             GROUP BY periode
             ORDER BY periode DESC
             LIMIT 12"
        )->fetchAll();
    }
}
