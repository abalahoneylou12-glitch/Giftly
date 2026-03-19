<?php
// ============================================================
//  User Model — PostgreSQL
// ============================================================
class User {
    public static function findByEmail(string $email): ?array {
        $stmt = db()->prepare('SELECT * FROM users WHERE email = $1 LIMIT 1');
        $stmt->execute([strtolower($email)]);
        return self::decode($stmt->fetch() ?: null);
    }

    public static function findById(int $id): ?array {
        $stmt = db()->prepare('SELECT * FROM users WHERE id = $1 LIMIT 1');
        $stmt->execute([$id]);
        return self::decode($stmt->fetch() ?: null);
    }

    public static function create(string $name, string $email, string $password): int {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = db()->prepare('INSERT INTO users (name,email,password) VALUES ($1,$2,$3) RETURNING id');
        $stmt->execute([trim($name), strtolower($email), $hash]);
        return (int)$stmt->fetchColumn();
    }

    public static function verify(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    public static function update(int $id, array $data): void {
        $sets   = [];
        $params = [];
        $i      = 1;
        foreach (['name','email','phone','addresses','wishlist'] as $col) {
            if (array_key_exists($col, $data)) {
                $sets[]   = "{$col} = $" . $i++;
                $params[] = is_array($data[$col]) ? json_encode($data[$col]) : $data[$col];
            }
        }
        if (empty($sets)) return;
        $params[] = $id;
        db()->prepare('UPDATE users SET ' . implode(',', $sets) . ', updated_at=NOW() WHERE id = $' . $i)
            ->execute($params);
    }

    public static function updatePassword(int $id, string $password): void {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        db()->prepare('UPDATE users SET password = $1 WHERE id = $2')->execute([$hash, $id]);
    }

    public static function startSession(int $userId, string $role): void {
        session_regenerate_id(true);
        $_SESSION['user_id']   = $userId;
        $_SESSION['user_role'] = $role;
    }

    public static function endSession(): void {
        session_destroy();
        setcookie(SESSION_NAME, '', time() - 3600, '/');
    }

    public static function current(): ?array {
        if (!isLoggedIn()) return null;
        return self::findById($_SESSION['user_id']);
    }

    public static function getAll(): array {
        return db()->query('SELECT id,name,email,role,created_at FROM users ORDER BY created_at DESC')->fetchAll();
    }

    public static function validatePassword(string $p): array {
        if (strlen($p) < 8)            return ['ok' => false, 'msg' => 'Password must be at least 8 characters.'];
        if (!preg_match('/[A-Z]/', $p)) return ['ok' => false, 'msg' => 'Password must include an uppercase letter.'];
        if (!preg_match('/[0-9]/', $p)) return ['ok' => false, 'msg' => 'Password must include a number.'];
        return ['ok' => true, 'msg' => ''];
    }

    private static function decode(?array $row): ?array {
        if (!$row) return null;
        foreach (['addresses', 'wishlist'] as $col) {
            if (isset($row[$col]) && is_string($row[$col])) {
                $row[$col] = json_decode($row[$col], true) ?? [];
            } elseif (!isset($row[$col])) {
                $row[$col] = [];
            }
        }
        return $row;
    }
}

// ============================================================
//  Cart Model — session-based (no DB changes needed)
// ============================================================
class Cart {
    public static function get(): array { return $_SESSION['cart'] ?? []; }

    public static function add(int $productId, int $qty, array $personalization, ?array $avatarData = null): void {
        $product = Product::getById($productId);
        if (!$product) return;
        $cartId = uniqid('ci_', true);
        $_SESSION['cart'][$cartId] = [
            'cart_id'         => $cartId,
            'product_id'      => $productId,
            'name'            => $product['name'],
            'price'           => (float)$product['price'],
            'emoji'           => $product['emoji'],
            'bg_class'        => $product['bg_class'],
            'qty'             => max(1, $qty),
            'personalization' => $personalization,
            'avatar_data'     => $avatarData,
        ];
    }

    public static function update(string $cartId, int $qty): void {
        if ($qty <= 0) { self::remove($cartId); return; }
        if (isset($_SESSION['cart'][$cartId])) $_SESSION['cart'][$cartId]['qty'] = $qty;
    }

