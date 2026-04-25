-- =============================================
-- Kantha Rice Millet N Poha — Database Install
-- Run this once in phpMyAdmin or MySQL CLI
-- =============================================

CREATE DATABASE IF NOT EXISTS kantha_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kantha_db;

-- Products
CREATE TABLE IF NOT EXISTS products (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(200)  NOT NULL,
  name_tamil  VARCHAR(200)  DEFAULT '',
  category    VARCHAR(100)  DEFAULT 'Rice',
  description TEXT,
  price       VARCHAR(50)   DEFAULT '',
  offer_price VARCHAR(50)   DEFAULT '',
  img_url     VARCHAR(500)  DEFAULT '',
  img_path    VARCHAR(500)  DEFAULT '',
  status      ENUM('active','inactive') DEFAULT 'active',
  sort_order  INT           DEFAULT 0,
  created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

-- Product Images
CREATE TABLE IF NOT EXISTS product_images (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  img_path   VARCHAR(500) NOT NULL,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Product Views
CREATE TABLE IF NOT EXISTS product_views (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Site Reviews (homepage carousel)
CREATE TABLE IF NOT EXISTS site_reviews (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(150) NOT NULL,
  location   VARCHAR(150) DEFAULT '',
  rating     TINYINT      DEFAULT 5,
  review_text TEXT,
  avatar_url VARCHAR(500) DEFAULT '',
  review_date VARCHAR(50) DEFAULT '',
  status     ENUM('active','inactive') DEFAULT 'active',
  created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

-- Product Reviews
CREATE TABLE IF NOT EXISTS product_reviews (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT          NOT NULL,
  name       VARCHAR(150) NOT NULL,
  rating     TINYINT      DEFAULT 5,
  review_text TEXT,
  avatar_url VARCHAR(500) DEFAULT '',
  review_date VARCHAR(50) DEFAULT '',
  created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Site Content (CMS sections)
CREATE TABLE IF NOT EXISTS site_content (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  `key`      VARCHAR(100) UNIQUE NOT NULL,
  value      TEXT,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Gallery
CREATE TABLE IF NOT EXISTS gallery (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  img_url    VARCHAR(500) DEFAULT '',
  img_path   VARCHAR(500) DEFAULT '',
  caption    VARCHAR(300) DEFAULT '',
  sort_order INT          DEFAULT 0,
  status     ENUM('active','inactive') DEFAULT 'active',
  created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

-- Contact Messages
CREATE TABLE IF NOT EXISTS contact_messages (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(150) NOT NULL,
  phone      VARCHAR(50)  DEFAULT '',
  product    VARCHAR(200) DEFAULT '',
  message    TEXT,
  created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- Default site content
-- =============================================
INSERT IGNORE INTO site_content (`key`, value) VALUES
('hero_title',         'Pure Grains,\nAncient Wisdom'),
('hero_subtitle',      'Traditional Rice Millet N Poha'),
('hero_badge',         'Farm to Table · Tamil Nadu'),
('hero_desc',          'Bringing you the finest traditional rice varieties, millets, and poha — handpicked from the farms of Tamil Nadu and packed with love and purity.'),
('hero_btn1',          'Explore Products'),
('hero_btn2',          'Order on WhatsApp'),
('hero_logo_url',      ''),
('hero_image_url',     ''),
('why_title',          'Why Choose Kantha?'),
('why_feat1_icon',     '🌿'),
('why_feat1_title',    '100% Natural'),
('why_feat1_desc',     'No artificial colours, chemicals or preservatives. Pure as nature intended.'),
('why_feat2_icon',     '🏡'),
('why_feat2_title',    'Farm Direct'),
('why_feat2_desc',     'Sourced directly from trusted Tamil Nadu farmers for freshness guaranteed.'),
('why_feat3_icon',     '🧹'),
('why_feat3_title',    'Hygienically Packed'),
('why_feat3_desc',     'Cleaned, sorted and packed under strict hygienic conditions every batch.'),
('why_feat4_icon',     '🚚'),
('why_feat4_title',    'Quick Delivery'),
('why_feat4_desc',     'Fast and reliable delivery right to your doorstep across India.'),
('why_feat5_icon',     '💰'),
('why_feat5_title',    'Affordable Price'),
('why_feat5_desc',     'Best quality at honest prices — because good food should be for everyone.'),
('why_feat6_icon',     '⭐'),
('why_feat6_title',    'Trusted Quality'),
('why_feat6_desc',     'Hundreds of happy families trust Kantha for their daily grain needs.'),
('about_title',        'About Kantha'),
('about_p1',           'Kantha Traditional Rice Millet N Poha was born out of a deep love for the wholesome foods our ancestors ate. We believe that the grains that nourished generations of Tamil families deserve to find their place back on modern tables.'),
('about_p2',           'From the paddy fields of Tamil Nadu to your kitchen, we ensure every grain is carefully selected, cleaned, and packed with hygiene and care. Our products carry no artificial treatments — just pure, natural goodness.'),
('about_p3',           'Our mission: To make traditional, nutritious foods accessible and affordable for every family in India.'),
('stat1_num',          '5+'),
('stat1_label',        'Years'),
('stat2_num',          '500+'),
('stat2_label',        'Happy Customers'),
('stat3_num',          '100%'),
('stat3_label',        'Natural'),
('about_logo_url',     ''),
('gallery_title',      'Gallery'),
('gallery_note',       'Gallery photos will be updated with your product images'),
('reviews_title',      'Customer Reviews'),
('contact_title',      'Contact Us'),
('contact_info_title', 'Get In Touch'),
('contact_form_title', 'Send a Message'),
('contact_phone',      '+91 90807 05064'),
('contact_email',      'kantha@gmail.com'),
('contact_address',    'Tamil Nadu, India'),
('contact_wa',         'https://wa.me/919080705064'),
('footer_brand',       'KANTHA · கந்தா'),
('footer_copy',        '© 2025 Kantha Traditional Rice Millet N Poha. All rights reserved.');

-- =============================================
-- Sample Products
-- =============================================
INSERT IGNORE INTO products (name, name_tamil, category, description, price, status) VALUES
('Sona Masoori Rice',      'சோனா மசூரி அரிசி',   'Rice',   'Premium quality Sona Masoori rice, light and fluffy. Ideal for daily cooking and biryani.',             '₹80/kg',  'active'),
('Kuthiravali (Barnyard)', 'குதிரைவாலி',           'Millet',  'Rich in iron and fibre. A powerhouse millet perfect for pongal, porridge and breakfast dishes.',      '₹120/kg', 'active'),
('Thinai (Foxtail Millet)','தினை',                 'Millet',  'High in protein and antioxidants. Great for dosa, idli and porridge. A traditional Tamil staple.',     '₹110/kg', 'active'),
('Aval / Poha (Thick)',    'அவல் (கனமான)',         'Poha',    'Thick beaten rice, perfect for upma, chivda and quick snacks. Made from the finest paddy.',            '₹60/kg',  'active'),
('Kambu (Pearl Millet)',   'கம்பு',                'Millet',  'Energy-rich millet known for its cooling properties. Best for kanji, roti and ladoo.',                '₹90/kg',  'active'),
('Varagu (Kodo Millet)',   'வரகு',                 'Millet',  'Light on the stomach and great for diabetics. Used in rice dishes, porridge and khichdi.',             '₹100/kg', 'active'),
('Hand Pounded Red Rice',  'கை குத்தல் சிவப்பு அரிசி','Rice','Traditional hand-pounded red rice. Rich in bran and nutrients, ideal for health-conscious families.','₹95/kg',  'active'),
('Aval / Poha (Thin)',     'அவல் (மெல்லிய)',       'Poha',    'Thin beaten rice for curd rice, snacks and quick breakfast preparations.',                             '₹55/kg',  'active');
