<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/** Data contoh sesuai desain. Jalankan hanya pada database kosong. */
class OrbitSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('users')->countAllResults() > 0) {
            echo "Database sudah berisi data, seeder dilewati.\n";

            return;
        }
        $now = date('Y-m-d H:i:s');

        $users = [
            ['Orbit Nails Studio', 'admin@orbitnails.id', '0812 3456 7890', 'admin123', 'admin', null],
            ['Nadia Putri', 'nadia@email.com', '0812 3456 7890', 'nadia123', 'customer', 'Jl. Kemang Raya No. 18, Jakarta Selatan'],
            ['Alya Ratri', 'alya@email.com', '0813 1111 2222', 'demo1234', 'customer', 'Jl. Cipete Raya No. 5, Jakarta Selatan'],
            ['Sinta Laras', 'sinta@email.com', '0813 3333 4444', 'demo1234', 'customer', null],
            ['Rani Putri', 'rani@email.com', '0813 5555 6666', 'demo1234', 'customer', null],
            ['Dewi Amalia', 'dewi@email.com', '0813 7777 8888', 'demo1234', 'customer', 'Jl. Cilandak KKO No. 9, Jakarta Selatan'],
        ];
        foreach ($users as [$name, $email, $phone, $pass, $role, $address]) {
            $this->db->table('users')->insert(['name' => $name, 'email' => $email, 'phone' => $phone,
                'password_hash' => password_hash($pass, PASSWORD_DEFAULT), 'role' => $role, 'address' => $address,
                'created_at' => $now, 'updated_at' => $now]);
        }

        $designs = [
            1 => ['Rosé Orbit', 'Galaxy', 185000, 90, 'rose-orbit.jpg', 'Gel rosé mengilap dengan garis orbital tipis, kilau halus, dan detail bintang yang dilukis tangan.'],
            2 => ['French Pearl', 'French', 165000, 75, 'french-pearl.jpg', 'French tip putih yang bersih di atas warna nude mengilap, dengan aksen mutiara kecil.'],
            3 => ['Sugar Hearts', 'French', 175000, 80, 'sugar-hearts.jpg', 'French tip merah muda dengan hiasan hati mungil yang dilukis tangan.'],
            4 => ['Lilac Comet', 'Galaxy', 195000, 95, 'lilac-comet.jpg', 'Gel lilac berkilau dengan sapuan garis seperti ekor komet.'],
        ];
        foreach ($designs as $id => [$name, $cat, $price, $dur, $img, $desc]) {
            $this->db->table('designs')->insert(['id' => $id, 'name' => $name, 'category' => $cat, 'price' => $price,
                'duration' => $dur, 'image' => $img, 'description' => $desc, 'created_at' => $now, 'updated_at' => $now]);
        }

        $add = function (int $id, int $user, int $design, string $service, string $date, string $time, string $status, ?int $transport = null) use ($designs, $users) {
            [$name, , $price] = $designs[$design];
            $transport ??= $service === 'home' ? 35000 : 0;
            $this->db->table('orders')->insert(['id' => $id, 'user_id' => $user, 'design_id' => $design,
                'design_name' => $name, 'service' => $service, 'price' => $price, 'transport' => $transport,
                'total' => $price + $transport, 'schedule_date' => $date, 'schedule_time' => $time,
                'address' => $service === 'home' ? $users[$user - 1][5] : null, 'phone' => $users[$user - 1][2],
                'status' => $status, 'created_at' => $date . ' 08:00:00', 'updated_at' => $date . ' 08:00:00']);
        };

        // Juni 2026: 32 pesanan selesai, total Rp5.840.000 (Rosé 12, French 9, Lilac 6, Sugar 5).
        // Tiga di antaranya ditulis terpisah: #ON-1045 dan riwayat Nadia (French Pearl).
        $weeks = [
            [[1, 1, 1, 2, 2, 4], 1], [[1, 1, 1, 2, 2, 3, 4, 4, 3], 10 - 2], [[1, 1, 1, 2, 3, 3, 4], 15], [[1, 1, 1, 2, 2, 3, 4, 4], 22],
        ];
        $id = 1001;
        foreach ($weeks as $w => [$list, $first]) {
            foreach ($list as $i => $design) {
                // tiga pesanan home service (transport 35rb, 35rb, promo 20rb)
                $home = $i === 0 && $w < 3;
                $add($id++, 3 + ($i % 3), $design, $home ? 'home' : 'studio',
                    sprintf('2026-06-%02d', $first + intdiv($i, 2)), $i % 2 ? '14:00' : '10:00', 'selesai',
                    $home && $w === 2 ? 20000 : null);
            }
        }
        $add($id++, 2, 2, 'studio', '2026-06-12', '15:00', 'selesai');

        // Mei 2026, untuk pembanding laporan.
        $may = 901;
        for ($i = 0; $i < 29; $i++) {
            $add($may++, 3 + ($i % 4), [1, 2, 3, 4, 1][$i % 5], 'studio', sprintf('2026-05-%02d', 1 + ($i % 26)), $i % 2 ? '14:00' : '10:00', 'selesai');
        }
        $add($may, 2, 3, 'home', '2026-05-27', '12:00', 'ditolak');

        $add(1044, 6, 3, 'home', '2026-06-17', '12:00', 'ditolak');
        $add(1045, 5, 2, 'studio', '2026-06-18', '14:00', 'selesai');
        $add(1046, 4, 1, 'studio', '2026-06-19', '16:00', 'dikonfirmasi');
        $add(1047, 3, 4, 'home', '2026-06-20', '11:00', 'diproses');
        $add(1048, 2, 1, 'studio', '2026-06-20', '13:00', 'menunggu');

        model('SettingModel')->put([
            'name' => 'Orbit Nails Studio', 'email' => 'halo@orbitnails.id', 'whatsapp' => '+62 812 3456 7890',
            'address' => 'Jl. Kemang Raya No. 18, Jakarta Selatan', 'weekday_open' => '10:00', 'weekday_close' => '19:00',
            'weekend_open' => '09:00', 'weekend_close' => '18:00', 'areas' => 'Kemang, Cipete, Cilandak, Pondok Indah',
            'city' => 'Jakarta Selatan', 'transport' => '35000',
        ]);
    }
}