    public static function remove(string $cartId): void { unset($_SESSION['cart'][$cartId]); }
    public static function clear(): void { $_SESSION['cart'] = []; unset($_SESSION['coupon']); }
    public static function count(): int { return array_sum(array_column(self::get(), 'qty')); }
    public static function subtotal(): float { return array_reduce(self::get(), fn($s, $i) => $s + ($i['price'] * $i['qty']), 0); }

    public static function shipping(): float {
        $threshold = (float)(db()->query("SELECT value FROM settings WHERE key='free_shipping_threshold'")->fetchColumn() ?? 50);
        $cost      = (float)(db()->query("SELECT value FROM settings WHERE key='shipping_cost'")->fetchColumn() ?? 5.99);
        return self::subtotal() >= $threshold ? 0.0 : $cost;
    }

    public static function tax(): float {
        $rate = (float)(db()->query("SELECT value FROM settings WHERE key='tax_rate'")->fetchColumn() ?? 0.08);
        return self::subtotal() * $rate;
    }

    public static function discount(): float { return (float)($_SESSION['coupon']['discount'] ?? 0); }
    public static function total(): float { return max(0, self::subtotal() + self::shipping() + self::tax() - self::discount()); }

    public static function applyCoupon(string $code): array {
        $coupon = Coupon::findByCode($code);
        if (!$coupon)          return ['ok' => false, 'msg' => 'Invalid coupon code.'];
        if (!$coupon['active']) return ['ok' => false, 'msg' => 'This coupon is no longer active.'];
        if ($coupon['max_uses'] && $coupon['uses'] >= $coupon['max_uses']) return ['ok' => false, 'msg' => 'Coupon has reached its usage limit.'];
        if ($coupon['expires_at'] && strtotime($coupon['expires_at']) < time()) return ['ok' => false, 'msg' => 'This coupon has expired.'];

        $discount = $coupon['type'] === 'percent'
            ? self::subtotal() * ($coupon['value'] / 100)
            : min($coupon['value'], self::subtotal());

        $_SESSION['coupon'] = [
            'code'     => strtoupper($code),
            'discount' => round($discount, 2),
            'type'     => $coupon['type'],
            'value'    => $coupon['value'],
        ];
        return ['ok' => true, 'discount' => $discount, 'msg' => 'Coupon applied!'];
    }
}

// ============================================================
//  Order Model — PostgreSQL
// ============================================================
class Order {
    public static function place(array $cartItems, array $address, string $paymentMethod, ?string $last4 = null): string {
        $orderId = generateOrderId();
        $coupon  = $_SESSION['coupon'] ?? null;

        // PostgreSQL uses $1 placeholders
        db()->prepare('INSERT INTO orders
            (id,user_id,guest_email,status,subtotal,shipping,tax,discount,total,coupon_code,payment_method,payment_last4,address,country_code)
            VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,$12,$13,$14)')
            ->execute([
                $orderId,
                $_SESSION['user_id'] ?? null,
                $_SESSION['guest_email'] ?? null,
                'processing',
                Cart::subtotal(),
                Cart::shipping(),
                Cart::tax(),
                Cart::discount(),
                Cart::total(),
                $coupon['code'] ?? null,
                $paymentMethod,
                $last4,
                json_encode($address),
                strtoupper($_COOKIE['giftly_country'] ?? 'US'),
            ]);

        $stmt = db()->prepare('INSERT INTO order_items
            (order_id,product_id,product_name,product_emoji,product_bg,price,qty,personalization,avatar_data)
            VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9)');

        foreach ($cartItems as $item) {
            $stmt->execute([
                $orderId,
                $item['product_id'],
                $item['name'],
                $item['emoji'],
                $item['bg_class'],
                $item['price'],
                $item['qty'],
                json_encode($item['personalization'] ?? []),
                !empty($item['avatar_data']) ? json_encode($item['avatar_data']) : null,
            ]);
        }

        if ($coupon) {
            db()->prepare('UPDATE coupons SET uses = uses + 1 WHERE code = $1')->execute([$coupon['code']]);
        }

        db()->prepare('INSERT INTO order_timeline (order_id,status,note) VALUES ($1,$2,$3)')
            ->execute([$orderId, 'processing', 'Order placed successfully.']);

        foreach ($cartItems as $item) {
            db()->prepare('UPDATE products SET sold = sold + $1 WHERE id = $2')
                ->execute([$item['qty'], $item['product_id']]);
        }

        Cart::clear();
        return $orderId;
    }

