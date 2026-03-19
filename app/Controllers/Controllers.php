<?php
// ============================================================
//  GIFTLY — All Controllers
// ============================================================

// ── HOME ──────────────────────────────────────────────────
class HomeController {
    public static function index(): void {
        $geo      = getCurrentGeo();
        $products = Product::getAll(['sort'=>'popular','geo_code'=>$geo['code'] ?? 'US','limit'=>8]);
        $featured = array_slice($products, 0, 4);
        view('home', compact('geo','featured'));
    }
}

// ── SHOP ──────────────────────────────────────────────────
class ShopController {
    public static function index(): void {
        $geo      = getCurrentGeo();
        $filters  = [
            'category'  => sanitize($_GET['category'] ?? ''),
            'occasion'  => sanitize($_GET['occasion'] ?? ''),
            'q'         => sanitize($_GET['q'] ?? ''),
            'sort'      => sanitize($_GET['sort'] ?? 'popular'),
            'min_price' => (float)($_GET['min_price'] ?? 0) ?: null,
            'max_price' => (float)($_GET['max_price'] ?? 0) ?: null,
            'geo_code'  => $geo['code'],
        ];
        $products = Product::getAll($filters);
        view('shop', compact('products','filters','geo'));
    }

    public static function category(): void {
        $_GET['category'] = $_GET['category'] ?? '';
        self::index();
    }

    public static function search(): void {
        self::index();
    }
}

// ── PRODUCT ───────────────────────────────────────────────
class ProductController {
    public static function show(): void {
        $slug    = $_GET['slug'] ?? '';
        $product = Product::getBySlug($slug);

        if (!$product) {
            http_response_code(404);
            view('404');
            return;
        }

        $geo       = getCurrentGeo();
        $available = Product::shipsTo($product, $geo['code']);

        if (!$available) {
            $countries  = require ROOT . '/config/countries.php';
            $shipsTo    = array_filter($countries, fn($c,$code) => in_array($code, $product['ships_to'] ?? []), ARRAY_FILTER_USE_BOTH);
            // Get alternatives available in this country
            $alternatives = Product::getAll(['sort'=>'popular','geo_code'=>$geo['code'],'limit'=>3]);
            $alternatives = array_filter($alternatives, fn($p) => $p['id'] !== $product['id']);
            view('product-unavailable', compact('product','geo','shipsTo','alternatives'));
            return;
        }

        $images      = Product::getImages($product['id']);
        $reviews     = Product::getReviews($product['id']);
        $related     = Product::getRelated($product['id'], $product['category']);
        $avatarConfig = Product::getAvatarConfig($product['id']);

        view('product', compact('product','geo','images','reviews','related','avatarConfig'));
    }
}

// ── CART ──────────────────────────────────────────────────
class CartController {
    public static function show(): void {
        $items    = Cart::get();
        $geo      = getCurrentGeo();
        view('cart', compact('items','geo'));
    }

    public static function add(): void {
        if (!verifyCsrf() && !isAjax()) { json(['ok'=>false,'msg'=>'Invalid request.'],403); return; }

        $productId     = (int)($_POST['product_id'] ?? 0);
        $qty           = max(1,(int)($_POST['qty'] ?? 1));
        $personalization = [];

        // Collect personalization fields from POST
        if (!empty($_POST['personalization']) && is_array($_POST['personalization'])) {
            foreach ($_POST['personalization'] as $k => $v) {
                $personalization[sanitize($k)] = sanitize($v);
            }
        }

        // Handle photo upload if present
        if (!empty($_FILES['personalization_photo']['tmp_name'])) {
            $filename = upload($_FILES['personalization_photo'], 'orders');
            if ($filename) $personalization['photo'] = $filename;
        }

        // Avatar data
        $avatarData = null;
        if (!empty($_POST['avatar_data'])) {
            $decoded = json_decode($_POST['avatar_data'], true);
            if (is_array($decoded)) $avatarData = $decoded;
        }

        Cart::add($productId, $qty, $personalization, $avatarData);

        if (isAjax()) {
            json(['ok'=>true,'count'=>Cart::count(),'msg'=>'Added to cart!']);
        } else {
            flash('success','Item added to cart!');
            redirect('/cart');
        }
    }

