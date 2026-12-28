<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the products table.
     */
    public function run(): void
    {
        Product::factory()->create(['name' => 'Spanduk / Banner Flexi China (280–340 gr)', 'price' => 22500]);
        Product::factory()->create(['name' => 'Banner Flexi Korea / Korcin (380–440 gr)', 'price' => 35000]);
        Product::factory()->create(['name' => 'Banner Flexi Jerman (500–510 gr)', 'price' => 72000]);
        Product::factory()->create(['name' => 'Banner Backlite (Neon Box)', 'price' => 90000]);
        Product::factory()->create(['name' => 'Mesh Banner', 'price' => 48000]);
        Product::factory()->create(['name' => 'Spanduk Kain / Umbul-umbul', 'price' => 26500]);
        Product::factory()->create(['name' => 'Stiker Vinyl Meteran (Glossy/Doff)', 'price' => 45000]);
        Product::factory()->create(['name' => 'Stiker One Way Vision', 'price' => 95000]);
        Product::factory()->create(['name' => 'Stiker Sandblast', 'price' => 125000]);
        Product::factory()->create(['name' => 'Wallpaper Custom', 'price' => 85000]);
        Product::factory()->create(['name' => 'X-Banner (60×160 cm lengkap tiang)', 'price' => 50000]);
        Product::factory()->create(['name' => 'Mini X-Banner (24×40 cm)', 'price' => 35000]);
        Product::factory()->create(['name' => 'Y-Banner (60×160 cm)', 'price' => 65000]);
        Product::factory()->create(['name' => 'Roll Up Banner (60×160 – 85×200 cm)', 'price' => 225000]);
        Product::factory()->create(['name' => 'Poster Albatros / Luster Indoor', 'price' => 65000]);
        Product::factory()->create(['name' => 'Cetak Kanvas + Spanram Kayu', 'price' => 70000]);
        Product::factory()->create(['name' => 'Print HVS (70–100 gr) A3+ (1 sisi)', 'price' => 1850]);
        Product::factory()->create(['name' => 'Print Art Paper (120–150 gr) A3+ (1 sisi)', 'price' => 2050]);
        Product::factory()->create(['name' => 'Print Art Carton (210–260 gr) A3+ (1 sisi)', 'price' => 2500]);
        Product::factory()->create(['name' => 'Cetak Stiker Chromo / Bontak A3+', 'price' => 3900]);
        Product::factory()->create(['name' => 'Cetak Stiker Vinyl / Transparan A3+', 'price' => 7250]);
        Product::factory()->create(['name' => 'Cetak Stiker + Cutting (Kiss Cut/Die Cut) A3+', 'price' => 10000]);
        Product::factory()->create(['name' => 'Kartu Nama (isi 100 pcs + box)', 'price' => 14500]);
        Product::factory()->create(['name' => 'Brosur / Flyer (Art Paper 120/150 gr)', 'price' => 68000]);
        Product::factory()->create(['name' => 'Kop Surat (HVS 80/100 gr)', 'price' => 173000]);
        Product::factory()->create(['name' => 'ID Card PVC (2 sisi)', 'price' => 10000]);
        Product::factory()->create(['name' => 'Tali Lanyard Custom', 'price' => 8500]);
        Product::factory()->create(['name' => 'Sertifikat / Piagam (Art Carton/Concorde)', 'price' => 2250]);
        Product::factory()->create(['name' => 'Kalender Dinding / Meja Custom', 'price' => 4500]);
        Product::factory()->create(['name' => 'Kemasan Box Makanan / Dus Custom', 'price' => 1800]);
        Product::factory()->create(['name' => 'Paper Bag Custom', 'price' => 8500]);
        Product::factory()->create(['name' => 'Pin / Gantungan Kunci Akrilik', 'price' => 3000]);
        Product::factory()->create(['name' => 'Mug Keramik Custom', 'price' => 18150]);
        Product::factory()->create(['name' => 'Tumbler UV Print', 'price' => 27050]);
        Product::factory()->create(['name' => 'Totebag Spunbond / Blacu Custom', 'price' => 5500]);
        Product::factory()->create(['name' => 'Kaos Sablon Digital (DTF)', 'price' => 45000]);
    }
}
