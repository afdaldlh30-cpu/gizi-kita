<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::first();

        $categories = [
            'Gizi Seimbang',
            'Pola Makan Sehat',
            'Kebutuhan Nutrisi',
            'Tips Kesehatan',
        ];

        $categoryMap = [];
        foreach ($categories as $name) {
            $slug = Str::slug($name);
            $categoryMap[$name] = ArticleCategory::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }

        $articles = [
            [
                'category' => 'Gizi Seimbang',
                'title' => 'Panduan Isi Piringku untuk Gizi Seimbang Sehari-hari',
                'excerpt' => 'Kenali porsi ideal karbohidrat, lauk pauk, sayur, dan buah dalam satu piring makan sesuai anjuran Kemenkes RI.',
                'content' => '<p>Konsep <strong>Isi Piringku</strong> menggantikan slogan lama 4 Sehat 5 Sempurna dengan penekanan pada porsi makan yang seimbang dalam sekali makan.</p><h3>Pembagian Porsi Ideal</h3><ul><li><strong>Setengah piring</strong> diisi sayur dan buah-buahan (sayur lebih banyak daripada buah).</li><li><strong>Setengah piring lainnya</strong> diisi makanan pokok (sumber karbohidrat) dan lauk pauk (sumber protein hewani serta nabati).</li></ul><p>Selain komposisi makanan, jangan lupa minum air putih minimal 8 gelas per hari, membatasi gula, garam, dan lemak, serta rutin beraktivitas fisik.</p>',
            ],
            [
                'category' => 'Pola Makan Sehat',
                'title' => 'Mengatur Jadwal Makan Teratur agar Metabolisme Tetap Optimal',
                'excerpt' => 'Melewatkan sarapan atau makan terlalu larut dapat memengaruhi energi dan berat badan. Simak cara mengatur jadwal makan.',
                'content' => '<p>Tubuh membutuhkan pasokan energi yang stabil sepanjang hari. Mengatur jadwal makan 3 kali makan utama dan 1–2 kali selingan sehat membantu menjaga kadar gula darah tetap stabil.</p><h3>Tips Jadwal Makan</h3><ol><li>Sarapan dalam 1–2 jam setelah bangun tidur dengan kombinasi protein dan serat.</li><li>Makan siang tepat waktu untuk mencegah rasa lapar berlebihan di sore hari.</li><li>Makan malam minimal 2–3 jam sebelum tidur dengan porsi lebih ringan.</li></ol>',
            ],
            [
                'category' => 'Kebutuhan Nutrisi',
                'title' => 'Peran Protein Hewani dan Nabati dalam Memelihara Massa Otot',
                'excerpt' => 'Protein tidak hanya penting untuk pertumbuhan, tetapi juga menjaga daya tahan tubuh dan rasa kenyang lebih lama.',
                'content' => '<p>Protein tersusun dari asam amino yang berperan membangun jaringan tubuh, enzim, dan hormon. Mengombinasikan sumber <strong>protein hewani</strong> (ikan, telur, ayam, daging tanpa lemak) dengan <strong>protein nabati</strong> (tempe, tahu, kacang-kacangan) memberi profil asam amino yang lengkap.</p><p>Sebagai panduan umum, orang dewasa sehat membutuhkan sekitar 0,8–1,0 gram protein per kilogram berat badan per hari.</p>',
            ],
            [
                'category' => 'Tips Kesehatan',
                'title' => 'Memahami Indeks Massa Tubuh (IMT) dan Batasannya',
                'excerpt' => 'IMT adalah skrining awal status gizi orang dewasa. Ketahui cara membacanya dan kapan harus berkonsultasi ke ahli gizi.',
                'content' => '<p>Indeks Massa Tubuh (IMT) dihitung dengan membagi berat badan (kg) dengan kuadrat tinggi badan (m²). Di Indonesia, Kemenkes RI menetapkan rentang normal dewasa berada pada angka <strong>18,5 hingga 25,0</strong>.</p><blockquote>IMT merupakan informasi skrining awal dan bukan diagnosis medis. Faktor seperti massa otot atlet atau kondisi kehamilan tidak tercermin langsung dari angka IMT.</blockquote><p>Gunakan fitur pemantauan berkala untuk melihat tren perubahan berat badan dari waktu ke waktu.</p>',
            ],
        ];

        foreach ($articles as $index => $item) {
            $slug = Str::slug($item['title']);
            Article::updateOrCreate(
                ['slug' => $slug],
                [
                    'admin_id' => $admin->id,
                    'category_id' => $categoryMap[$item['category']]->id,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],
                    'is_published' => true,
                    'published_at' => now()->subDays(count($articles) - $index),
                ]
            );
        }
    }
}