    public static function update(): void {
        $cartId = sanitize($_POST['cart_id'] ?? '');
        $qty    = (int)($_POST['qty'] ?? 0);
        Cart::update($cartId, $qty);
        if (isAjax()) json(['ok'=>true,'count'=>Cart::count(),'subtotal'=>Cart::subtotal(),'total'=>Cart::total()]);
        else redirect('/cart');
    }

    public static function remove(): void {
        Cart::remove(sanitize($_POST['cart_id'] ?? ''));
        if (isAjax()) json(['ok'=>true,'count'=>Cart::count()]);
        else redirect('/cart');
    }

    public static function clear(): void {
        Cart::clear();
        redirect('/cart');
    }

    public static function applyCoupon(): void {
        $code   = strtoupper(sanitize($_POST['code'] ?? ''));
        $result = Cart::applyCoupon($code);
        if (isAjax()) json($result);
        else { flash($result['ok']?'success':'error',$result['msg']); redirect('/cart'); }
    }
}

// ── CHECKOUT ──────────────────────────────────────────────
class CheckoutController {
    public static function show(): void {
        requireAuth();
        if (Cart::count() === 0) { redirect('/shop'); return; }
        $user = User::current();
        $geo  = getCurrentGeo();
        view('checkout', compact('user','geo'));
    }

    public static function place(): void {
        requireAuth();
        if (!verifyCsrf()) { json(['ok'=>false,'msg'=>'Invalid request.'],403); return; }

        // Address
        $address = [
            'name'    => sanitize($_POST['address_name'] ?? ''),
            'street'  => sanitize($_POST['address_street'] ?? ''),
            'city'    => sanitize($_POST['address_city'] ?? ''),
            'state'   => sanitize($_POST['address_state'] ?? ''),
            'zip'     => sanitize($_POST['address_zip'] ?? ''),
            'country' => sanitize($_POST['address_country'] ?? 'US'),
            'phone'   => sanitize($_POST['address_phone'] ?? ''),
        ];

        foreach (['name','street','city','state','zip'] as $f) {
            if (empty($address[$f])) {
                if (isAjax()) json(['ok'=>false,'msg'=>"Please fill in all address fields."]);
                else { flash('error','Please fill in all address fields.'); back(); }
                return;
            }
        }

        // Payment
        $paymentMethod = sanitize($_POST['payment_method'] ?? 'card');
        $last4 = null;
        if ($paymentMethod === 'card') {
            $cardNum = preg_replace('/\s/', '', $_POST['card_number'] ?? '');
            if (strlen($cardNum) < 15) {
                if (isAjax()) json(['ok'=>false,'msg'=>'Please enter a valid card number.']);
                else { flash('error','Please enter a valid card number.'); back(); }
                return;
            }
            $last4 = substr($cardNum, -4);
        }

        // Save address if requested
        if (!empty($_POST['save_address'])) {
            $user = User::current();
            $addresses = $user['addresses'] ?? [];
            $addresses[] = $address;
            User::update($_SESSION['user_id'], ['addresses'=>$addresses]);
        }

        $orderId = Order::place(Cart::get(), $address, $paymentMethod, $last4);

        if (isAjax()) json(['ok'=>true,'order_id'=>$orderId,'redirect'=>'/order/'.$orderId]);
        else redirect('/order/' . $orderId);
    }

    public static function confirmation(): void {
        $id    = $_GET['id'] ?? '';
        $order = Order::findById($id);

        if (!$order) { redirect('/'); return; }

        // Security: only show to the order owner or admin
        if (!isAdmin() && ($order['user_id'] ?? null) !== ($_SESSION['user_id'] ?? null)) {
            redirect('/');
            return;
        }

        $geo = getCurrentGeo();
        view('confirmation', compact('order','geo'));
    }
}

// ── AUTH ──────────────────────────────────────────────────
class AuthController {
    public static function loginForm(): void {
        if (isLoggedIn()) redirect(isAdmin() ? '/admin' : '/account');
        view('auth/login');
    }

    public static function login(): void {
        if (!verifyCsrf()) { flash('error','Invalid request.'); redirect('/login'); return; }

        $email    = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) { flash('error','Please fill in all fields.'); redirect('/login'); return; }

        $user = User::findByEmail($email);
        if (!$user || !User::verify($password, $user['password'])) {
            flash('error','Invalid email or password.');
            redirect('/login');
            return;
        }

