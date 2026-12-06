<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

/**
 * Articles written for search terms the store wants to rank for:
 * "ukuran besek bambu / besek 15x15", "besek nasi kotak" and
 * "harga besek bambu grosir". Safe to run on production: posts that
 * already exist (matched by slug) are left untouched, so edits made in
 * the admin panel are never overwritten.
 */
class SeoKeywordPostsSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->posts() as $row) {
            BlogPost::firstOrCreate(
                ['slug' => $row['slug']],
                $row + [
                    'author_name' => 'Tim Besek Bambu',
                    'is_published' => true,
                    'published_at' => now(),
                ],
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function posts(): array
    {
        return [
            [
                'slug' => 'ukuran-besek-bambu-lengkap',
                'sort_order' => 0,
                'title' => 'Ukuran Besek Bambu Lengkap: 7×7 sampai 20×20 dan Kegunaannya',
                'meta_title' => 'Ukuran Besek Bambu 7×7 sampai 20×20 dan Kegunaannya',
                'excerpt' => 'Daftar ukuran besek bambu dari 7×7 sampai 20×20 cm, isi yang muat di tiap ukuran, dan cara memilih untuk hantaran, hampers, atau kemasan usaha.',
                'meta_description' => 'Panduan ukuran besek bambu 7×7, 10×10, 12×12, 14×14, 16×16 sampai 20×20 cm. Isi yang muat, kegunaan tiap ukuran, dan tips memilih.',
                'body' => <<<'HTML'
<p>Ukuran besek bambu biasanya disebut dari panjang dan lebar sisi dalam centimeter. Besek 12×12 berarti alasnya kira-kira 12 cm kali 12 cm. Karena dianyam tangan, tiap besek bisa berbeda beberapa milimeter, jadi beri sedikit ruang saat menghitung isi.</p>

<h2>Daftar ukuran dan kegunaannya</h2>
<ul>
<li><strong>7×7 cm:</strong> souvenir tamu, cokelat, permen, atau kue kering dalam jumlah kecil.</li>
<li><strong>10×10 cm:</strong> kue satuan, sabun handmade, atau isian hampers kecil.</li>
<li><strong>12×12 cm:</strong> snack box, kue kering, madu botol kecil, dan seserahan minimalis.</li>
<li><strong>14×14 cm:</strong> hantaran sepasang, aneka jajan pasar, atau buah kecil.</li>
<li><strong>16×16 cm:</strong> nasi kotak porsi biasa, hampers dengan alas kain, dan parsel kecil.</li>
<li><strong>20×20 cm:</strong> hantaran utama, nasi tumpeng mini, dan paket hadiah lengkap.</li>
</ul>

<h2>Mencari besek 15×15?</h2>
<p>15×15 adalah salah satu ukuran yang paling sering dicari untuk hantaran. Pilihan terdekat di katalog kami adalah 14×14 (sedikit lebih ringkas) dan 16×16 (lebih lapang untuk isian yang dibungkus kain atau kertas). Jika butuh ukuran persis untuk acara besar, ceritakan kebutuhan Anda lewat <a href="/grosir">halaman grosir</a>.</p>

<h2>Cara memilih ukuran yang pas</h2>
<ol>
<li>Ukur isian terbesar, lalu tambahkan sekitar 1 cm di tiap sisi.</li>
<li>Perhatikan tinggi isian. Besek dengan tutup butuh ruang di atas isi agar tutup bisa rapat.</li>
<li>Untuk makanan, sisakan ruang untuk alas daun atau kertas nasi.</li>
<li>Untuk acara dengan banyak tamu, pilih satu ukuran agar tampilan seragam dan pengemasan lebih cepat.</li>
</ol>

<p>Lihat semua ukuran yang tersedia di <a href="/shop">katalog besek bambu</a>.</p>
HTML,
                'title_en' => 'Bamboo Besek Sizes: 7×7 to 20×20 and What Each One Fits',
                'meta_title_en' => 'Bamboo Besek Sizes from 7×7 to 20×20 and Their Uses',
                'excerpt_en' => 'Every bamboo besek size from 7×7 to 20×20 cm, what fits in each one, and how to choose for gifts, hampers, or business packaging.',
                'meta_description_en' => 'Bamboo besek size guide: 7×7, 10×10, 12×12, 14×14, 16×16 and 20×20 cm. What fits, what each size is for, and tips for choosing.',
                'body_en' => <<<'HTML'
<p>Besek sizes are named after the inside length and width in centimetres. A 12×12 besek has a base of roughly 12 cm by 12 cm. Because every piece is hand woven, sizes can vary by a few millimetres, so leave a little room when planning what goes inside.</p>

<h2>Sizes and what they are for</h2>
<ul>
<li><strong>7×7 cm:</strong> guest favours, chocolates, sweets, or a few cookies.</li>
<li><strong>10×10 cm:</strong> single cakes, handmade soap, or small hamper fillers.</li>
<li><strong>12×12 cm:</strong> snack boxes, cookies, small honey jars, and minimalist seserahan.</li>
<li><strong>14×14 cm:</strong> paired hantaran, traditional snacks, or small fruit.</li>
<li><strong>16×16 cm:</strong> regular rice box portions, fabric-lined hampers, and small parcels.</li>
<li><strong>20×20 cm:</strong> main hantaran, mini tumpeng, and full gift sets.</li>
</ul>

<h2>Looking for a 15×15 besek?</h2>
<p>15×15 is one of the most searched sizes for hantaran. The closest options in our catalogue are 14×14 (slightly more compact) and 16×16 (roomier for items wrapped in fabric or paper). If you need an exact size for a large event, tell us on the <a href="/grosir">wholesale page</a>.</p>

<h2>How to choose the right size</h2>
<ol>
<li>Measure the largest item, then add about 1 cm on each side.</li>
<li>Check the height. A lidded besek needs space above the contents to close properly.</li>
<li>For food, leave room for a leaf or rice paper liner.</li>
<li>For events with many guests, stick to one size so everything looks uniform and packs faster.</li>
</ol>

<p>See every available size in the <a href="/shop">bamboo besek catalogue</a>.</p>
HTML,
            ],
            [
                'slug' => 'besek-bambu-nasi-kotak',
                'sort_order' => 0,
                'title' => 'Besek Bambu untuk Nasi Kotak dan Tumpeng Mini: Ukuran dan Tips Penyajian',
                'meta_title' => 'Besek Nasi Kotak: Ukuran dan Tips Penyajian',
                'excerpt' => 'Besek bambu jadi pengganti kotak kertas untuk nasi kotak, syukuran, dan tumpeng mini. Ini ukuran yang pas dan cara menyajikannya agar tetap higienis.',
                'meta_description' => 'Pakai besek bambu untuk nasi kotak, syukuran, dan tumpeng mini. Ukuran yang pas, cara melapisi agar higienis, dan tips pesan untuk acara besar.',
                'body' => <<<'HTML'
<p>Besek bambu sudah lama dipakai untuk nasi berkat, syukuran, dan kenduri. Sekarang banyak katering dan penyelenggara acara kembali memakainya sebagai pengganti kotak kertas atau styrofoam karena tampilannya lebih hangat dan bahannya alami.</p>

<h2>Ukuran yang pas untuk nasi kotak</h2>
<ul>
<li><strong>14×14 cm:</strong> porsi kecil, nasi bungkus, atau snack box pendamping.</li>
<li><strong>16×16 cm:</strong> porsi nasi kotak biasa dengan lauk 2 sampai 3 macam.</li>
<li><strong>20×20 cm:</strong> porsi besar, nasi berkat lengkap, atau tumpeng mini.</li>
</ul>

<h2>Cara menyajikan agar higienis</h2>
<ol>
<li>Lapisi bagian dalam dengan daun pisang, kertas nasi, atau kertas minyak food grade.</li>
<li>Pisahkan lauk berkuah atau bersantan dalam wadah kecil agar anyaman tidak basah.</li>
<li>Biarkan nasi sedikit hangat, jangan panas mengepul, sebelum besek ditutup supaya uap tidak mengembun.</li>
<li>Simpan besek kosong di tempat kering sebelum dipakai. Baca juga <a href="/blog/cara-merawat-besek-bambu-awet">cara merawat besek bambu</a>.</li>
</ol>

<h2>Pesan untuk acara besar</h2>
<p>Untuk syukuran, pengajian, atau katering kantor, pesan lebih awal dan pakai satu ukuran agar pengemasan cepat. Harga per pcs turun sesuai jumlah, lihat tier harga di halaman produk atau minta penawaran di <a href="/grosir">halaman grosir</a>.</p>
HTML,
                'title_en' => 'Bamboo Besek for Rice Boxes and Mini Tumpeng: Sizes and Serving Tips',
                'meta_title_en' => 'Bamboo Besek Rice Boxes: Sizes and Serving Tips',
                'excerpt_en' => 'Bamboo besek is replacing paper boxes for rice boxes, thanksgiving meals, and mini tumpeng. Here are the right sizes and how to serve food hygienically.',
                'meta_description_en' => 'Use bamboo besek for rice boxes, thanksgiving meals, and mini tumpeng. The right sizes, how to line them hygienically, and tips for large events.',
                'body_en' => <<<'HTML'
<p>Bamboo besek has long been used for berkat rice, thanksgiving meals, and kenduri. Many caterers and event organisers now use it again instead of paper or styrofoam boxes because it looks warmer and is made from natural material.</p>

<h2>Sizes for rice boxes</h2>
<ul>
<li><strong>14×14 cm:</strong> small portions, wrapped rice, or a side snack box.</li>
<li><strong>16×16 cm:</strong> a standard rice box with 2 or 3 side dishes.</li>
<li><strong>20×20 cm:</strong> large portions, a full berkat meal, or a mini tumpeng.</li>
</ul>

<h2>Serving hygienically</h2>
<ol>
<li>Line the inside with banana leaf, rice paper, or food-grade greaseproof paper.</li>
<li>Put saucy or coconut-milk dishes in a small separate container so the weave stays dry.</li>
<li>Let the rice cool slightly before closing the lid so steam does not condense inside.</li>
<li>Store empty besek in a dry place before use. See also <a href="/blog/cara-merawat-besek-bambu-awet">how to care for bamboo besek</a>.</li>
</ol>

<h2>Ordering for large events</h2>
<p>For thanksgiving events, religious gatherings, or office catering, order early and stick to one size so packing is quick. The price per piece drops with quantity: check the price tiers on each product page or request a quote on the <a href="/grosir">wholesale page</a>.</p>
HTML,
            ],
            [
                'slug' => 'harga-besek-bambu-grosir',
                'sort_order' => 0,
                'title' => 'Harga Besek Bambu Grosir: Apa yang Menentukan dan Cara Dapat Harga Terbaik',
                'meta_title' => 'Harga Besek Bambu Grosir: Cara Dapat Harga Terbaik',
                'excerpt' => 'Harga besek bambu grosir dipengaruhi ukuran, jumlah, model tutup, dan ongkir. Pahami faktornya supaya anggaran acara atau usaha Anda lebih tepat.',
                'meta_description' => 'Faktor yang menentukan harga besek bambu grosir: ukuran, jumlah, model, dan ongkir. Tips hemat pesan banyak dan cara minta penawaran.',
                'body' => <<<'HTML'
<p>Saat membandingkan harga besek bambu grosir, angka per pcs saja belum cukup. Ukuran, jumlah, model, dan ongkos kirim bisa mengubah total biaya cukup jauh. Berikut hal yang perlu Anda hitung.</p>

<h2>Yang menentukan harga</h2>
<ul>
<li><strong>Ukuran:</strong> makin besar besek, makin banyak bahan dan waktu anyam.</li>
<li><strong>Jumlah:</strong> harga per pcs turun di tiap tier volume. Tier ini tertulis di setiap halaman produk.</li>
<li><strong>Model:</strong> besek bertutup, berpegangan, atau dengan finishing khusus butuh pengerjaan lebih lama.</li>
<li><strong>Tambahan:</strong> stiker logo, pita, atau kartu ucapan dihitung terpisah.</li>
<li><strong>Ongkir:</strong> besek ringan tapi makan tempat, jadi ekspedisi sering menghitung berat volume. Ongkir dihitung otomatis saat checkout.</li>
</ul>

<h2>Tips mendapat harga terbaik</h2>
<ol>
<li>Gabungkan kebutuhan dalam satu pesanan agar masuk tier yang lebih rendah.</li>
<li>Pakai satu atau dua ukuran saja daripada banyak ukuran dengan jumlah kecil.</li>
<li>Pesan jauh hari. Pesanan mendadak membatasi pilihan ekspedisi yang lebih hemat.</li>
<li>Untuk 25 pcs atau lebih per model, minta penawaran khusus.</li>
</ol>

<h2>Cek harga terbaru</h2>
<p>Harga eceran dan tier grosir terbaru ada di <a href="/shop">katalog besek bambu</a>. Untuk pesanan besar atau custom, kirim jumlah, ukuran, dan tanggal butuh lewat <a href="/grosir">halaman grosir</a>, dan kami balas dengan penawaran.</p>
HTML,
                'title_en' => 'Wholesale Bamboo Besek Prices: What Drives Them and How to Get the Best Deal',
                'meta_title_en' => 'Wholesale Bamboo Besek Prices: Getting the Best Deal',
                'excerpt_en' => 'Wholesale besek prices depend on size, quantity, lid style, and shipping. Know the factors so your event or business budget is accurate.',
                'meta_description_en' => 'What sets wholesale bamboo besek prices: size, quantity, style, and shipping. Tips for saving on bulk orders and how to request a quote.',
                'body_en' => <<<'HTML'
<p>When comparing wholesale bamboo besek prices, the price per piece is only part of the picture. Size, quantity, style, and shipping can change the total quite a lot. Here is what to account for.</p>

<h2>What sets the price</h2>
<ul>
<li><strong>Size:</strong> larger besek use more material and weaving time.</li>
<li><strong>Quantity:</strong> the price per piece drops at each volume tier, listed on every product page.</li>
<li><strong>Style:</strong> lidded, handled, or specially finished besek take longer to make.</li>
<li><strong>Extras:</strong> logo stickers, ribbons, or greeting cards are priced separately.</li>
<li><strong>Shipping:</strong> besek are light but bulky, so couriers often charge by volumetric weight. Shipping is calculated at checkout.</li>
</ul>

<h2>Getting the best price</h2>
<ol>
<li>Combine your needs into one order to reach a lower tier.</li>
<li>Stick to one or two sizes instead of many sizes in small quantities.</li>
<li>Order early. Rush orders limit the cheaper shipping options.</li>
<li>For 25 pieces or more per model, ask for a custom quote.</li>
</ol>

<h2>Check current prices</h2>
<p>Current retail prices and wholesale tiers are in the <a href="/shop">bamboo besek catalogue</a>. For large or custom orders, send the quantity, size, and date you need on the <a href="/grosir">wholesale page</a> and we will reply with a quote.</p>
HTML,
            ],
        ];
    }
}
