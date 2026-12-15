-- StokCerdas AI Database Dump (MySQL / MariaDB Compatible)
-- Project Akhir Praktikum Laravel

CREATE DATABASE IF NOT EXISTS stokcerdas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE stokcerdas_db;

BEGIN TRANSACTION;
CREATE TABLE ai_predictions (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    product_id INTEGER NOT NULL,
    predicted_daily_demand NUMERIC(8,2) NOT NULL,
    predicted_7day_demand NUMERIC(8,2) NOT NULL,
    predicted_30day_demand NUMERIC(8,2) NOT NULL,
    recommended_restock_qty INTEGER NOT NULL DEFAULT 0,
    safety_stock INTEGER NOT NULL DEFAULT 0,
    reorder_point INTEGER NOT NULL DEFAULT 0,
    days_until_stockout NUMERIC(6,1) NOT NULL DEFAULT 0,
    confidence_score NUMERIC(5,2) NOT NULL DEFAULT 85.0,
    trend_direction VARCHAR(30) NOT NULL DEFAULT 'Stabil',
    trend_slope NUMERIC(8,4) NOT NULL DEFAULT 0,
    model_name VARCHAR(80) NOT NULL DEFAULT 'Hybrid OLS Regression + WMA',
    insight_summary TEXT NULL,
    generated_at DATETIME NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
INSERT INTO `ai_predictions` VALUES(1,1,5.15,36.05,154.5,73,6,17,1.2,92.8,'Naik (Meningkat)',0.0796,'Hybrid OLS Regression + WMA','PERLU RESTOCK: Laju penjualan 5.15 Karung/hari (tren Naik (Meningkat)). Stok saat ini (6 Karung) diperkirakan habis dalam 1.2 hari. Disarankan pesan 73 Karung ke PT Sumber Pangan Sejahtera.','2026-12-15 06:49:05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `ai_predictions` VALUES(2,2,6.68,46.76,200.4,93,8,22,1.3,93.1,'Naik (Meningkat)',0.0816,'Hybrid OLS Regression + WMA','PERLU RESTOCK: Laju penjualan 6.68 Pouch/hari (tren Naik (Meningkat)). Stok saat ini (9 Pouch) diperkirakan habis dalam 1.3 hari. Disarankan pesan 93 Pouch ke CV Mitra Sembako Nusantara.','2026-12-15 06:49:05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `ai_predictions` VALUES(3,3,7.66,53.62,229.8,110,10,18,1,93.1,'Naik (Meningkat)',0.121,'Hybrid OLS Regression + WMA','PERLU RESTOCK: Laju penjualan 7.66 Bungkus/hari (tren Naik (Meningkat)). Stok saat ini (8 Bungkus) diperkirakan habis dalam 1.0 hari. Disarankan pesan 110 Bungkus ke PT Sumber Pangan Sejahtera.','2026-12-15 06:49:05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `ai_predictions` VALUES(4,4,4.32,30.24,129.6,62,5,14,0.9,92.5,'Naik (Meningkat)',0.0861,'Hybrid OLS Regression + WMA','PERLU RESTOCK: Laju penjualan 4.32 Dus/hari (tren Naik (Meningkat)). Stok saat ini (4 Dus) diperkirakan habis dalam 0.9 hari. Disarankan pesan 62 Dus ke UD Grosir Makmur Abadi.','2026-12-15 06:49:05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `ai_predictions` VALUES(5,5,3.92,27.44,117.6,0,6,14,6.1,92.5,'Stabil',0.0138,'Hybrid OLS Regression + WMA','AMAN: Persediaan 24 Bungkus mencukupi untuk ±6.1 hari ke depan (di atas Reorder Point 14 Bungkus). Belum perlu pembelian ulang.','2026-12-15 06:49:05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `ai_predictions` VALUES(6,6,3.97,27.79,119.1,53,8,20,2.8,92.6,'Stabil',0.0423,'Hybrid OLS Regression + WMA','PERLU RESTOCK: Laju penjualan 3.97 Kaleng/hari (tren Stabil). Stok saat ini (11 Kaleng) diperkirakan habis dalam 2.8 hari. Disarankan pesan 53 Kaleng ke PT Distribusi Prima Consumer.','2026-12-15 06:49:05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `ai_predictions` VALUES(7,7,2.15,15.05,64.5,0,8,13,14.9,92.3,'Stabil',-0.0392,'Hybrid OLS Regression + WMA','AMAN: Persediaan 32 Bungkus mencukupi untuk ±14.9 hari ke depan (di atas Reorder Point 13 Bungkus). Belum perlu pembelian ulang.','2026-12-15 06:49:05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `ai_predictions` VALUES(8,8,5.97,41.79,179.1,84,5,11,0.8,92.5,'Naik (Meningkat)',0.1277,'Hybrid OLS Regression + WMA','PERLU RESTOCK: Laju penjualan 5.97 Tray/hari (tren Naik (Meningkat)). Stok saat ini (5 Tray) diperkirakan habis dalam 0.8 hari. Disarankan pesan 84 Tray ke UD Grosir Makmur Abadi.','2026-12-15 06:49:05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `ai_predictions` VALUES(9,9,1.88,13.16,56.4,0,5,11,14.9,92.1,'Stabil',-0.0211,'Hybrid OLS Regression + WMA','AMAN: Persediaan 28 Pouch mencukupi untuk ±14.9 hari ke depan (di atas Reorder Point 11 Pouch). Belum perlu pembelian ulang.','2026-12-15 06:49:05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `ai_predictions` VALUES(10,10,2.04,14.28,61.2,0,5,12,9.3,92.3,'Stabil',0.0202,'Hybrid OLS Regression + WMA','AMAN: Persediaan 19 Bungkus mencukupi untuk ±9.3 hari ke depan (di atas Reorder Point 12 Bungkus). Belum perlu pembelian ulang.','2026-12-15 06:49:05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `ai_predictions` VALUES(11,11,3.23,22.61,96.9,0,6,13,10.8,92.4,'Stabil',0.04,'Hybrid OLS Regression + WMA','AMAN: Persediaan 35 Kotak mencukupi untuk ±10.8 hari ke depan (di atas Reorder Point 13 Kotak). Belum perlu pembelian ulang.','2026-12-15 06:49:05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `ai_predictions` VALUES(12,12,2.57,17.99,77.1,28,6,12,5.4,92.4,'Stabil',0.0051,'Hybrid OLS Regression + WMA','PERLU RESTOCK: Laju penjualan 2.57 Pouch/hari (tren Stabil). Stok saat ini (14 Pouch) diperkirakan habis dalam 5.4 hari. Disarankan pesan 28 Pouch ke UD Grosir Makmur Abadi.','2026-12-15 06:49:05','2026-12-15 06:49:05','2026-12-15 06:49:05');
CREATE TABLE cache (
    key VARCHAR(255) PRIMARY KEY,
    value TEXT NOT NULL,
    expiration INTEGER NOT NULL
);
CREATE TABLE cache_locks (
    key VARCHAR(255) PRIMARY KEY,
    owner VARCHAR(255) NOT NULL,
    expiration INTEGER NOT NULL
);
CREATE TABLE categories (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);
INSERT INTO `categories` VALUES(1,'Beras & Biji-bijian','Beras premium, medium, ketan, dan kacang-kacangan','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `categories` VALUES(2,'Minyak & Lemak','Minyak goreng kemasan, curah, margarin, dan mentega','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `categories` VALUES(3,'Gula & Bahan Kue','Gula pasir, gula merah, tepung terigu, dan tapioka','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `categories` VALUES(4,'Mie Instan & Makanan Kering','Mie instan kuah/goreng, bihun, dan makanan siap masak','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `categories` VALUES(5,'Minuman, Kopi & Susu','Kopi bubuk, teh celup, susu kental manis, dan air mineral','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `categories` VALUES(6,'Kebutuhan Rumah Tangga','Sabun cuci piring, deterjen, sabun mandi, dan kebersihan','2026-12-15 06:49:05','2026-12-15 06:49:05');
CREATE TABLE migrations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    migration VARCHAR(255) NOT NULL,
    batch INTEGER NOT NULL
);
INSERT INTO `migrations` VALUES(1,'0001_01_01_000000_create_users_table',1);
INSERT INTO `migrations` VALUES(2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO `migrations` VALUES(3,'2026_01_01_000001_create_categories_table',1);
INSERT INTO `migrations` VALUES(4,'2026_01_01_000002_create_suppliers_table',1);
INSERT INTO `migrations` VALUES(5,'2026_01_01_000003_create_products_table',1);
INSERT INTO `migrations` VALUES(6,'2026_01_01_000004_create_stock_transactions_table',1);
INSERT INTO `migrations` VALUES(7,'2026_01_01_000005_create_ai_predictions_table',1);
CREATE TABLE password_reset_tokens (
    email VARCHAR(255) PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at DATETIME NULL
);
CREATE TABLE products (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    category_id INTEGER NOT NULL,
    supplier_id INTEGER NOT NULL,
    sku VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    unit VARCHAR(30) NOT NULL DEFAULT 'Pcs',
    buy_price NUMERIC(12,2) NOT NULL,
    sell_price NUMERIC(12,2) NOT NULL,
    stock INTEGER NOT NULL DEFAULT 0,
    min_stock INTEGER NOT NULL DEFAULT 10,
    lead_time_days INTEGER NOT NULL DEFAULT 2,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE RESTRICT
);
INSERT INTO `products` VALUES(1,1,1,'BRS-001','Beras Premium Pandan Wangi 5kg','Karung',64000,72000,6,12,2,'2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `products` VALUES(2,2,2,'MYK-002','Minyak Goreng Sawit Kita 2L','Pouch',31000,35500,9,15,2,'2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `products` VALUES(3,3,1,'GLA-003','Gula Pasir Putih Kristal 1kg','Bungkus',15500,17500,8,20,1,'2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `products` VALUES(4,4,3,'MIE-004','Indomie Goreng Original (1 Dus)','Dus',108000,118000,4,10,2,'2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `products` VALUES(5,5,4,'KOP-005','Kopi Kapal Api Special 165g','Bungkus',13500,15500,24,12,2,'2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `products` VALUES(6,5,4,'SUS-006','Susu Kental Manis Putih 370g','Kaleng',11200,13000,11,15,3,'2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `products` VALUES(7,3,2,'TPG-007','Tepung Terigu Segitiga Biru 1kg','Bungkus',11500,13500,32,15,2,'2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `products` VALUES(8,1,3,'TLR-008','Telur Ayam Negeri Segar (1 Tray)','Tray',48000,54000,5,10,1,'2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `products` VALUES(9,6,4,'SBN-009','Sabun Cuci Piring Jeruk Nipis 750ml','Pouch',12800,15000,28,10,3,'2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `products` VALUES(10,6,4,'DTR-010','Deterjen Bubuk Bersih Wangi 800g','Bungkus',16500,19500,19,10,3,'2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `products` VALUES(11,5,2,'TEH-011','Teh Celup Melati Isi 25 Kantong','Kotak',6200,7500,35,12,2,'2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `products` VALUES(12,4,3,'KCP-012','Kecap Manis Refill 550ml','Pouch',17500,20500,14,12,2,'2026-12-15 06:49:05','2026-12-15 06:49:05');
CREATE TABLE sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id INTEGER NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    payload TEXT NOT NULL,
    last_activity INTEGER NOT NULL
);
CREATE TABLE stock_transactions (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    product_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    type VARCHAR(10) NOT NULL,
    quantity INTEGER NOT NULL,
    unit_price NUMERIC(12,2) NOT NULL,
    total_price NUMERIC(14,2) NOT NULL,
    notes VARCHAR(255) NULL,
    transaction_date DATE NOT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
INSERT INTO `stock_transactions` VALUES(1,1,1,'in',46,64000,2944000,'Restock rutin dari supplier','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(2,1,1,'out',3,72000,216000,'Penjualan harian toko','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(3,1,1,'out',1,72000,72000,'Penjualan harian toko','2026-11-17','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(4,1,1,'out',4,72000,288000,'Penjualan harian toko','2026-11-18','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(5,1,1,'out',3,72000,216000,'Penjualan harian toko','2026-11-19','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(6,1,1,'out',5,72000,360000,'Penjualan harian toko','2026-11-20','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(7,1,1,'out',5,72000,360000,'Penjualan harian toko','2026-11-21','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(8,1,1,'out',4,72000,288000,'Penjualan harian toko','2026-11-22','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(9,1,1,'out',6,72000,432000,'Penjualan harian toko','2026-11-23','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(10,1,1,'out',3,72000,216000,'Penjualan harian toko','2026-11-24','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(11,1,1,'out',3,72000,216000,'Penjualan harian toko','2026-11-25','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(12,1,1,'in',46,64000,2944000,'Restock rutin dari supplier','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(13,1,1,'out',2,72000,144000,'Penjualan harian toko','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(14,1,1,'out',6,72000,432000,'Penjualan harian toko','2026-11-27','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(15,1,1,'out',4,72000,288000,'Penjualan harian toko','2026-11-28','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(16,1,1,'out',2,72000,144000,'Penjualan harian toko','2026-11-29','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(17,1,1,'out',6,72000,432000,'Penjualan harian toko','2026-11-30','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(18,1,1,'out',4,72000,288000,'Penjualan harian toko','2026-12-01','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(19,1,1,'out',2,72000,144000,'Penjualan harian toko','2026-12-02','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(20,1,1,'out',3,72000,216000,'Penjualan harian toko','2026-12-03','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(21,1,1,'out',7,72000,504000,'Penjualan harian toko','2026-12-04','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(22,1,1,'out',3,72000,216000,'Penjualan harian toko','2026-12-05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(23,1,1,'in',46,64000,2944000,'Restock rutin dari supplier','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(24,1,1,'out',7,72000,504000,'Penjualan harian toko','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(25,1,1,'out',7,72000,504000,'Penjualan harian toko','2026-12-07','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(26,1,1,'out',6,72000,432000,'Penjualan harian toko','2026-12-08','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(27,1,1,'out',6,72000,432000,'Penjualan harian toko','2026-12-09','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(28,1,1,'out',7,72000,504000,'Penjualan harian toko','2026-12-10','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(29,1,1,'out',4,72000,288000,'Penjualan harian toko','2026-12-11','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(30,1,1,'out',6,72000,432000,'Penjualan harian toko','2026-12-12','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(31,1,1,'out',5,72000,360000,'Penjualan harian toko','2026-12-13','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(32,1,1,'out',5,72000,360000,'Penjualan harian toko','2026-12-14','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(33,1,1,'out',3,72000,216000,'Penjualan harian toko','2026-12-15','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(34,2,1,'in',60,31000,1860000,'Restock rutin dari supplier','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(35,2,1,'out',6,35500,213000,'Penjualan harian toko','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(36,2,1,'out',2,35500,71000,'Penjualan harian toko','2026-11-17','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(37,2,1,'out',6,35500,213000,'Penjualan harian toko','2026-11-18','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(38,2,1,'out',3,35500,106500,'Penjualan harian toko','2026-11-19','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(39,2,1,'out',4,35500,142000,'Penjualan harian toko','2026-11-20','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(40,2,1,'out',5,35500,177500,'Penjualan harian toko','2026-11-21','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(41,2,1,'out',6,35500,213000,'Penjualan harian toko','2026-11-22','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(42,2,1,'out',4,35500,142000,'Penjualan harian toko','2026-11-23','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(43,2,1,'out',7,35500,248500,'Penjualan harian toko','2026-11-24','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(44,2,1,'out',6,35500,213000,'Penjualan harian toko','2026-11-25','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(45,2,1,'in',60,31000,1860000,'Restock rutin dari supplier','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(46,2,1,'out',5,35500,177500,'Penjualan harian toko','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(47,2,1,'out',3,35500,106500,'Penjualan harian toko','2026-11-27','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(48,2,1,'out',6,35500,213000,'Penjualan harian toko','2026-11-28','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(49,2,1,'out',7,35500,248500,'Penjualan harian toko','2026-11-29','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(50,2,1,'out',4,35500,142000,'Penjualan harian toko','2026-11-30','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(51,2,1,'out',8,35500,284000,'Penjualan harian toko','2026-12-01','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(52,2,1,'out',5,35500,177500,'Penjualan harian toko','2026-12-02','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(53,2,1,'out',5,35500,177500,'Penjualan harian toko','2026-12-03','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(54,2,1,'out',5,35500,177500,'Penjualan harian toko','2026-12-04','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(55,2,1,'out',6,35500,213000,'Penjualan harian toko','2026-12-05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(56,2,1,'in',60,31000,1860000,'Restock rutin dari supplier','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(57,2,1,'out',4,35500,142000,'Penjualan harian toko','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(58,2,1,'out',7,35500,248500,'Penjualan harian toko','2026-12-07','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(59,2,1,'out',7,35500,248500,'Penjualan harian toko','2026-12-08','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(60,2,1,'out',8,35500,284000,'Penjualan harian toko','2026-12-09','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(61,2,1,'out',5,35500,177500,'Penjualan harian toko','2026-12-10','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(62,2,1,'out',8,35500,284000,'Penjualan harian toko','2026-12-11','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(63,2,1,'out',5,35500,177500,'Penjualan harian toko','2026-12-12','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(64,2,1,'out',6,35500,213000,'Penjualan harian toko','2026-12-13','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(65,2,1,'out',7,35500,248500,'Penjualan harian toko','2026-12-14','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(66,2,1,'out',7,35500,248500,'Penjualan harian toko','2026-12-15','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(67,3,1,'in',66,15500,1023000,'Restock rutin dari supplier','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(68,3,1,'out',3,17500,52500,'Penjualan harian toko','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(69,3,1,'out',5,17500,87500,'Penjualan harian toko','2026-11-17','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(70,3,1,'out',3,17500,52500,'Penjualan harian toko','2026-11-18','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(71,3,1,'out',6,17500,105000,'Penjualan harian toko','2026-11-19','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(72,3,1,'out',5,17500,87500,'Penjualan harian toko','2026-11-20','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(73,3,1,'out',6,17500,105000,'Penjualan harian toko','2026-11-21','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(74,3,1,'out',3,17500,52500,'Penjualan harian toko','2026-11-22','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(75,3,1,'out',6,17500,105000,'Penjualan harian toko','2026-11-23','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(76,3,1,'out',4,17500,70000,'Penjualan harian toko','2026-11-24','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(77,3,1,'out',4,17500,70000,'Penjualan harian toko','2026-11-25','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(78,3,1,'in',66,15500,1023000,'Restock rutin dari supplier','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(79,3,1,'out',7,17500,122500,'Penjualan harian toko','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(80,3,1,'out',8,17500,140000,'Penjualan harian toko','2026-11-27','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(81,3,1,'out',8,17500,140000,'Penjualan harian toko','2026-11-28','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(82,3,1,'out',6,17500,105000,'Penjualan harian toko','2026-11-29','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(83,3,1,'out',6,17500,105000,'Penjualan harian toko','2026-11-30','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(84,3,1,'out',5,17500,87500,'Penjualan harian toko','2026-12-01','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(85,3,1,'out',7,17500,122500,'Penjualan harian toko','2026-12-02','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(86,3,1,'out',6,17500,105000,'Penjualan harian toko','2026-12-03','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(87,3,1,'out',6,17500,105000,'Penjualan harian toko','2026-12-04','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(88,3,1,'out',6,17500,105000,'Penjualan harian toko','2026-12-05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(89,3,1,'in',66,15500,1023000,'Restock rutin dari supplier','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(90,3,1,'out',7,17500,122500,'Penjualan harian toko','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(91,3,1,'out',5,17500,87500,'Penjualan harian toko','2026-12-07','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(92,3,1,'out',9,17500,157500,'Penjualan harian toko','2026-12-08','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(93,3,1,'out',8,17500,140000,'Penjualan harian toko','2026-12-09','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(94,3,1,'out',5,17500,87500,'Penjualan harian toko','2026-12-10','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(95,3,1,'out',7,17500,122500,'Penjualan harian toko','2026-12-11','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(96,3,1,'out',6,17500,105000,'Penjualan harian toko','2026-12-12','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(97,3,1,'out',9,17500,157500,'Penjualan harian toko','2026-12-13','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(98,3,1,'out',8,17500,140000,'Penjualan harian toko','2026-12-14','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(99,3,1,'out',8,17500,140000,'Penjualan harian toko','2026-12-15','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(100,4,1,'in',34,108000,3672000,'Restock rutin dari supplier','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(101,4,1,'out',2,118000,236000,'Penjualan harian toko','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(102,4,1,'out',4,118000,472000,'Penjualan harian toko','2026-11-17','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(103,4,1,'out',1,118000,118000,'Penjualan harian toko','2026-11-18','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(104,4,1,'out',1,118000,118000,'Penjualan harian toko','2026-11-19','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(105,4,1,'out',3,118000,354000,'Penjualan harian toko','2026-11-20','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(106,4,1,'out',4,118000,472000,'Penjualan harian toko','2026-11-21','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(107,4,1,'out',1,118000,118000,'Penjualan harian toko','2026-11-22','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(108,4,1,'out',3,118000,354000,'Penjualan harian toko','2026-11-23','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(109,4,1,'out',1,118000,118000,'Penjualan harian toko','2026-11-24','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(110,4,1,'out',2,118000,236000,'Penjualan harian toko','2026-11-25','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(111,4,1,'in',34,108000,3672000,'Restock rutin dari supplier','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(112,4,1,'out',2,118000,236000,'Penjualan harian toko','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(113,4,1,'out',2,118000,236000,'Penjualan harian toko','2026-11-27','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(114,4,1,'out',4,118000,472000,'Penjualan harian toko','2026-11-28','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(115,4,1,'out',5,118000,590000,'Penjualan harian toko','2026-11-29','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(116,4,1,'out',2,118000,236000,'Penjualan harian toko','2026-11-30','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(117,4,1,'out',4,118000,472000,'Penjualan harian toko','2026-12-01','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(118,4,1,'out',3,118000,354000,'Penjualan harian toko','2026-12-02','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(119,4,1,'out',4,118000,472000,'Penjualan harian toko','2026-12-03','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(120,4,1,'out',1,118000,118000,'Penjualan harian toko','2026-12-04','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(121,4,1,'out',2,118000,236000,'Penjualan harian toko','2026-12-05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(122,4,1,'in',34,108000,3672000,'Restock rutin dari supplier','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(123,4,1,'out',5,118000,590000,'Penjualan harian toko','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(124,4,1,'out',3,118000,354000,'Penjualan harian toko','2026-12-07','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(125,4,1,'out',6,118000,708000,'Penjualan harian toko','2026-12-08','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(126,4,1,'out',4,118000,472000,'Penjualan harian toko','2026-12-09','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(127,4,1,'out',2,118000,236000,'Penjualan harian toko','2026-12-10','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(128,4,1,'out',4,118000,472000,'Penjualan harian toko','2026-12-11','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(129,4,1,'out',4,118000,472000,'Penjualan harian toko','2026-12-12','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(130,4,1,'out',3,118000,354000,'Penjualan harian toko','2026-12-13','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(131,4,1,'out',6,118000,708000,'Penjualan harian toko','2026-12-14','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(132,4,1,'out',5,118000,590000,'Penjualan harian toko','2026-12-15','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(133,5,1,'in',35,13500,472500,'Restock rutin dari supplier','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(134,5,1,'out',5,15500,77500,'Penjualan harian toko','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(135,5,1,'out',4,15500,62000,'Penjualan harian toko','2026-11-17','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(136,5,1,'out',4,15500,62000,'Penjualan harian toko','2026-11-18','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(137,5,1,'out',5,15500,77500,'Penjualan harian toko','2026-11-19','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(138,5,1,'out',3,15500,46500,'Penjualan harian toko','2026-11-20','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(139,5,1,'out',2,15500,31000,'Penjualan harian toko','2026-11-21','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(140,5,1,'out',3,15500,46500,'Penjualan harian toko','2026-11-22','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(141,5,1,'out',4,15500,62000,'Penjualan harian toko','2026-11-23','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(142,5,1,'out',1,15500,15500,'Penjualan harian toko','2026-11-24','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(143,5,1,'out',1,15500,15500,'Penjualan harian toko','2026-11-25','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(144,5,1,'in',35,13500,472500,'Restock rutin dari supplier','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(145,5,1,'out',5,15500,77500,'Penjualan harian toko','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(146,5,1,'out',5,15500,77500,'Penjualan harian toko','2026-11-27','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(147,5,1,'out',2,15500,31000,'Penjualan harian toko','2026-11-28','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(148,5,1,'out',1,15500,15500,'Penjualan harian toko','2026-11-29','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(149,5,1,'out',1,15500,15500,'Penjualan harian toko','2026-11-30','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(150,5,1,'out',1,15500,15500,'Penjualan harian toko','2026-12-01','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(151,5,1,'out',3,15500,46500,'Penjualan harian toko','2026-12-02','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(152,5,1,'out',4,15500,62000,'Penjualan harian toko','2026-12-03','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(153,5,1,'out',4,15500,62000,'Penjualan harian toko','2026-12-04','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(154,5,1,'out',2,15500,31000,'Penjualan harian toko','2026-12-05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(155,5,1,'in',35,13500,472500,'Restock rutin dari supplier','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(156,5,1,'out',4,15500,62000,'Penjualan harian toko','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(157,5,1,'out',1,15500,15500,'Penjualan harian toko','2026-12-07','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(158,5,1,'out',4,15500,62000,'Penjualan harian toko','2026-12-08','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(159,5,1,'out',5,15500,77500,'Penjualan harian toko','2026-12-09','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(160,5,1,'out',4,15500,62000,'Penjualan harian toko','2026-12-10','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(161,5,1,'out',5,15500,77500,'Penjualan harian toko','2026-12-11','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(162,5,1,'out',2,15500,31000,'Penjualan harian toko','2026-12-12','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(163,5,1,'out',4,15500,62000,'Penjualan harian toko','2026-12-13','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(164,5,1,'out',3,15500,46500,'Penjualan harian toko','2026-12-14','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(165,5,1,'out',6,15500,93000,'Penjualan harian toko','2026-12-15','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(166,6,1,'in',42,11200,470400,'Restock rutin dari supplier','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(167,6,1,'out',3,13000,39000,'Penjualan harian toko','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(168,6,1,'out',1,13000,13000,'Penjualan harian toko','2026-11-17','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(169,6,1,'out',5,13000,65000,'Penjualan harian toko','2026-11-18','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(170,6,1,'out',1,13000,13000,'Penjualan harian toko','2026-11-19','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(171,6,1,'out',5,13000,65000,'Penjualan harian toko','2026-11-20','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(172,6,1,'out',2,13000,26000,'Penjualan harian toko','2026-11-21','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(173,6,1,'out',3,13000,39000,'Penjualan harian toko','2026-11-22','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(174,6,1,'out',1,13000,13000,'Penjualan harian toko','2026-11-23','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(175,6,1,'out',4,13000,52000,'Penjualan harian toko','2026-11-24','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(176,6,1,'out',6,13000,78000,'Penjualan harian toko','2026-11-25','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(177,6,1,'in',42,11200,470400,'Restock rutin dari supplier','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(178,6,1,'out',2,13000,26000,'Penjualan harian toko','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(179,6,1,'out',4,13000,52000,'Penjualan harian toko','2026-11-27','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(180,6,1,'out',4,13000,52000,'Penjualan harian toko','2026-11-28','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(181,6,1,'out',5,13000,65000,'Penjualan harian toko','2026-11-29','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(182,6,1,'out',4,13000,52000,'Penjualan harian toko','2026-11-30','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(183,6,1,'out',4,13000,52000,'Penjualan harian toko','2026-12-01','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(184,6,1,'out',5,13000,65000,'Penjualan harian toko','2026-12-02','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(185,6,1,'out',6,13000,78000,'Penjualan harian toko','2026-12-03','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(186,6,1,'out',2,13000,26000,'Penjualan harian toko','2026-12-04','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(187,6,1,'out',5,13000,65000,'Penjualan harian toko','2026-12-05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(188,6,1,'in',42,11200,470400,'Restock rutin dari supplier','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(189,6,1,'out',3,13000,39000,'Penjualan harian toko','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(190,6,1,'out',6,13000,78000,'Penjualan harian toko','2026-12-07','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(191,6,1,'out',3,13000,39000,'Penjualan harian toko','2026-12-08','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(192,6,1,'out',2,13000,26000,'Penjualan harian toko','2026-12-09','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(193,6,1,'out',6,13000,78000,'Penjualan harian toko','2026-12-10','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(194,6,1,'out',4,13000,52000,'Penjualan harian toko','2026-12-11','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(195,6,1,'out',3,13000,39000,'Penjualan harian toko','2026-12-12','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(196,6,1,'out',2,13000,26000,'Penjualan harian toko','2026-12-13','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(197,6,1,'out',6,13000,78000,'Penjualan harian toko','2026-12-14','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(198,6,1,'out',3,13000,39000,'Penjualan harian toko','2026-12-15','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(199,7,1,'in',28,11500,322000,'Restock rutin dari supplier','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(200,7,1,'out',5,13500,67500,'Penjualan harian toko','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(201,7,1,'out',5,13500,67500,'Penjualan harian toko','2026-11-17','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(202,7,1,'out',2,13500,27000,'Penjualan harian toko','2026-11-18','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(203,7,1,'out',2,13500,27000,'Penjualan harian toko','2026-11-19','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(204,7,1,'out',1,13500,13500,'Penjualan harian toko','2026-11-20','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(205,7,1,'out',1,13500,13500,'Penjualan harian toko','2026-11-21','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(206,7,1,'out',2,13500,27000,'Penjualan harian toko','2026-11-22','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(207,7,1,'out',3,13500,40500,'Penjualan harian toko','2026-11-23','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(208,7,1,'out',5,13500,67500,'Penjualan harian toko','2026-11-24','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(209,7,1,'out',4,13500,54000,'Penjualan harian toko','2026-11-25','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(210,7,1,'in',28,11500,322000,'Restock rutin dari supplier','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(211,7,1,'out',3,13500,40500,'Penjualan harian toko','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(212,7,1,'out',2,13500,27000,'Penjualan harian toko','2026-11-27','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(213,7,1,'out',3,13500,40500,'Penjualan harian toko','2026-11-28','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(214,7,1,'out',4,13500,54000,'Penjualan harian toko','2026-11-29','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(215,7,1,'out',2,13500,27000,'Penjualan harian toko','2026-11-30','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(216,7,1,'out',1,13500,13500,'Penjualan harian toko','2026-12-01','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(217,7,1,'out',4,13500,54000,'Penjualan harian toko','2026-12-02','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(218,7,1,'out',1,13500,13500,'Penjualan harian toko','2026-12-03','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(219,7,1,'out',1,13500,13500,'Penjualan harian toko','2026-12-04','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(220,7,1,'out',2,13500,27000,'Penjualan harian toko','2026-12-05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(221,7,1,'in',28,11500,322000,'Restock rutin dari supplier','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(222,7,1,'out',4,13500,54000,'Penjualan harian toko','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(223,7,1,'out',1,13500,13500,'Penjualan harian toko','2026-12-07','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(224,7,1,'out',2,13500,27000,'Penjualan harian toko','2026-12-08','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(225,7,1,'out',1,13500,13500,'Penjualan harian toko','2026-12-09','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(226,7,1,'out',3,13500,40500,'Penjualan harian toko','2026-12-10','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(227,7,1,'out',3,13500,40500,'Penjualan harian toko','2026-12-11','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(228,7,1,'out',4,13500,54000,'Penjualan harian toko','2026-12-12','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(229,7,1,'out',1,13500,13500,'Penjualan harian toko','2026-12-13','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(230,7,1,'out',1,13500,13500,'Penjualan harian toko','2026-12-14','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(231,7,1,'out',3,13500,40500,'Penjualan harian toko','2026-12-15','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(232,8,1,'in',40,48000,1920000,'Restock rutin dari supplier','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(233,8,1,'out',4,54000,216000,'Penjualan harian toko','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(234,8,1,'out',2,54000,108000,'Penjualan harian toko','2026-11-17','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(235,8,1,'out',3,54000,162000,'Penjualan harian toko','2026-11-18','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(236,8,1,'out',4,54000,216000,'Penjualan harian toko','2026-11-19','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(237,8,1,'out',4,54000,216000,'Penjualan harian toko','2026-11-20','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(238,8,1,'out',2,54000,108000,'Penjualan harian toko','2026-11-21','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(239,8,1,'out',2,54000,108000,'Penjualan harian toko','2026-11-22','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(240,8,1,'out',1,54000,54000,'Penjualan harian toko','2026-11-23','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(241,8,1,'out',4,54000,216000,'Penjualan harian toko','2026-11-24','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(242,8,1,'out',1,54000,54000,'Penjualan harian toko','2026-11-25','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(243,8,1,'in',40,48000,1920000,'Restock rutin dari supplier','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(244,8,1,'out',2,54000,108000,'Penjualan harian toko','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(245,8,1,'out',3,54000,162000,'Penjualan harian toko','2026-11-27','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(246,8,1,'out',3,54000,162000,'Penjualan harian toko','2026-11-28','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(247,8,1,'out',4,54000,216000,'Penjualan harian toko','2026-11-29','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(248,8,1,'out',3,54000,162000,'Penjualan harian toko','2026-11-30','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(249,8,1,'out',3,54000,162000,'Penjualan harian toko','2026-12-01','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(250,8,1,'out',2,54000,108000,'Penjualan harian toko','2026-12-02','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(251,8,1,'out',5,54000,270000,'Penjualan harian toko','2026-12-03','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(252,8,1,'out',5,54000,270000,'Penjualan harian toko','2026-12-04','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(253,8,1,'out',4,54000,216000,'Penjualan harian toko','2026-12-05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(254,8,1,'in',40,48000,1920000,'Restock rutin dari supplier','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(255,8,1,'out',5,54000,270000,'Penjualan harian toko','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(256,8,1,'out',3,54000,162000,'Penjualan harian toko','2026-12-07','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(257,8,1,'out',2,54000,108000,'Penjualan harian toko','2026-12-08','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(258,8,1,'out',5,54000,270000,'Penjualan harian toko','2026-12-09','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(259,8,1,'out',7,54000,378000,'Penjualan harian toko','2026-12-10','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(260,8,1,'out',7,54000,378000,'Penjualan harian toko','2026-12-11','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(261,8,1,'out',7,54000,378000,'Penjualan harian toko','2026-12-12','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(262,8,1,'out',7,54000,378000,'Penjualan harian toko','2026-12-13','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(263,8,1,'out',3,54000,162000,'Penjualan harian toko','2026-12-14','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(264,8,1,'out',7,54000,378000,'Penjualan harian toko','2026-12-15','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(265,9,1,'in',23,12800,294400,'Restock rutin dari supplier','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(266,9,1,'out',3,15000,45000,'Penjualan harian toko','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(267,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-11-17','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(268,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-11-18','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(269,9,1,'out',2,15000,30000,'Penjualan harian toko','2026-11-19','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(270,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-11-20','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(271,9,1,'out',4,15000,60000,'Penjualan harian toko','2026-11-21','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(272,9,1,'out',4,15000,60000,'Penjualan harian toko','2026-11-22','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(273,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-11-23','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(274,9,1,'out',4,15000,60000,'Penjualan harian toko','2026-11-24','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(275,9,1,'out',4,15000,60000,'Penjualan harian toko','2026-11-25','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(276,9,1,'in',23,12800,294400,'Restock rutin dari supplier','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(277,9,1,'out',4,15000,60000,'Penjualan harian toko','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(278,9,1,'out',3,15000,45000,'Penjualan harian toko','2026-11-27','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(279,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-11-28','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(280,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-11-29','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(281,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-11-30','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(282,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-12-01','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(283,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-12-02','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(284,9,1,'out',3,15000,45000,'Penjualan harian toko','2026-12-03','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(285,9,1,'out',3,15000,45000,'Penjualan harian toko','2026-12-04','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(286,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-12-05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(287,9,1,'in',23,12800,294400,'Restock rutin dari supplier','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(288,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(289,9,1,'out',2,15000,30000,'Penjualan harian toko','2026-12-07','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(290,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-12-08','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(291,9,1,'out',4,15000,60000,'Penjualan harian toko','2026-12-09','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(292,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-12-10','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(293,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-12-11','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(294,9,1,'out',4,15000,60000,'Penjualan harian toko','2026-12-12','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(295,9,1,'out',3,15000,45000,'Penjualan harian toko','2026-12-13','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(296,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-12-14','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(297,9,1,'out',1,15000,15000,'Penjualan harian toko','2026-12-15','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(298,10,1,'in',20,16500,330000,'Restock rutin dari supplier','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(299,10,1,'out',2,19500,39000,'Penjualan harian toko','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(300,10,1,'out',1,19500,19500,'Penjualan harian toko','2026-11-17','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(301,10,1,'out',1,19500,19500,'Penjualan harian toko','2026-11-18','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(302,10,1,'out',1,19500,19500,'Penjualan harian toko','2026-11-19','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(303,10,1,'out',1,19500,19500,'Penjualan harian toko','2026-11-20','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(304,10,1,'out',1,19500,19500,'Penjualan harian toko','2026-11-21','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(305,10,1,'out',3,19500,58500,'Penjualan harian toko','2026-11-22','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(306,10,1,'out',1,19500,19500,'Penjualan harian toko','2026-11-23','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(307,10,1,'out',2,19500,39000,'Penjualan harian toko','2026-11-24','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(308,10,1,'out',4,19500,78000,'Penjualan harian toko','2026-11-25','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(309,10,1,'in',20,16500,330000,'Restock rutin dari supplier','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(310,10,1,'out',3,19500,58500,'Penjualan harian toko','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(311,10,1,'out',1,19500,19500,'Penjualan harian toko','2026-11-27','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(312,10,1,'out',1,19500,19500,'Penjualan harian toko','2026-11-28','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(313,10,1,'out',2,19500,39000,'Penjualan harian toko','2026-11-29','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(314,10,1,'out',1,19500,19500,'Penjualan harian toko','2026-11-30','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(315,10,1,'out',1,19500,19500,'Penjualan harian toko','2026-12-01','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(316,10,1,'out',2,19500,39000,'Penjualan harian toko','2026-12-02','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(317,10,1,'out',3,19500,58500,'Penjualan harian toko','2026-12-03','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(318,10,1,'out',2,19500,39000,'Penjualan harian toko','2026-12-04','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(319,10,1,'out',2,19500,39000,'Penjualan harian toko','2026-12-05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(320,10,1,'in',20,16500,330000,'Restock rutin dari supplier','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(321,10,1,'out',4,19500,78000,'Penjualan harian toko','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(322,10,1,'out',2,19500,39000,'Penjualan harian toko','2026-12-07','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(323,10,1,'out',1,19500,19500,'Penjualan harian toko','2026-12-08','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(324,10,1,'out',2,19500,39000,'Penjualan harian toko','2026-12-09','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(325,10,1,'out',2,19500,39000,'Penjualan harian toko','2026-12-10','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(326,10,1,'out',1,19500,19500,'Penjualan harian toko','2026-12-11','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(327,10,1,'out',1,19500,19500,'Penjualan harian toko','2026-12-12','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(328,10,1,'out',1,19500,19500,'Penjualan harian toko','2026-12-13','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(329,10,1,'out',4,19500,78000,'Penjualan harian toko','2026-12-14','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(330,10,1,'out',2,19500,39000,'Penjualan harian toko','2026-12-15','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(331,11,1,'in',26,6200,161200,'Restock rutin dari supplier','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(332,11,1,'out',4,7500,30000,'Penjualan harian toko','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(333,11,1,'out',4,7500,30000,'Penjualan harian toko','2026-11-17','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(334,11,1,'out',1,7500,7500,'Penjualan harian toko','2026-11-18','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(335,11,1,'out',2,7500,15000,'Penjualan harian toko','2026-11-19','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(336,11,1,'out',1,7500,7500,'Penjualan harian toko','2026-11-20','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(337,11,1,'out',1,7500,7500,'Penjualan harian toko','2026-11-21','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(338,11,1,'out',4,7500,30000,'Penjualan harian toko','2026-11-22','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(339,11,1,'out',1,7500,7500,'Penjualan harian toko','2026-11-23','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(340,11,1,'out',3,7500,22500,'Penjualan harian toko','2026-11-24','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(341,11,1,'out',2,7500,15000,'Penjualan harian toko','2026-11-25','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(342,11,1,'in',26,6200,161200,'Restock rutin dari supplier','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(343,11,1,'out',1,7500,7500,'Penjualan harian toko','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(344,11,1,'out',1,7500,7500,'Penjualan harian toko','2026-11-27','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(345,11,1,'out',4,7500,30000,'Penjualan harian toko','2026-11-28','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(346,11,1,'out',1,7500,7500,'Penjualan harian toko','2026-11-29','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(347,11,1,'out',1,7500,7500,'Penjualan harian toko','2026-11-30','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(348,11,1,'out',3,7500,22500,'Penjualan harian toko','2026-12-01','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(349,11,1,'out',1,7500,7500,'Penjualan harian toko','2026-12-02','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(350,11,1,'out',3,7500,22500,'Penjualan harian toko','2026-12-03','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(351,11,1,'out',3,7500,22500,'Penjualan harian toko','2026-12-04','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(352,11,1,'out',1,7500,7500,'Penjualan harian toko','2026-12-05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(353,11,1,'in',26,6200,161200,'Restock rutin dari supplier','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(354,11,1,'out',3,7500,22500,'Penjualan harian toko','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(355,11,1,'out',2,7500,15000,'Penjualan harian toko','2026-12-07','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(356,11,1,'out',3,7500,22500,'Penjualan harian toko','2026-12-08','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(357,11,1,'out',4,7500,30000,'Penjualan harian toko','2026-12-09','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(358,11,1,'out',3,7500,22500,'Penjualan harian toko','2026-12-10','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(359,11,1,'out',5,7500,37500,'Penjualan harian toko','2026-12-11','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(360,11,1,'out',2,7500,15000,'Penjualan harian toko','2026-12-12','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(361,11,1,'out',4,7500,30000,'Penjualan harian toko','2026-12-13','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(362,11,1,'out',3,7500,22500,'Penjualan harian toko','2026-12-14','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(363,11,1,'out',3,7500,22500,'Penjualan harian toko','2026-12-15','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(364,12,1,'in',24,17500,420000,'Restock rutin dari supplier','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(365,12,1,'out',1,20500,20500,'Penjualan harian toko','2026-11-16','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(366,12,1,'out',1,20500,20500,'Penjualan harian toko','2026-11-17','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(367,12,1,'out',3,20500,61500,'Penjualan harian toko','2026-11-18','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(368,12,1,'out',3,20500,61500,'Penjualan harian toko','2026-11-19','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(369,12,1,'out',4,20500,82000,'Penjualan harian toko','2026-11-20','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(370,12,1,'out',1,20500,20500,'Penjualan harian toko','2026-11-21','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(371,12,1,'out',4,20500,82000,'Penjualan harian toko','2026-11-22','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(372,12,1,'out',4,20500,82000,'Penjualan harian toko','2026-11-23','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(373,12,1,'out',4,20500,82000,'Penjualan harian toko','2026-11-24','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(374,12,1,'out',1,20500,20500,'Penjualan harian toko','2026-11-25','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(375,12,1,'in',24,17500,420000,'Restock rutin dari supplier','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(376,12,1,'out',4,20500,82000,'Penjualan harian toko','2026-11-26','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(377,12,1,'out',1,20500,20500,'Penjualan harian toko','2026-11-27','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(378,12,1,'out',4,20500,82000,'Penjualan harian toko','2026-11-28','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(379,12,1,'out',2,20500,41000,'Penjualan harian toko','2026-11-29','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(380,12,1,'out',1,20500,20500,'Penjualan harian toko','2026-11-30','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(381,12,1,'out',3,20500,61500,'Penjualan harian toko','2026-12-01','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(382,12,1,'out',1,20500,20500,'Penjualan harian toko','2026-12-02','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(383,12,1,'out',4,20500,82000,'Penjualan harian toko','2026-12-03','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(384,12,1,'out',4,20500,82000,'Penjualan harian toko','2026-12-04','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(385,12,1,'out',2,20500,41000,'Penjualan harian toko','2026-12-05','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(386,12,1,'in',24,17500,420000,'Restock rutin dari supplier','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(387,12,1,'out',3,20500,61500,'Penjualan harian toko','2026-12-06','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(388,12,1,'out',1,20500,20500,'Penjualan harian toko','2026-12-07','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(389,12,1,'out',4,20500,82000,'Penjualan harian toko','2026-12-08','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(390,12,1,'out',5,20500,102500,'Penjualan harian toko','2026-12-09','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(391,12,1,'out',4,20500,82000,'Penjualan harian toko','2026-12-10','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(392,12,1,'out',3,20500,61500,'Penjualan harian toko','2026-12-11','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(393,12,1,'out',2,20500,41000,'Penjualan harian toko','2026-12-12','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(394,12,1,'out',1,20500,20500,'Penjualan harian toko','2026-12-13','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(395,12,1,'out',1,20500,20500,'Penjualan harian toko','2026-12-14','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `stock_transactions` VALUES(396,12,1,'out',3,20500,61500,'Penjualan harian toko','2026-12-15','2026-12-15 06:49:05','2026-12-15 06:49:05');
CREATE TABLE suppliers (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    contact_person VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address TEXT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);
INSERT INTO `suppliers` VALUES(1,'PT Sumber Pangan Sejahtera','Budi Santoso','0812-3456-7890','Jl. Raya Industri No. 45, Kawasan Pergudangan','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `suppliers` VALUES(2,'CV Mitra Sembako Nusantara','Rina Wijaya','0813-9876-5432','Jl. Pasar Induk Blok C No. 12','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `suppliers` VALUES(3,'UD Grosir Makmur Abadi','Hendra Gunawan','0857-1122-3344','Jl. Merdeka Selatan No. 88','2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `suppliers` VALUES(4,'PT Distribusi Prima Consumer','Dewi Lestari','0821-5566-7788','Jl. Gatot Subroto Km. 6 No. 19','2026-12-15 06:49:05','2026-12-15 06:49:05');
CREATE TABLE users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    store_name VARCHAR(150) NOT NULL DEFAULT 'Toko Sembako Berkah',
    email VARCHAR(150) NOT NULL UNIQUE,
    role VARCHAR(20) NOT NULL DEFAULT 'owner',
    email_verified_at DATETIME NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);
INSERT INTO `users` VALUES(1,'Ahmad Fauzi','Toko Sembako Berkah Jaya','admin@stokcerdas.id','owner',NULL,'$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',NULL,'2026-12-15 06:49:05','2026-12-15 06:49:05');
INSERT INTO `users` VALUES(2,'Siti Aminah','Toko Sembako Berkah Jaya','kasir@stokcerdas.id','staff',NULL,'$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',NULL,'2026-12-15 06:49:05','2026-12-15 06:49:05');
DELETE FROM `sqlite_sequence`;
COMMIT;