        User::startSession($user['id'], $user['role']);
        $redirect = sanitize($_GET['redirect'] ?? '');
        redirect($redirect ?: ($user['role']==='admin' ? '/admin' : '/account'));
    }

    public static function registerForm(): void {
        if (isLoggedIn()) redirect('/account');
        view('auth/register');
    }

    public static function register(): void {
        if (!verifyCsrf()) { flash('error','Invalid request.'); redirect('/register'); return; }

        $name     = sanitize($_POST['name'] ?? '');
        $email    = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm'] ?? '';

        if (!$name || !$email || !$password) { flash('error','Please fill in all fields.'); redirect('/register'); return; }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { flash('error','Invalid email address.'); redirect('/register'); return; }

        $pwCheck = User::validatePassword($password);
        if (!$pwCheck['ok']) { flash('error',$pwCheck['msg']); redirect('/register'); return; }
        if ($password !== $confirm) { flash('error','Passwords do not match.'); redirect('/register'); return; }
        if (User::findByEmail($email)) { flash('error','An account with that email already exists.'); redirect('/register'); return; }

        $id = User::create($name, $email, $password);
        User::startSession($id, 'customer');
        flash('success','Welcome to Giftly! 🎉');
        redirect('/account');
    }

    public static function logout(): void {
        User::endSession();
        redirect('/');
    }

    public static function forgotForm(): void {
        view('auth/forgot');
    }

    public static function forgot(): void {
        // Always show success for security
        flash('success','If that email exists, a reset link has been sent! Check your inbox.');
        redirect('/forgot-password');
    }
}

// ── ACCOUNT ───────────────────────────────────────────────
class AccountController {
    public static function dashboard(): void {
        requireAuth();
        $user   = User::current();
        $orders = Order::getByUser($_SESSION['user_id']);
        view('account/dashboard', compact('user','orders'));
    }

    public static function orders(): void {
        requireAuth();
        $orders = Order::getByUser($_SESSION['user_id']);
        view('account/orders', compact('orders'));
    }

    public static function orderDetail(): void {
        requireAuth();
        $id    = $_GET['id'] ?? '';
        $order = Order::findById($id);
        if (!$order || $order['user_id'] != $_SESSION['user_id']) redirect('/account/orders');
        view('account/order-detail', compact('order'));
    }

    public static function wishlist(): void {
        requireAuth();
        $user     = User::current();
        $ids      = $user['wishlist'] ?? [];
        $products = array_filter(array_map(fn($id) => Product::getById($id), $ids));
        view('account/wishlist', compact('products'));
    }

    public static function toggleWishlist(): void {
        requireAuth();
        $productId = (int)($_POST['product_id'] ?? 0);
        $user      = User::current();
        $wishlist  = $user['wishlist'] ?? [];
        $idx       = array_search($productId, $wishlist);
        if ($idx !== false) { array_splice($wishlist, $idx, 1); $msg = 'Removed from wishlist.'; }
        else { $wishlist[] = $productId; $msg = 'Added to wishlist! ❤️'; }
        User::update($_SESSION['user_id'], ['wishlist'=>$wishlist]);
        json(['ok'=>true,'msg'=>$msg,'in_wishlist'=>in_array($productId,$wishlist)]);
    }

    public static function addresses(): void {
        requireAuth();
        $user = User::current();
        view('account/addresses', ['user'=>$user]);
    }

    public static function saveAddress(): void {
        requireAuth();
        $user = User::current();
        $addr = [
            'name'    => sanitize($_POST['name'] ?? ''),
            'street'  => sanitize($_POST['street'] ?? ''),
            'city'    => sanitize($_POST['city'] ?? ''),
            'state'   => sanitize($_POST['state'] ?? ''),
            'zip'     => sanitize($_POST['zip'] ?? ''),
            'country' => sanitize($_POST['country'] ?? 'US'),
            'phone'   => sanitize($_POST['phone'] ?? ''),
        ];
        $addresses = $user['addresses'] ?? [];
        $addresses[] = $addr;
        User::update($_SESSION['user_id'], ['addresses'=>$addresses]);
        json(['ok'=>true,'msg'=>'Address saved!']);
    }

    public static function deleteAddress(): void {
        requireAuth();
        $idx  = (int)($_POST['index'] ?? -1);
        $user = User::current();
        $addrs = $user['addresses'] ?? [];
        if (isset($addrs[$idx])) {
            array_splice($addrs, $idx, 1);
            User::update($_SESSION['user_id'], ['addresses'=>$addrs]);
        }
        json(['ok'=>true]);
    }

