-- ============================================================
--  GIFTLY — PostgreSQL Schema for Render.com
-- ============================================================

CREATE TABLE IF NOT EXISTS users (
  id         SERIAL PRIMARY KEY,
  name       VARCHAR(120) NOT NULL,
  email      VARCHAR(180) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  role       VARCHAR(20) DEFAULT 'customer',
  phone      VARCHAR(30),
  addresses  JSONB DEFAULT '[]',
  wishlist   JSONB DEFAULT '[]',
  created_at TIMESTAMP DEFAULT NOW(),
  updated_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS products (
  id          SERIAL PRIMARY KEY,
  name        VARCHAR(200) NOT NULL,
  slug        VARCHAR(220) NOT NULL UNIQUE,
  category    VARCHAR(60) NOT NULL,
  price       DECIMAL(10,2) NOT NULL,
  old_price   DECIMAL(10,2),
  emoji       VARCHAR(10) DEFAULT '🎁',
  bg_class    VARCHAR(30) DEFAULT 'bg-mug',
  badge       VARCHAR(40),
  description TEXT,
  fields      JSONB DEFAULT '[]',
  ships_to    JSONB,
  occasions   JSONB DEFAULT '[]',
  stock       INTEGER DEFAULT 99,
  sold        INTEGER DEFAULT 0,
  rating      DECIMAL(3,2) DEFAULT 4.80,
  reviews     INTEGER DEFAULT 0,
  active      SMALLINT DEFAULT 1,
  sort_order  INTEGER DEFAULT 0,
  created_at  TIMESTAMP DEFAULT NOW(),
  updated_at  TIMESTAMP DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS product_images (
  id         SERIAL PRIMARY KEY,
  product_id INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,
  filename   VARCHAR(255) NOT NULL,
  alt        VARCHAR(200),
  sort_order INTEGER DEFAULT 0,
  is_primary SMALLINT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS avatar_configs (
  id         SERIAL PRIMARY KEY,
  product_id INTEGER NOT NULL UNIQUE REFERENCES products(id) ON DELETE CASCADE,
  layers     JSONB NOT NULL DEFAULT '[]',
  canvas_w   INTEGER DEFAULT 600,
  canvas_h   INTEGER DEFAULT 600,
  created_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS orders (
  id             VARCHAR(30) PRIMARY KEY,
  user_id        INTEGER REFERENCES users(id) ON DELETE SET NULL,
  guest_email    VARCHAR(180),
  status         VARCHAR(20) DEFAULT 'pending',
  subtotal       DECIMAL(10,2) NOT NULL,
  shipping       DECIMAL(10,2) DEFAULT 0,
  tax            DECIMAL(10,2) DEFAULT 0,
  discount       DECIMAL(10,2) DEFAULT 0,
  total          DECIMAL(10,2) NOT NULL,
  coupon_code    VARCHAR(30),
  payment_method VARCHAR(30) NOT NULL,
  payment_last4  VARCHAR(4),
  payment_status VARCHAR(20) DEFAULT 'pending',
  address        JSONB NOT NULL DEFAULT '{}',
  notes          TEXT,
  country_code   VARCHAR(3) DEFAULT 'US',
  currency       VARCHAR(5) DEFAULT 'USD',
  created_at     TIMESTAMP DEFAULT NOW(),
  updated_at     TIMESTAMP DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS order_items (
  id              SERIAL PRIMARY KEY,
  order_id        VARCHAR(30) NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
  product_id      INTEGER REFERENCES products(id) ON DELETE SET NULL,
  product_name    VARCHAR(200) NOT NULL,
  product_emoji   VARCHAR(10) DEFAULT '🎁',
  product_bg      VARCHAR(30) DEFAULT 'bg-mug',
  price           DECIMAL(10,2) NOT NULL,
  qty             INTEGER NOT NULL DEFAULT 1,
  personalization JSONB DEFAULT '{}',
  avatar_data     JSONB
);

CREATE TABLE IF NOT EXISTS order_timeline (
  id         SERIAL PRIMARY KEY,
  order_id   VARCHAR(30) NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
  status     VARCHAR(40) NOT NULL,
  note       VARCHAR(255),
  created_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS coupons (
  id         SERIAL PRIMARY KEY,
  code       VARCHAR(30) NOT NULL UNIQUE,
  type       VARCHAR(10) DEFAULT 'percent',
  value      DECIMAL(10,2) NOT NULL,
  min_order  DECIMAL(10,2) DEFAULT 0,
  uses       INTEGER DEFAULT 0,
  max_uses   INTEGER,
  active     SMALLINT DEFAULT 1,
  expires_at TIMESTAMP,
  created_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS reviews (
  id         SERIAL PRIMARY KEY,
  product_id INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,
  user_id    INTEGER REFERENCES users(id) ON DELETE SET NULL,
  name       VARCHAR(80) NOT NULL,
  rating     SMALLINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
  text       TEXT NOT NULL,
  verified   SMALLINT DEFAULT 0,
  approved   SMALLINT DEFAULT 1,
  created_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS subscribers (
  id         SERIAL PRIMARY KEY,
  email      VARCHAR(180) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS settings (
  key   VARCHAR(80) PRIMARY KEY,
  value TEXT NOT NULL
);

-- ── SEED DATA ─────────────────────────────────────────────

INSERT INTO users (name,email,password,role) VALUES
('Admin','admin@giftly.com','$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin')
ON CONFLICT (email) DO NOTHING;

INSERT INTO products (name,slug,category,price,old_price,emoji,bg_class,badge,description,fields,ships_to,occasions,stock,sold,rating,reviews) VALUES
('Custom Photo Mug','custom-photo-mug','mugs',18.99,24.99,'☕','bg-mug','Bestseller','Premium 11oz ceramic mug. Add your photo, names, and a personal message. Dishwasher safe.','["photo","line1","line2"]'::jsonb,NULL,'["birthday","anniversary","mothers_day"]'::jsonb,99,342,4.90,1248),
('Custom Name Blanket','custom-name-blanket','blankets',39.99,NULL,'🛌','bg-blanket',NULL,'Ultra-soft 60x80" fleece blanket. Personalize with names, a special quote, and choose from 12 designs.','["name","quote","design"]'::jsonb,NULL,'["birthday","christmas","anniversary"]'::jsonb,45,218,4.80,874),
('Personalized T-Shirt','personalized-tshirt','shirts',22.99,29.99,'👕','bg-shirt','Sale','Unisex 100% cotton tee. Add custom text, choose colors, and pick your size.','["text","color","size"]'::jsonb,'["US","GB","AU","CA"]'::jsonb,'["birthday","christmas"]'::jsonb,80,195,4.70,652),
('Photo Canvas Print','photo-canvas-print','canvas',44.99,NULL,'🖼️','bg-canvas',NULL,'Gallery-wrapped canvas print with your photo. Ready to hang. Available in 3 sizes.','["photo","size","caption"]'::jsonb,NULL,'["anniversary","wedding","birthday"]'::jsonb,60,187,4.90,419),
('Custom Ornament','custom-ornament','ornaments',12.99,16.99,'🎄','bg-ornament','Sale','Personalized keepsake ornament. Add a photo or names. Perfect for Christmas gifting.','["photo","year","names"]'::jsonb,'["US","CA","GB","AU","NZ"]'::jsonb,'["christmas"]'::jsonb,120,410,4.80,321),
('Photo Puzzle','photo-puzzle','puzzles',29.99,NULL,'🧩','bg-puzzle','New','500-piece custom photo puzzle. A fun and unique way to showcase your favorite memories.','["photo","title"]'::jsonb,NULL,'["birthday","christmas"]'::jsonb,35,89,4.60,204),
('Couple Portrait Canvas','couple-portrait-canvas','canvas',54.99,69.99,'💑','bg-canvas','Hot','Stunning couple portrait in watercolor style. Provide your photo and we transform it into art.','["photo","names","date"]'::jsonb,NULL,'["anniversary","wedding","valentines"]'::jsonb,30,278,4.90,556),
('Family Name Sign','family-name-sign','decor',34.99,NULL,'🏡','bg-decor','New','Beautiful wooden-style family name wall sign. Personalize with your family name and established year.','["family_name","year","style"]'::jsonb,'["US","CA","GB","AU","NZ","SG"]'::jsonb,'["anniversary","wedding"]'::jsonb,50,143,4.70,188)
ON CONFLICT (slug) DO NOTHING;

INSERT INTO coupons (code,type,value,max_uses) VALUES
('GIFT20','percent',20.00,NULL),
('SAVE10','percent',10.00,NULL),
('WELCOME15','percent',15.00,100)
ON CONFLICT (code) DO NOTHING;

INSERT INTO settings (key,value) VALUES
('site_name','Giftly'),('currency','USD'),
('free_shipping_threshold','50.00'),('shipping_cost','5.99'),
('tax_rate','0.08'),('order_prefix','ORD')
ON CONFLICT (key) DO NOTHING;

INSERT INTO reviews (product_id,name,rating,text,verified) VALUES
(1,'Sarah M.',5,'Absolutely love it! Quality is incredible. My mom cried when she saw it.',1),
(1,'James T.',5,'Ordered for my wife''s birthday. Personalization looks exactly like the preview.',1),
(1,'Priya K.',4,'Great product, delivery quicker than expected. Would definitely order again.',1)
ON CONFLICT DO NOTHING;
