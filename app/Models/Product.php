<?php
class Product {

    public static function getAll(array $opts = []): array {
        $where  = ['p.active = 1'];
        $params = [];
        $i      = 1;

        if (!empty($opts['category'])) {
            $where[]        = "p.category = $" . $i++;
            $params[]       = $opts['category'];
        }
        if (!empty($opts['q'])) {
            $where[]        = "(p.name ILIKE $" . $i . " OR p.description ILIKE $" . $i . ")";
            $params[]       = '%' . $opts['q'] . '%';
            $i++;
        }
        if (!empty($opts['occasion'])) {
            // PostgreSQL JSONB contains operator
            $where[]        = "p.occasions @> $" . $i++ . "::jsonb";
            $params[]       = json_encode([$opts['occasion']]);
        }
        if (!empty($opts['min_price'])) {
            $where[]        = "p.price >= $" . $i++;
            $params[]       = $opts['min_price'];
        }
        if (!empty($opts['max_price'])) {
            $where[]        = "p.price <= $" . $i++;
            $params[]       = $opts['max_price'];
        }

        $orderBy = match($opts['sort'] ?? 'popular') {
            'price_asc'  => 'p.price ASC',
            'price_desc' => 'p.price DESC',
            'rating'     => 'p.rating DESC',
            'newest'     => 'p.created_at DESC',
            default      => 'p.sold DESC',
        };

        $sql = 'SELECT p.*,
                (SELECT filename FROM product_images
                 WHERE product_id = p.id AND is_primary = 1 LIMIT 1) AS primary_image
                FROM products p
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY ' . $orderBy;

        if (!empty($opts['limit'])) {
            $sql .= ' LIMIT ' . (int)$opts['limit'];
        }

        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        if (!empty($opts['geo_code'])) {
            $products = array_values(array_filter(
                $products,
                fn($p) => self::shipsTo(self::decode($p), $opts['geo_code'])
            ));
        }

        return array_map([self::class, 'decode'], $products);
    }

    public static function getById(int $id): ?array {
        $stmt = db()->prepare('SELECT * FROM products WHERE id = $1 AND active = 1 LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? self::decode($row) : null;
    }

    public static function getBySlug(string $slug): ?array {
        $stmt = db()->prepare('SELECT * FROM products WHERE slug = $1 AND active = 1 LIMIT 1');
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ? self::decode($row) : null;
    }

    public static function getImages(int $productId): array {
        $stmt = db()->prepare('SELECT * FROM product_images WHERE product_id = $1 ORDER BY sort_order ASC');
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public static function getRelated(int $productId, string $category, int $limit = 4): array {
        $stmt = db()->prepare('SELECT * FROM products WHERE category = $1 AND id != $2 AND active = 1 ORDER BY sold DESC LIMIT $3');
        $stmt->execute([$category, $productId, $limit]);
        return array_map([self::class, 'decode'], $stmt->fetchAll());
    }

    public static function getReviews(int $productId): array {
        $stmt = db()->prepare('SELECT * FROM reviews WHERE product_id = $1 AND approved = 1 ORDER BY created_at DESC');
        $stmt->execute([$productId]);
        return $stmt->fetchAll();
    }

    public static function getAvatarConfig(int $productId): ?array {
        $stmt = db()->prepare('SELECT * FROM avatar_configs WHERE product_id = $1');
        $stmt->execute([$productId]);
        $row = $stmt->fetch();
        if (!$row) return null;
        $row['layers'] = is_string($row['layers']) ? json_decode($row['layers'], true) : $row['layers'];
        return $row;
    }

    public static function shipsTo(array $product, string $countryCode): bool {
        $shipsTo = $product['ships_to'] ?? null;
        if (empty($shipsTo)) return true;
        return in_array(strtoupper($countryCode), $shipsTo);
    }

    public static function save(array $data): int {
        if (!empty($data['id'])) {
            $sql = 'UPDATE products SET name=$1, slug=$2, category=$3, price=$4,
                    old_price=$5, emoji=$6, bg_class=$7, badge=$8,
                    description=$9, fields=$10, ships_to=$11, occasions=$12,
                    stock=$13, active=$14, updated_at=NOW()
                    WHERE id=$15';
            db()->prepare($sql)->execute([
                $data['name'],
                $data['slug'] ?? slugify($data['name']),
                $data['category'],
                $data['price'],
                $data['old_price'] ?? null,
                $data['emoji'] ?? '🎁',
                $data['bg_class'] ?? 'bg-mug',
                $data['badge'] ?? null,
                $data['description'] ?? '',
                json_encode($data['fields'] ?? []),
                !empty($data['ships_to']) ? json_encode($data['ships_to']) : null,
                json_encode($data['occasions'] ?? []),
                $data['stock'] ?? 99,
                $data['active'] ?? 1,
                $data['id'],
            ]);
            return (int)$data['id'];
        } else {
            $sql = 'INSERT INTO products (name,slug,category,price,old_price,emoji,bg_class,badge,description,fields,ships_to,occasions,stock)
                    VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,$12,$13) RETURNING id';
            $stmt = db()->prepare($sql);
            $stmt->execute([
                $data['name'],
                slugify($data['name']),
                $data['category'],
                $data['price'],
                $data['old_price'] ?? null,
                $data['emoji'] ?? '🎁',
                $data['bg_class'] ?? 'bg-mug',
                $data['badge'] ?? null,
                $data['description'] ?? '',
                json_encode($data['fields'] ?? []),
                !empty($data['ships_to']) ? json_encode($data['ships_to']) : null,
                json_encode($data['occasions'] ?? []),
                $data['stock'] ?? 99,
            ]);
            return (int)$stmt->fetchColumn();
        }
    }

    public static function delete(int $id): void {
        db()->prepare('UPDATE products SET active = 0 WHERE id = $1')->execute([$id]);
    }

    private static function decode(array $row): array {
        foreach (['fields','ships_to','occasions'] as $col) {
            if (isset($row[$col]) && is_string($row[$col])) {
                $row[$col] = json_decode($row[$col], true) ?? [];
            }
        }
        return $row;
    }
}