    public static function profile(): void {
        requireAuth();
        $user = User::current();
        view('account/profile', compact('user'));
    }

    public static function saveProfile(): void {
        requireAuth();
        $name  = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            json(['ok'=>false,'msg'=>'Invalid name or email.']); return;
        }
        User::update($_SESSION['user_id'], compact('name','email','phone'));
        json(['ok'=>true,'msg'=>'Profile updated!']);
    }

    public static function changePassword(): void {
        requireAuth();
        $current = $_POST['current'] ?? '';
        $new     = $_POST['new'] ?? '';
        $confirm = $_POST['confirm'] ?? '';
        $user    = User::current();
        if (!User::verify($current, $user['password'])) { json(['ok'=>false,'msg'=>'Current password is incorrect.']); return; }
        $check = User::validatePassword($new);
        if (!$check['ok']) { json(['ok'=>false,'msg'=>$check['msg']]); return; }
        if ($new !== $confirm) { json(['ok'=>false,'msg'=>'New passwords do not match.']); return; }
        User::updatePassword($_SESSION['user_id'], $new);
        json(['ok'=>true,'msg'=>'Password updated!']);
    }
}

// ── GEO ───────────────────────────────────────────────────
class GeoController {
    public static function set(): void {
        $code = strtoupper(sanitize($_POST['code'] ?? 'US'));
        $countries = require ROOT . '/config/countries.php';
        if (!isset($countries[$code])) json(['ok'=>false,'msg'=>'Invalid country.']);
        setGeo($code);
        json(['ok'=>true,'country'=>$countries[$code]]);
    }

    public static function countries(): void {
        json(require ROOT . '/config/countries.php');
    }
}

// ── ADMIN ─────────────────────────────────────────────────
class AdminController {
    public static function dashboard(): void {
        requireAdmin();
        $orders   = Order::getAll();
        $revenue  = array_reduce($orders, fn($s,$o) => $s + ($o['status']!=='cancelled'?(float)$o['total']:0), 0);
        $products = Product::getAll();
        $users    = User::getAll();
        $stats    = [
            'revenue'   => $revenue,
            'orders'    => count($orders),
            'products'  => count($products),
            'customers' => count(array_filter($users, fn($u) => $u['role']==='customer')),
        ];
        $recentOrders = array_slice($orders, 0, 10);
        view('admin/dashboard', compact('stats','recentOrders','products'));
    }

    public static function orders(): void {
        requireAdmin();
        $filters = ['status'=>sanitize($_GET['status']??''),'q'=>sanitize($_GET['q']??'')];
        $orders  = Order::getAll($filters);
        view('admin/orders', compact('orders','filters'));
    }

    public static function orderDetail(): void {
        requireAdmin();
        $order = Order::findById($_GET['id'] ?? '');
        if (!$order) redirect('/admin/orders');
        view('admin/order-detail', compact('order'));
    }

    public static function updateStatus(): void {
        requireAdmin();
        $id     = $_GET['id'] ?? '';
        $status = sanitize($_POST['status'] ?? '');
        $note   = sanitize($_POST['note'] ?? '');
        Order::updateStatus($id, $status, $note);
        json(['ok'=>true,'msg'=>'Status updated.']);
    }

    public static function products(): void {
        requireAdmin();
        $products = Product::getAll();
        view('admin/products', compact('products'));
    }

    public static function newProduct(): void {
        requireAdmin();
        $countries = require ROOT . '/config/countries.php';
        view('admin/product-form', ['product'=>null,'countries'=>$countries]);
    }

    public static function saveProduct(): void {
        requireAdmin();
        $data = self::extractProductData();
        // Handle image upload
        if (!empty($_FILES['image']['tmp_name'])) {
            $filename = upload($_FILES['image'], 'products');
            if ($filename) $data['_image'] = $filename;
        }
        $id = Product::save($data);
        if (!empty($data['_image'])) {
            db()->prepare('INSERT INTO product_images (product_id,filename,is_primary) VALUES (?,?,1)')->execute([$id,$data['_image']]);
        }
        flash('success','Product saved!');
        redirect('/admin/products');
    }

    public static function editProduct(): void {
        requireAdmin();
        $product   = Product::getById((int)($_GET['id']??0));
        $countries = require ROOT . '/config/countries.php';
        if (!$product) redirect('/admin/products');
        view('admin/product-form', compact('product','countries'));
    }