    public static function findById(string $id): ?array {
        $stmt = db()->prepare('SELECT * FROM orders WHERE id = $1');
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        if (!$order) return null;
        $order['address']  = is_string($order['address']) ? json_decode($order['address'], true) : $order['address'];
        $order['items']    = self::getItems($id);
        $order['timeline'] = self::getTimeline($id);
        return $order;
    }

    public static function getByUser(int $userId): array {
        $stmt = db()->prepare('SELECT * FROM orders WHERE user_id = $1 ORDER BY created_at DESC');
        $stmt->execute([$userId]);
        $orders = $stmt->fetchAll();
        foreach ($orders as &$o) {
            $o['address'] = is_string($o['address']) ? json_decode($o['address'], true) : $o['address'];
            $o['items']   = self::getItems($o['id']);
        }
        return $orders;
    }

    public static function getAll(array $filters = []): array {
        $where  = ['1=1'];
        $params = [];
        $i      = 1;
        if (!empty($filters['status'])) { $where[] = "status = $" . $i++; $params[] = $filters['status']; }
        if (!empty($filters['q'])) {
            $where[] = "(id ILIKE $" . $i . " OR guest_email ILIKE $" . $i . ")";
            $params[] = '%' . $filters['q'] . '%';
            $i++;
        }
        $sql  = 'SELECT o.*, u.name AS customer_name, u.email AS customer_email
                 FROM orders o LEFT JOIN users u ON o.user_id = u.id
                 WHERE ' . implode(' AND ', $where) . ' ORDER BY o.created_at DESC';
        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function updateStatus(string $id, string $status, string $note = ''): void {
        db()->prepare('UPDATE orders SET status = $1, updated_at = NOW() WHERE id = $2')->execute([$status, $id]);
        db()->prepare('INSERT INTO order_timeline (order_id,status,note) VALUES ($1,$2,$3)')->execute([$id, $status, $note]);
    }

    public static function getItems(string $orderId): array {
        $stmt = db()->prepare('SELECT * FROM order_items WHERE order_id = $1');
        $stmt->execute([$orderId]);
        $items = $stmt->fetchAll();
        foreach ($items as &$item) {
            $item['personalization'] = is_string($item['personalization']) ? json_decode($item['personalization'], true) ?? [] : ($item['personalization'] ?? []);
            $item['avatar_data']     = is_string($item['avatar_data'])     ? json_decode($item['avatar_data'], true)     : $item['avatar_data'];
        }
        return $items;
    }

    public static function getTimeline(string $orderId): array {
        $stmt = db()->prepare('SELECT * FROM order_timeline WHERE order_id = $1 ORDER BY created_at ASC');
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
}

// ============================================================
//  Coupon Model — PostgreSQL
// ============================================================
class Coupon {
    public static function findByCode(string $code): ?array {
        $stmt = db()->prepare('SELECT * FROM coupons WHERE code = $1 LIMIT 1');
        $stmt->execute([strtoupper($code)]);
        return $stmt->fetch() ?: null;
    }

    public static function getAll(): array {
        return db()->query('SELECT * FROM coupons ORDER BY created_at DESC')->fetchAll();
    }

    public static function create(string $code, string $type, float $value, ?int $maxUses = null): void {
        db()->prepare('INSERT INTO coupons (code,type,value,max_uses) VALUES ($1,$2,$3,$4)')
            ->execute([strtoupper($code), $type, $value, $maxUses]);
    }

    public static function toggle(int $id): void {
        db()->prepare('UPDATE coupons SET active = CASE WHEN active=1 THEN 0 ELSE 1 END WHERE id = $1')->execute([$id]);
    }

    public static function delete(int $id): void {
        db()->prepare('DELETE FROM coupons WHERE id = $1')->execute([$id]);
    }
}
