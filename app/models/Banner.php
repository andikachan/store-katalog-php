<?php

class Banner
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function active(string $type): array
    {
        $stmt = $this->db->prepare("SELECT * FROM banners WHERE type = ? AND is_active = 1 ORDER BY sort_order ASC");
        $stmt->execute([$type]);
        return $stmt->fetchAll();
    }

    public function all(): array
    {
        return $this->db->query("SELECT * FROM banners ORDER BY type ASC, sort_order ASC")->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM banners WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO banners (type, title, subtitle, image, link, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['type'], $data['title'] ?? null, $data['subtitle'] ?? null,
            $data['image'], $data['link'] ?? null, $data['sort_order'] ?? 0, $data['is_active'] ?? 1,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare(
            "UPDATE banners SET type=?, title=?, subtitle=?, image=?, link=?, sort_order=?, is_active=? WHERE id=?"
        );
        $stmt->execute([
            $data['type'], $data['title'] ?? null, $data['subtitle'] ?? null,
            $data['image'], $data['link'] ?? null, $data['sort_order'] ?? 0, $data['is_active'] ?? 1, $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM banners WHERE id = ?");
        $stmt->execute([$id]);
    }
}
