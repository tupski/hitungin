<?php

namespace Database\Seeders;

use App\Models\Halaman;
use Illuminate\Database\Seeder;

class HalamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'judul' => 'Tentang Kami',
                'slug' => 'tentang-kami',
                'konten' => '<h2>Tentang Hitungin.my.id</h2>
<p>Hitungin.my.id adalah platform kalkulator online gratis yang menyediakan berbagai alat perhitungan untuk membantu Anda dalam kehidupan sehari-hari. Kami menyediakan kalkulator finansial, kesehatan, islami, dan utilitas lainnya yang mudah digunakan dan akurat.</p>
<h3>Misi Kami</h3>
<p>Misi kami adalah menyediakan alat perhitungan yang mudah diakses, akurat, dan gratis untuk semua orang. Kami berkomitmen untuk terus mengembangkan dan menambah koleksi kalkulator kami sesuai dengan kebutuhan pengguna.</p>
<h3>Visi Kami</h3>
<p>Menjadi platform kalkulator online terpercaya dan terlengkap di Indonesia yang membantu jutaan pengguna dalam membuat keputusan yang lebih baik melalui perhitungan yang akurat.</p>',
                'meta_title' => 'Tentang Kami - Hitungin.my.id',
                'meta_description' => 'Pelajari lebih lanjut tentang Hitungin.my.id, platform kalkulator online gratis yang menyediakan berbagai alat perhitungan untuk kehidupan sehari-hari.',
                'aktif' => true,
            ],
            [
                'judul' => 'Hubungi Kami',
                'slug' => 'hubungi-kami',
                'konten' => '<h2>Hubungi Kami</h2>
<p>Kami senang mendengar dari Anda! Jika Anda memiliki pertanyaan, saran, atau masukan tentang layanan kami, jangan ragu untuk menghubungi kami.</p>
<h3>Informasi Kontak</h3>
<p><strong>Email:</strong> info@hitungin.my.id</p>
<p><strong>Alamat:</strong> Jakarta, Indonesia</p>
<h3>Jam Operasional</h3>
<p>Senin - Jumat: 09:00 - 17:00 WIB<br>
Sabtu - Minggu: Libur</p>
<p>Kami akan berusaha merespons pesan Anda dalam waktu 1-2 hari kerja.</p>',
                'meta_title' => 'Hubungi Kami - Hitungin.my.id',
                'meta_description' => 'Hubungi tim Hitungin.my.id untuk pertanyaan, saran, atau masukan tentang layanan kalkulator online kami.',
                'aktif' => true,
            ],
            [
                'judul' => 'Kebijakan Privasi',
                'slug' => 'kebijakan-privasi',
                'konten' => '<h2>Kebijakan Privasi</h2>
<p>Terakhir diperbarui: ' . date('d F Y') . '</p>
<h3>Informasi yang Kami Kumpulkan</h3>
<p>Kami mengumpulkan informasi yang Anda berikan secara langsung kepada kami saat menggunakan layanan kami, termasuk data yang Anda masukkan ke dalam kalkulator kami. Kami juga mengumpulkan informasi secara otomatis melalui cookies dan teknologi pelacakan serupa.</p>
<h3>Penggunaan Informasi</h3>
<p>Kami menggunakan informasi yang kami kumpulkan untuk:</p>
<ul>
<li>Menyediakan, memelihara, dan meningkatkan layanan kami</li>
<li>Memahami dan menganalisis bagaimana Anda menggunakan layanan kami</li>
<li>Mengembangkan fitur, produk, dan layanan baru</li>
<li>Berkomunikasi dengan Anda tentang layanan kami</li>
</ul>
<h3>Keamanan Data</h3>
<p>Kami mengambil langkah-langkah yang wajar untuk melindungi informasi Anda dari kehilangan, pencurian, penyalahgunaan, dan akses tidak sah.</p>
<h3>Cookies</h3>
<p>Kami menggunakan cookies dan teknologi pelacakan serupa untuk mengumpulkan dan melacak informasi tentang layanan kami dan meningkatkan serta menganalisis layanan kami.</p>',
                'meta_title' => 'Kebijakan Privasi - Hitungin.my.id',
                'meta_description' => 'Baca kebijakan privasi Hitungin.my.id untuk memahami bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi Anda.',
                'aktif' => true,
            ],
            [
                'judul' => 'Syarat dan Ketentuan',
                'slug' => 'syarat-dan-ketentuan',
                'konten' => '<h2>Syarat dan Ketentuan</h2>
<p>Terakhir diperbarui: ' . date('d F Y') . '</p>
<h3>Penerimaan Syarat</h3>
<p>Dengan mengakses dan menggunakan situs web Hitungin.my.id, Anda menyetujui untuk terikat oleh syarat dan ketentuan ini. Jika Anda tidak setuju dengan syarat dan ketentuan ini, mohon untuk tidak menggunakan layanan kami.</p>
<h3>Penggunaan Layanan</h3>
<p>Anda setuju untuk menggunakan layanan kami hanya untuk tujuan yang sah dan sesuai dengan syarat dan ketentuan ini. Anda tidak boleh menggunakan layanan kami:</p>
<ul>
<li>Dengan cara yang melanggar hukum atau peraturan yang berlaku</li>
<li>Untuk mengirimkan atau menyebarkan materi yang berbahaya atau tidak pantas</li>
<li>Untuk mencoba mendapatkan akses tidak sah ke sistem kami</li>
<li>Untuk mengganggu atau merusak layanan kami</li>
</ul>
<h3>Hak Kekayaan Intelektual</h3>
<p>Semua konten di situs web ini, termasuk teks, grafik, logo, dan perangkat lunak, adalah milik Hitungin.my.id dan dilindungi oleh hukum hak cipta.</p>
<h3>Batasan Tanggung Jawab</h3>
<p>Layanan kami disediakan "sebagaimana adanya" tanpa jaminan apa pun. Kami tidak bertanggung jawab atas kerugian atau kerusakan yang timbul dari penggunaan layanan kami.</p>
<h3>Perubahan Syarat</h3>
<p>Kami berhak untuk mengubah syarat dan ketentuan ini sewaktu-waktu. Perubahan akan berlaku segera setelah dipublikasikan di situs web ini.</p>',
                'meta_title' => 'Syarat dan Ketentuan - Hitungin.my.id',
                'meta_description' => 'Baca syarat dan ketentuan penggunaan layanan Hitungin.my.id sebelum menggunakan kalkulator online kami.',
                'aktif' => true,
            ],
            [
                'judul' => 'Disclaimer',
                'slug' => 'disclaimer',
                'konten' => '<h2>Disclaimer</h2>
<p>Terakhir diperbarui: ' . date('d F Y') . '</p>
<h3>Informasi Umum</h3>
<p>Informasi yang disediakan oleh Hitungin.my.id hanya untuk tujuan informasi umum. Semua informasi di situs web ini disediakan dengan itikad baik, namun kami tidak membuat pernyataan atau jaminan apa pun, tersurat maupun tersirat, mengenai keakuratan, kecukupan, validitas, keandalan, ketersediaan, atau kelengkapan informasi apa pun di situs web ini.</p>
<h3>Tidak Ada Nasihat Profesional</h3>
<p>Informasi di situs web ini tidak dimaksudkan sebagai nasihat profesional. Hasil perhitungan dari kalkulator kami hanya bersifat estimasi dan tidak boleh dijadikan sebagai satu-satunya dasar untuk pengambilan keputusan finansial atau keputusan penting lainnya. Kami sangat menyarankan Anda untuk berkonsultasi dengan profesional yang berkualifikasi sebelum membuat keputusan berdasarkan informasi dari situs web ini.</p>
<h3>Akurasi Perhitungan</h3>
<p>Meskipun kami berusaha untuk memastikan bahwa semua kalkulator kami akurat dan terkini, kami tidak dapat menjamin bahwa hasil perhitungan akan selalu 100% akurat. Faktor-faktor seperti perubahan kebijakan, peraturan, atau kondisi pasar dapat mempengaruhi hasil perhitungan.</p>
<h3>Tautan Eksternal</h3>
<p>Situs web ini mungkin berisi tautan ke situs web eksternal yang tidak disediakan atau dikelola oleh kami. Kami tidak bertanggung jawab atas konten, kebijakan privasi, atau praktik situs web pihak ketiga mana pun.</p>
<h3>Batasan Tanggung Jawab</h3>
<p>Dalam keadaan apa pun, kami tidak akan bertanggung jawab atas kerugian atau kerusakan khusus, tidak langsung, insidental, atau konsekuensial apa pun yang timbul dari atau terkait dengan penggunaan atau ketidakmampuan untuk menggunakan layanan kami.</p>',
                'meta_title' => 'Disclaimer - Hitungin.my.id',
                'meta_description' => 'Baca disclaimer Hitungin.my.id untuk memahami batasan dan tanggung jawab terkait penggunaan kalkulator online kami.',
                'aktif' => true,
            ],
        ];

        foreach ($pages as $page) {
            Halaman::updateOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }
    }
}
