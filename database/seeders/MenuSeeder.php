<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Daftar menu awal Kreato Coffee (coffee & eatery), lengkap dengan foto.
 *
 * Jalankan: php artisan db:seed --class=MenuSeeder
 * (juga ikut dijalankan oleh `php artisan db:seed`)
 *
 * Aman dijalankan berulang kali: menu yang namanya sudah ada TIDAK diubah
 * (harga, kategori, deskripsi, dan status tersedia buatan admin tetap).
 * Menu lama hanya diberi foto bila belum punya.
 *
 * Foto ada di public/images/menu/item/ dan disalin ke storage (folder menu-images,
 * sama dengan unggahan admin) supaya bisa diganti dari panel admin.
 * Sumber foto: Unsplash (Unsplash License, bebas dipakai termasuk untuk usaha,
 * tanpa wajib mencantumkan nama). Kolom 'sumber' = https://images.unsplash.com/<sumber>.
 */
class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $baru = 0;

        foreach (self::daftar() as $data) {
            $menu = Menu::firstOrNew(['nama_menu' => $data['nama']]);

            if (! $menu->exists) {
                $menu->fill([
                    'kategori'  => $data['kategori'],
                    'harga'     => $data['harga'],
                    'deskripsi' => $data['deskripsi'],
                    'tersedia'  => true,
                ]);
                $baru++;
            }

            if (empty($menu->gambar) && ($path = self::salinFoto($data['foto']))) {
                $menu->gambar = $path;
            }

            $menu->save();
        }

        $this->command?->info("Menu: {$baru} menu baru ditambahkan, total " . Menu::count() . ' menu.');
    }

    /** Salin foto dari public/images/menu/item ke storage/app/public/menu-images */
    private static function salinFoto(string $foto): ?string
    {
        $sumber = public_path("images/menu/item/{$foto}.jpg");
        $tujuan = "menu-images/{$foto}.jpg";

        if (! is_file($sumber)) {
            return null;
        }

        if (! Storage::disk('public')->exists($tujuan)) {
            Storage::disk('public')->put($tujuan, (string) file_get_contents($sumber));
        }

        return $tujuan;
    }

    /** @return array<int, array{kategori: string, nama: string, harga: int, deskripsi: string, foto: string, sumber?: string}> */
    public static function daftar(): array
    {
        return [
            // ---------- Espresso Based ----------
            ['kategori' => 'Espresso Based', 'nama' => 'Espresso', 'harga' => 15000, 'foto' => 'espresso', 'sumber' => 'photo-1572286258217-40142c1c6a70',
                'deskripsi' => 'Satu shot espresso dari biji house blend. Pekat, wangi, dengan manis tipis di akhir.'],
            ['kategori' => 'Espresso Based', 'nama' => 'Americano', 'harga' => 20000, 'foto' => 'americano',
                'deskripsi' => 'Dua shot espresso dengan air panas. Pahit bersih tanpa gula.'],
            ['kategori' => 'Espresso Based', 'nama' => 'Cappuccino', 'harga' => 25000, 'foto' => 'cappuccino', 'sumber' => 'photo-1502462041640-b3d7e50d0662',
                'deskripsi' => 'Espresso, susu panas, dan busa susu tebal dengan taburan cokelat tipis.'],
            ['kategori' => 'Espresso Based', 'nama' => 'Caffe Latte', 'harga' => 25000, 'foto' => 'caffe-latte', 'sumber' => 'photo-1541167760496-1628856ab772',
                'deskripsi' => 'Espresso dengan banyak susu segar dan busa tipis. Lembut, cocok untuk yang baru mulai ngopi.'],
            ['kategori' => 'Espresso Based', 'nama' => 'Flat White', 'harga' => 26000, 'foto' => 'flat-white', 'sumber' => 'photo-1621135177072-57c9b6242e7a',
                'deskripsi' => 'Double ristretto dengan susu bertekstur halus. Rasa kopinya lebih terasa daripada latte.'],
            ['kategori' => 'Espresso Based', 'nama' => 'Mocha', 'harga' => 27000, 'foto' => 'mocha', 'sumber' => 'photo-1762411238451-b90dd1c74238',
                'deskripsi' => 'Espresso, cokelat, dan susu panas. Untuk yang suka kopi dan cokelat sekaligus.'],
            ['kategori' => 'Espresso Based', 'nama' => 'Caramel Macchiato', 'harga' => 28000, 'foto' => 'caramel-macchiato', 'sumber' => 'photo-1570517130750-10c67ffdde09',
                'deskripsi' => 'Susu vanila dan espresso dengan siraman saus karamel. Manis dan wangi.'],

            // ---------- Signature ----------
            ['kategori' => 'Signature', 'nama' => 'Kopi Susu Aren', 'harga' => 18000, 'foto' => 'kopi-susu-aren',
                'deskripsi' => 'Espresso, susu segar, dan gula aren. Manis legit, disajikan dingin.'],
            ['kategori' => 'Signature', 'nama' => 'Butterscotch Latte', 'harga' => 28000, 'foto' => 'butterscotch-latte', 'sumber' => 'photo-1517701550927-30cf4ba1dba5',
                'deskripsi' => 'Es latte dengan saus butterscotch buatan sendiri dan sejumput garam laut.'],
            ['kategori' => 'Signature', 'nama' => 'Vietnamese Drip', 'harga' => 22000, 'foto' => 'vietnamese-drip', 'sumber' => 'photo-1671014594641-262cc4b9a16d',
                'deskripsi' => 'Kopi robusta diseduh tetes demi tetes dengan phin di atas susu kental manis.'],
            ['kategori' => 'Signature', 'nama' => 'Cold Brew', 'harga' => 24000, 'foto' => 'cold-brew', 'sumber' => 'photo-1517959105821-eaf2591984ca',
                'deskripsi' => 'Kopi diseduh dingin selama 12 jam. Ringan, segar, dan rendah asam.'],
            ['kategori' => 'Signature', 'nama' => 'Affogato', 'harga' => 26000, 'foto' => 'affogato', 'sumber' => 'photo-1594631661960-34762327295a',
                'deskripsi' => 'Satu scoop es krim vanila disiram shot espresso panas.'],
            ['kategori' => 'Signature', 'nama' => 'V60 Single Origin', 'harga' => 25000, 'foto' => 'v60-single-origin', 'sumber' => 'photo-1442512595331-e89e73853f31',
                'deskripsi' => 'Kopi seduh manual dari biji single origin Nusantara. Tanyakan pilihan biji hari ini ke barista.'],

            // ---------- Non Coffee ----------
            ['kategori' => 'Non Coffee', 'nama' => 'Matcha Latte', 'harga' => 24000, 'foto' => 'matcha-latte',
                'deskripsi' => 'Matcha Jepang dengan susu segar, lembut dan sedikit manis.'],
            ['kategori' => 'Non Coffee', 'nama' => 'Signature Chocolate', 'harga' => 24000, 'foto' => 'signature-chocolate', 'sumber' => 'photo-1542990253-0d0f5be5f0ed',
                'deskripsi' => 'Cokelat pekat dengan susu segar. Bisa panas atau dingin.'],
            ['kategori' => 'Non Coffee', 'nama' => 'Red Velvet Latte', 'harga' => 25000, 'foto' => 'red-velvet-latte', 'sumber' => 'photo-1770947257992-04c3cde0328c',
                'deskripsi' => 'Susu rasa red velvet yang lembut dengan sentuhan cream cheese.'],
            ['kategori' => 'Non Coffee', 'nama' => 'Taro Latte', 'harga' => 24000, 'foto' => 'taro-latte', 'sumber' => 'photo-1745725247846-12a3e3109bbf',
                'deskripsi' => 'Susu dengan talas ungu. Manis lembut dengan wangi khas talas.'],

            // ---------- Special Tea ----------
            ['kategori' => 'Special Tea', 'nama' => 'Lychee Tea', 'harga' => 22000, 'foto' => 'lychee-tea', 'sumber' => 'photo-1785950179234-7aee375c02f7',
                'deskripsi' => 'Teh dingin dengan sirup dan buah leci utuh.'],
            ['kategori' => 'Special Tea', 'nama' => 'Lemon Tea', 'harga' => 18000, 'foto' => 'lemon-tea', 'sumber' => 'photo-1584351056582-50d8bbb8ea18',
                'deskripsi' => 'Teh dingin dengan perasan lemon segar. Asam manisnya pas.'],
            ['kategori' => 'Special Tea', 'nama' => 'Thai Tea', 'harga' => 20000, 'foto' => 'thai-tea', 'sumber' => 'photo-1644031995386-fe9665dc5b57',
                'deskripsi' => 'Teh Thailand dengan susu. Manis, creamy, disajikan dingin.'],
            ['kategori' => 'Special Tea', 'nama' => 'Jasmine Tea', 'harga' => 15000, 'foto' => 'jasmine-tea', 'sumber' => 'photo-1615227875116-ae28a77814fb',
                'deskripsi' => 'Teh melati panas tanpa gula. Hangat dan menenangkan.'],

            // ---------- Main Course ----------
            ['kategori' => 'Main Course', 'nama' => 'Nasi Goreng Kampung', 'harga' => 30000, 'foto' => 'nasi-goreng-kampung', 'sumber' => 'photo-1680674774705-90b4904b3a7f',
                'deskripsi' => 'Nasi goreng bumbu terasi dengan telur, ayam suwir, kerupuk, dan acar.'],
            ['kategori' => 'Main Course', 'nama' => 'Mie Goreng Jawa', 'harga' => 28000, 'foto' => 'mie-goreng-jawa', 'sumber' => 'photo-1680675494363-75bbf9838a09',
                'deskripsi' => 'Mie goreng manis gurih dengan sayuran, telur, dan ayam.'],
            ['kategori' => 'Main Course', 'nama' => 'Ayam Geprek Sambal Bawang', 'harga' => 28000, 'foto' => 'ayam-geprek-sambal-bawang', 'sumber' => 'photo-1732185269471-b62b52ca46f9',
                'deskripsi' => 'Ayam goreng tepung digeprek dengan sambal bawang, nasi putih, dan lalapan.'],
            ['kategori' => 'Main Course', 'nama' => 'Chicken Katsu Rice Bowl', 'harga' => 35000, 'foto' => 'chicken-katsu-rice-bowl', 'sumber' => 'photo-1679279726946-a158b8bcaa23',
                'deskripsi' => 'Katsu ayam renyah di atas nasi hangat dengan saus katsu dan salad kol.'],
            ['kategori' => 'Main Course', 'nama' => 'Beef Blackpepper Rice Bowl', 'harga' => 38000, 'foto' => 'beef-blackpepper-rice-bowl', 'sumber' => 'photo-1761064864527-d428a88cd4f5',
                'deskripsi' => 'Irisan daging sapi saus lada hitam dengan nasi hangat dan telur.'],
            ['kategori' => 'Main Course', 'nama' => 'Spaghetti Carbonara', 'harga' => 38000, 'foto' => 'spaghetti-carbonara', 'sumber' => 'photo-1588013273468-315fd88ea34c',
                'deskripsi' => 'Spaghetti saus krim keju dengan smoked beef dan lada hitam.'],
            ['kategori' => 'Main Course', 'nama' => 'Spaghetti Aglio Olio', 'harga' => 36000, 'foto' => 'spaghetti-aglio-olio', 'sumber' => 'photo-1739592774087-e67f104c3778',
                'deskripsi' => 'Spaghetti tumis bawang putih, cabai kering, dan minyak zaitun dengan udang.'],

            // ---------- Snacks ----------
            ['kategori' => 'Snacks', 'nama' => 'Croissant', 'harga' => 25000, 'foto' => 'croissant',
                'deskripsi' => 'Croissant mentega, renyah di luar dan lembut di dalam.'],
            ['kategori' => 'Snacks', 'nama' => 'French Fries', 'harga' => 20000, 'foto' => 'french-fries', 'sumber' => 'photo-1630384060421-cb20d0e0649d',
                'deskripsi' => 'Kentang goreng renyah dengan saus sambal dan mayones.'],
            ['kategori' => 'Snacks', 'nama' => 'Pisang Goreng Keju', 'harga' => 20000, 'foto' => 'pisang-goreng-keju', 'sumber' => 'photo-1762941904142-9d91ca413e66',
                'deskripsi' => 'Pisang goreng hangat dengan parutan keju dan susu kental manis cokelat.'],
            ['kategori' => 'Snacks', 'nama' => 'Chicken Wings', 'harga' => 30000, 'foto' => 'chicken-wings', 'sumber' => 'photo-1567620832903-9fc6debc209f',
                'deskripsi' => 'Enam potong sayap ayam dengan saus pedas manis.'],
            ['kategori' => 'Snacks', 'nama' => 'Roti Bakar Cokelat Keju', 'harga' => 22000, 'foto' => 'roti-bakar-cokelat-keju', 'sumber' => 'photo-1693858326799-3299d7317f69',
                'deskripsi' => 'Roti bakar mentega dengan isian cokelat dan keju.'],
            ['kategori' => 'Snacks', 'nama' => 'Dimsum Ayam', 'harga' => 22000, 'foto' => 'dimsum-ayam', 'sumber' => 'photo-1523905330026-b8bd1f5f320e',
                'deskripsi' => 'Empat dimsum ayam kukus dengan saus sambal.'],

            // ---------- Sweet Corner ----------
            ['kategori' => 'Sweet Corner', 'nama' => 'Fudgy Brownies', 'harga' => 22000, 'foto' => 'fudgy-brownies', 'sumber' => 'photo-1636743715220-d8f8dd900b87',
                'deskripsi' => 'Brownies cokelat padat dan lembap, cocok ditemani kopi hitam.'],
            ['kategori' => 'Sweet Corner', 'nama' => 'Burnt Cheesecake', 'harga' => 32000, 'foto' => 'burnt-cheesecake', 'sumber' => 'photo-1635327173758-85badf17f995',
                'deskripsi' => 'Cheesecake ala Basque dengan permukaan karamel dan bagian tengah yang lembut.'],
            ['kategori' => 'Sweet Corner', 'nama' => 'Waffle Ice Cream', 'harga' => 28000, 'foto' => 'waffle-ice-cream', 'sumber' => 'photo-1562513872-634b8fae6dbe',
                'deskripsi' => 'Waffle hangat dengan es krim vanila dan saus cokelat.'],
            ['kategori' => 'Sweet Corner', 'nama' => 'Tiramisu', 'harga' => 30000, 'foto' => 'tiramisu', 'sumber' => 'photo-1571877227200-a0d98ea607e9',
                'deskripsi' => 'Lapisan savoiardi, espresso, dan krim mascarpone dengan taburan cokelat.'],
            ['kategori' => 'Sweet Corner', 'nama' => 'Choco Chip Cookies', 'harga' => 15000, 'foto' => 'choco-chip-cookies', 'sumber' => 'photo-1499636136210-6f4ee915583e',
                'deskripsi' => 'Dua cookies cokelat chip, renyah di pinggir dan lembut di tengah.'],
        ];
    }
}
