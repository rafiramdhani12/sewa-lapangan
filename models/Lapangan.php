<?php

class Lapangan
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        return $this->pdo->query('SELECT * FROM lapangan ORDER BY id ASC')->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM lapangan WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO lapangan (nama_lapangan, tipe_lapangan, harga_per_jam, deskripsi) VALUES (?, ?, ?, ?)'
        );
        return $stmt->execute([
            $data['nama_lapangan'],
            $data['tipe_lapangan'],
            $data['harga_per_jam'],
            $data['deskripsi'] ?? null,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE lapangan SET nama_lapangan=?, tipe_lapangan=?, harga_per_jam=?, deskripsi=? WHERE id=?'
        );
        return $stmt->execute([
            $data['nama_lapangan'],
            $data['tipe_lapangan'],
            $data['harga_per_jam'],
            $data['deskripsi'] ?? null,
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM lapangan WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