    public static function updateProduct(): void {
        requireAdmin();
        $data       = self::extractProductData();
        $data['id'] = (int)($_GET['id'] ?? 0);
        if (!empty($_FILES['image']['tmp_name'])) {
            $filename = upload($_FILES['image'], 'products');
            if ($filename) {
                db()->prepare('UPDATE product_images SET is_primary=0 WHERE product_id=?')->execute([$data['id']]);
                db()->prepare('INSERT INTO product_images (product_id,filename,is_primary) VALUES (?,?,1)')->execute([$data['id'],$filename]);
            }
        }
        Product::save($data);
        flash('success','Product updated!');
        redirect('/admin/products');
    }

    public static function deleteProduct(): void {
        requireAdmin();
        Product::delete((int)($_GET['id']??0));
        json(['ok'=>true]);
    }

    public static function customers(): void {
        requireAdmin();
        $users = User::getAll();
        view('admin/customers', compact('users'));
    }

    public static function coupons(): void {
        requireAdmin();
        $coupons = Coupon::getAll();
        view('admin/coupons', compact('coupons'));
    }

    public static function saveCoupon(): void {
        requireAdmin();
        $code    = strtoupper(sanitize($_POST['code'] ?? ''));
        $type    = sanitize($_POST['type'] ?? 'percent');
        $value   = (float)($_POST['value'] ?? 0);
        $maxUses = !empty($_POST['max_uses']) ? (int)$_POST['max_uses'] : null;
        if (!$code || !$value) json(['ok'=>false,'msg'=>'Invalid coupon data.']);
        Coupon::create($code, $type, $value, $maxUses);
        json(['ok'=>true,'msg'=>'Coupon created!']);
    }

    public static function deleteCoupon(): void {
        requireAdmin();
        Coupon::delete((int)($_GET['id']??0));
        json(['ok'=>true]);
    }

    public static function avatarConfig(): void {
        requireAdmin();
        $product      = Product::getById((int)($_GET['product_id']??0));
        $avatarConfig = $product ? Product::getAvatarConfig($product['id']) : null;
        view('admin/avatar-config', compact('product','avatarConfig'));
    }

    public static function saveAvatarConfig(): void {
        requireAdmin();
        $productId = (int)($_GET['product_id']??0);
        $layers    = json_decode($_POST['layers'] ?? '[]', true);
        $canvasW   = (int)($_POST['canvas_w'] ?? 600);
        $canvasH   = (int)($_POST['canvas_h'] ?? 600);

        $existing = Product::getAvatarConfig($productId);
        if ($existing) {
            db()->prepare('UPDATE avatar_configs SET layers=?,canvas_w=?,canvas_h=? WHERE product_id=?')->execute([json_encode($layers),$canvasW,$canvasH,$productId]);
        } else {
            db()->prepare('INSERT INTO avatar_configs (product_id,layers,canvas_w,canvas_h) VALUES (?,?,?,?)')->execute([$productId,json_encode($layers),$canvasW,$canvasH]);
        }
        json(['ok'=>true,'msg'=>'Avatar config saved!']);
    }

    private static function extractProductData(): array {
        return [
            'name'        => sanitize($_POST['name'] ?? ''),
            'slug'        => slugify(sanitize($_POST['name'] ?? '')),
            'category'    => sanitize($_POST['category'] ?? ''),
            'price'       => (float)($_POST['price'] ?? 0),
            'old_price'   => !empty($_POST['old_price']) ? (float)$_POST['old_price'] : null,
            'emoji'       => sanitize($_POST['emoji'] ?? '🎁'),
            'bg_class'    => sanitize($_POST['bg_class'] ?? 'bg-mug'),
            'badge'       => sanitize($_POST['badge'] ?? ''),
            'description' => sanitize($_POST['description'] ?? ''),
            'fields'      => array_filter(array_map('sanitize', (array)($_POST['fields'] ?? []))),
            'ships_to'    => array_filter(array_map('sanitize', (array)($_POST['ships_to'] ?? []))),
            'occasions'   => array_filter(array_map('sanitize', (array)($_POST['occasions'] ?? []))),
            'stock'       => (int)($_POST['stock'] ?? 99),
            'active'      => (int)($_POST['active'] ?? 1),
        ];
    }
}
