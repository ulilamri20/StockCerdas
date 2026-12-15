<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\User;
use App\Services\InventoryAIService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pemilik Toko (Akun Demo Utama) & Kasir
        $owner = User::create([
            'name' => 'Ahmad Fauzi',
            'store_name' => 'Toko Sembako Berkah Jaya',
            'email' => 'admin@stokcerdas.id',
            'role' => 'owner',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Siti Aminah',
            'store_name' => 'Toko Sembako Berkah Jaya',
            'email' => 'kasir@stokcerdas.id',
            'role' => 'staff',
            'password' => Hash::make('password'),
        ]);

        // Login sementara sebagai akun demo agar trait BelongsToUser otomatis
        // mengisi user_id = $owner->id ke seluruh kategori, supplier, produk, & prediksi AI
        Auth::login($owner);

        // 2. Kategori Sembako & Minimarket
        $catBeras = Category::create(['name' => 'Beras & Biji-bijian', 'description' => 'Beras premium, medium, ketan, dan kacang-kacangan']);
        $catMinyak = Category::create(['name' => 'Minyak & Lemak', 'description' => 'Minyak goreng kemasan, curah, margarin, dan mentega']);
        $catGula = Category::create(['name' => 'Gula & Bahan Kue', 'description' => 'Gula pasir, gula merah, tepung terigu, dan tapioka']);
        $catMie = Category::create(['name' => 'Mie Instan & Makanan Kering', 'description' => 'Mie instan kuah/goreng, bihun, dan makanan siap masak']);
        $catMinuman = Category::create(['name' => 'Minuman, Kopi & Susu', 'description' => 'Kopi bubuk, teh celup, susu kental manis, dan air mineral']);
        $catRt = Category::create(['name' => 'Kebutuhan Rumah Tangga', 'description' => 'Sabun cuci piring, deterjen, sabun mandi, dan kebersihan']);

        // 3. Data Supplier
        $sup1 = Supplier::create([
            'name' => 'PT Sumber Pangan Sejahtera',
            'contact_person' => 'Budi Santoso',
            'phone' => '0812-3456-7890',
            'address' => 'Jl. Raya Industri No. 45, Kawasan Pergudangan',
        ]);
        $sup2 = Supplier::create([
            'name' => 'CV Mitra Sembako Nusantara',
            'contact_person' => 'Rina Wijaya',
            'phone' => '0813-9876-5432',
            'address' => 'Jl. Pasar Induk Blok C No. 12',
        ]);
        $sup3 = Supplier::create([
            'name' => 'UD Grosir Makmur Abadi',
            'contact_person' => 'Hendra Gunawan',
            'phone' => '0857-1122-3344',
            'address' => 'Jl. Merdeka Selatan No. 88',
        ]);
        $sup4 = Supplier::create([
            'name' => 'PT Distribusi Prima Consumer',
            'contact_person' => 'Dewi Lestari',
            'phone' => '0821-5566-7788',
            'address' => 'Jl. Gatot Subroto Km. 6 No. 19',
        ]);

        // 4. Master Produk Sembako (dengan variasi stok menipis & aman untuk demonstrasi AI)
        $productsData = [
            ['cat' => $catBeras->id, 'sup' => $sup1->id, 'sku' => 'BRS-001', 'name' => 'Beras Premium Pandan Wangi 5kg', 'unit' => 'Karung', 'buy' => 64000, 'sell' => 72000, 'stock' => 6, 'min' => 12, 'lead' => 2, 'avg_out' => 4.2, 'trend' => 0.08],
            ['cat' => $catMinyak->id, 'sup' => $sup2->id, 'sku' => 'MYK-002', 'name' => 'Minyak Goreng Sawit Kita 2L', 'unit' => 'Pouch', 'buy' => 31000, 'sell' => 35500, 'stock' => 9, 'min' => 15, 'lead' => 2, 'avg_out' => 5.5, 'trend' => 0.12],
            ['cat' => $catGula->id, 'sup' => $sup1->id, 'sku' => 'GLA-003', 'name' => 'Gula Pasir Putih Kristal 1kg', 'unit' => 'Bungkus', 'buy' => 15500, 'sell' => 17500, 'stock' => 8, 'min' => 20, 'lead' => 1, 'avg_out' => 6.0, 'trend' => 0.10],
            ['cat' => $catMie->id, 'sup' => $sup3->id, 'sku' => 'MIE-004', 'name' => 'Indomie Goreng Original (1 Dus)', 'unit' => 'Dus', 'buy' => 108000, 'sell' => 118000, 'stock' => 4, 'min' => 10, 'lead' => 2, 'avg_out' => 3.1, 'trend' => 0.09],
            ['cat' => $catMinuman->id, 'sup' => $sup4->id, 'sku' => 'KOP-005', 'name' => 'Kopi Kapal Api Special 165g', 'unit' => 'Bungkus', 'buy' => 13500, 'sell' => 15500, 'stock' => 24, 'min' => 12, 'lead' => 2, 'avg_out' => 3.2, 'trend' => 0.03],
            ['cat' => $catMinuman->id, 'sup' => $sup4->id, 'sku' => 'SUS-006', 'name' => 'Susu Kental Manis Putih 370g', 'unit' => 'Kaleng', 'buy' => 11200, 'sell' => 13000, 'stock' => 11, 'min' => 15, 'lead' => 3, 'avg_out' => 3.8, 'trend' => 0.05],
            ['cat' => $catGula->id, 'sup' => $sup2->id, 'sku' => 'TPG-007', 'name' => 'Tepung Terigu Segitiga Biru 1kg', 'unit' => 'Bungkus', 'buy' => 11500, 'sell' => 13500, 'stock' => 32, 'min' => 15, 'lead' => 2, 'avg_out' => 2.5, 'trend' => -0.02],
            ['cat' => $catBeras->id, 'sup' => $sup3->id, 'sku' => 'TLR-008', 'name' => 'Telur Ayam Negeri Segar (1 Tray)', 'unit' => 'Tray', 'buy' => 48000, 'sell' => 54000, 'stock' => 5, 'min' => 10, 'lead' => 1, 'avg_out' => 3.6, 'trend' => 0.11],
            ['cat' => $catRt->id, 'sup' => $sup4->id, 'sku' => 'SBN-009', 'name' => 'Sabun Cuci Piring Jeruk Nipis 750ml', 'unit' => 'Pouch', 'buy' => 12800, 'sell' => 15000, 'stock' => 28, 'min' => 10, 'lead' => 3, 'avg_out' => 2.1, 'trend' => 0.01],
            ['cat' => $catRt->id, 'sup' => $sup4->id, 'sku' => 'DTR-010', 'name' => 'Deterjen Bubuk Bersih Wangi 800g', 'unit' => 'Bungkus', 'buy' => 16500, 'sell' => 19500, 'stock' => 19, 'min' => 10, 'lead' => 3, 'avg_out' => 1.8, 'trend' => -0.01],
            ['cat' => $catMinuman->id, 'sup' => $sup2->id, 'sku' => 'TEH-011', 'name' => 'Teh Celup Melati Isi 25 Kantong', 'unit' => 'Kotak', 'buy' => 6200, 'sell' => 7500, 'stock' => 35, 'min' => 12, 'lead' => 2, 'avg_out' => 2.4, 'trend' => 0.02],
            ['cat' => $catMie->id, 'sup' => $sup3->id, 'sku' => 'KCP-012', 'name' => 'Kecap Manis Refill 550ml', 'unit' => 'Pouch', 'buy' => 17500, 'sell' => 20500, 'stock' => 14, 'min' => 12, 'lead' => 2, 'avg_out' => 2.2, 'trend' => 0.04],
        ];

        mt_srand(20261215);

        foreach ($productsData as $item) {
            $product = Product::create([
                'category_id' => $item['cat'],
                'supplier_id' => $item['sup'],
                'sku' => $item['sku'],
                'name' => $item['name'],
                'unit' => $item['unit'],
                'buy_price' => $item['buy'],
                'sell_price' => $item['sell'],
                'stock' => $item['stock'],
                'min_stock' => $item['min'],
                'lead_time_days' => $item['lead'],
            ]);

            // Simulasi riwayat transaksi 30 hari terakhir
            for ($day = 29; $day >= 0; $day--) {
                $txDate = Carbon::today()->subDays($day)->format('Y-m-d');

                // Restock berkala setiap 10 hari
                if ($day % 10 === 9) {
                    $restockQty = (int) round($item['avg_out'] * 11);
                    StockTransaction::create([
                        'product_id' => $product->id,
                        'user_id' => $owner->id,
                        'type' => 'in',
                        'quantity' => $restockQty,
                        'unit_price' => $item['buy'],
                        'total_price' => $restockQty * $item['buy'],
                        'notes' => 'Restock rutin dari supplier',
                        'transaction_date' => $txDate,
                    ]);
                }

                // Penjualan harian dengan tren linear & variasi acak realistis
                $dayIndex = 30 - $day;
                $expected = max(0.5, $item['avg_out'] + ($item['trend'] * ($dayIndex - 15)));
                $noise = mt_rand(-2, 2);
                $outQty = max(1, (int) round($expected + $noise));

                StockTransaction::create([
                    'product_id' => $product->id,
                    'user_id' => $owner->id,
                    'type' => 'out',
                    'quantity' => $outQty,
                    'unit_price' => $item['sell'],
                    'total_price' => $outQty * $item['sell'],
                    'notes' => 'Penjualan harian toko',
                    'transaction_date' => $txDate,
                ]);
            }
        }

        // 5. Jalankan Engine Machine Learning untuk menghasilkan prediksi awal
        app(InventoryAIService::class)->analyzeAllProducts();

        // Logout kembali setelah proses seeding selesai
        Auth::logout();
    }
}