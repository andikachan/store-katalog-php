<?php

class Product
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Catalog listing with filters + sorting + pagination */
    public function filter(array $params): array
    {
        $where  = ["p.status = 'active'"];
        $binds  = [];

        if (!empty($params['category'])) {
            $where[] = "c.slug = ?";
            $binds[] = $params['category'];
        }
        if (!empty($params['min_price'])) {
            $where[] = "p.price >= ?";
            $binds[] = $params['min_price'];
        }
        if (!empty($params['max_price'])) {
            $where[] = "p.price <= ?";
            $binds[] = $params['max_price'];
        }
        if (!empty($params['size'])) {
            $where[] = "EXISTS (SELECT 1 FROM product_sizes ps WHERE ps.product_id = p.id AND ps.size = ?)";
            $binds[] = $params['size'];
        }
        if (!empty($params['color'])) {
            $where[] = "EXISTS (SELECT 1 FROM product_colors pc WHERE pc.product_id = p.id AND pc.color_name = ?)";
            $binds[] = $params['color'];
        }
        if (!empty($params['brand'])) {
            $where[] = "b.slug = ?";
            $binds[] = $params['brand'];
        }
        if (!empty($params['q'])) {
            $where[] = "p.name LIKE ?";
            $binds[] = '%' . $params['q'] . '%';
        }

        $orderBy = "p.created_at DESC";
        switch ($params['sort'] ?? '') {
            case 'price_asc':
                $orderBy = "(p.price - (p.price * p.discount / 100)) ASC";
                break;
            case 'price_desc':
                $orderBy = "(p.price - (p.price * p.discount / 100)) DESC";
                break;
            case 'newest':
                $orderBy = "p.created_at DESC";
                break;
        }

        $perPage = 12;
        $page = max(1, (int)($params['page'] ?? 1));
        $offset = ($page - 1) * $perPage;

        $whereSql = implode(' AND ', $where);

        $countStmt = $this->db->prepare(
            "SELECT COUNT(*) FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE $whereSql"
        );
        $countStmt->execute($binds);
        $total = (int)$countStmt->fetchColumn();

        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                       (SELECT image FROM product_images pi WHERE pi.product_id = p.id ORDER BY sort_order ASC LIMIT 1) AS thumbnail
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                LEFT JOIN brands b ON b.id = p.brand_id
                WHERE $whereSql
                ORDER BY $orderBy
                LIMIT $perPage OFFSET $offset";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($binds);

        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'pages' => (int)ceil($total / $perPage),
        ];
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = ? AND p.status = 'active' LIMIT 1"
        );
        $stmt->execute([$slug]);
        $product = $stmt->fetch();
        if (!$product) return null;

        $product['images'] = $this->getImages($product['id']);
        $product['sizes'] = $this->getSizes($product['id']);
        $product['colors'] = $this->getColors($product['id']);
        $product['related'] = $this->getRelated($product['category_id'], $product['id']);
        return $product;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        if (!$product) return null;
        $product['images'] = $this->getImages($id);
        $product['sizes'] = $this->getSizes($id);
        $product['colors'] = $this->getColors($id);
        return $product ?: null;
    }

    public function getImages(int $productId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public function getSizes(int $productId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM product_sizes WHERE product_id = ?");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public function getColors(int $productId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM product_colors WHERE product_id = ?");
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public function getRelated(int $categoryId, int $excludeId, int $limit = 4): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, (SELECT image FROM product_images pi WHERE pi.product_id = p.id ORDER BY sort_order ASC LIMIT 1) AS thumbnail
             FROM products p WHERE category_id = ? AND id != ? AND status = 'active' LIMIT $limit"
        );
        $stmt->execute([$categoryId, $excludeId]);
        return $stmt->fetchAll();
    }

    public function featured(int $limit = 8): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, (SELECT image FROM product_images pi WHERE pi.product_id = p.id ORDER BY sort_order ASC LIMIT 1) AS thumbnail
             FROM products p WHERE is_featured = 1 AND status = 'active' ORDER BY created_at DESC LIMIT $limit"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function newest(int $limit = 8): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, (SELECT image FROM product_images pi WHERE pi.product_id = p.id ORDER BY sort_order ASC LIMIT 1) AS thumbnail
             FROM products p WHERE status = 'active' ORDER BY created_at DESC LIMIT $limit"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function popular(int $limit = 8): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, (SELECT image FROM product_images pi WHERE pi.product_id = p.id ORDER BY sort_order ASC LIMIT 1) AS thumbnail
             FROM products p WHERE is_popular = 1 AND status = 'active' ORDER BY created_at DESC LIMIT $limit"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ---------------- Admin CRUD ----------------

    public function all(int $limit = 100, int $offset = 0): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name AS category_name FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             ORDER BY p.created_at DESC LIMIT $limit OFFSET $offset"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO products (category_id, brand_id, name, slug, price, discount, stock, description, size_chart, is_featured, is_popular, status, meta_title, meta_description)
             VALUES (:category_id, :brand_id, :name, :slug, :price, :discount, :stock, :description, :size_chart, :is_featured, :is_popular, :status, :meta_title, :meta_description)"
        );
        $stmt->execute($data);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $stmt = $this->db->prepare(
            "UPDATE products SET category_id=:category_id, brand_id=:brand_id, name=:name, slug=:slug,
             price=:price, discount=:discount, stock=:stock, description=:description, size_chart=:size_chart,
             is_featured=:is_featured, is_popular=:is_popular, status=:status,
             meta_title=:meta_title, meta_description=:meta_description WHERE id=:id"
        );
        $stmt->execute($data);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function addImage(int $productId, string $filename, int $sort = 0): void
    {
        $stmt = $this->db->prepare("INSERT INTO product_images (product_id, image, sort_order) VALUES (?, ?, ?)");
        $stmt->execute([$productId, $filename, $sort]);
    }

    public function deleteImage(int $imageId): void
    {
        $stmt = $this->db->prepare("DELETE FROM product_images WHERE id = ?");
        $stmt->execute([$imageId]);
    }

    public function replaceSizes(int $productId, array $sizes): void
    {
        $del = $this->db->prepare("DELETE FROM product_sizes WHERE product_id = ?");
        $del->execute([$productId]);
        $ins = $this->db->prepare("INSERT INTO product_sizes (product_id, size, stock) VALUES (?, ?, ?)");
        foreach ($sizes as $s) {
            if (trim($s['size'] ?? '') === '') continue;
            $ins->execute([$productId, $s['size'], $s['stock'] ?? 0]);
        }
    }

    public function replaceColors(int $productId, array $colors): void
    {
        $del = $this->db->prepare("DELETE FROM product_colors WHERE product_id = ?");
        $del->execute([$productId]);
        $ins = $this->db->prepare("INSERT INTO product_colors (product_id, color_name, color_hex) VALUES (?, ?, ?)");
        foreach ($colors as $c) {
            if (trim($c['name'] ?? '') === '') continue;
            $ins->execute([$productId, $c['name'], $c['hex'] ?? null]);
        }
    }

    public function count(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM products")->fetchColumn();
    }
}
