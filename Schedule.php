<?php

namespace App\Libraries;

/** Aturan jam booking: mengikuti jam operasional dan menolak jadwal yang sudah terisi. */
class Schedule
{
    /**
     * Slot (tiap 30 menit) yang masih kosong untuk layanan berdurasi $duration menit.
     * Asumsi: satu nail artist, jadi dua pesanan tidak boleh tumpang tindih.
     */
    public static function slots(string $date, int $duration): array
    {
        $s       = studio();
        $weekend = date('N', strtotime($date)) >= 6;
        $open    = strtotime($date . ' ' . $s[$weekend ? 'weekend_open' : 'weekday_open']);
        $close   = strtotime($date . ' ' . $s[$weekend ? 'weekend_close' : 'weekday_close']);
        $now     = strtotime(today_time()->toDateTimeString());

        $rows = model('OrderModel')->select('orders.schedule_time, designs.duration')
            ->join('designs', 'designs.id = orders.design_id', 'left')
            ->where('schedule_date', $date)->where('status !=', 'ditolak')->findAll();

        $slots = [];
        for ($t = $open; $t + $duration * 60 <= $close; $t += 1800) {
            if ($t <= $now) {
                continue;
            }
            foreach ($rows as $r) {
                $start = strtotime($date . ' ' . $r['schedule_time']);
                if ($t < $start + (int) $r['duration'] * 60 && $start < $t + $duration * 60) {
                    continue 2;
                }
            }
            $slots[] = date('H:i', $t);
        }

        return $slots;
    }
}
