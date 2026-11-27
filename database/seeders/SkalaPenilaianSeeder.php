<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use App\Models\SkalaPenilaian;
use Illuminate\Database\Seeder;

class SkalaPenilaianSeeder extends Seeder
{
    public function run(): void
    {
        $rubrik = [
            'C1' => [
                1 => 'Sering melanggar jadwal atau belum siap bertugas saat shift dimulai, tanpa memberikan konfirmasi atau alasan yang jelas.',
                2 => 'Beberapa kali terlambat, tidak hadir sesuai ketentuan, atau belum siap di station kerja saat operasional shift dimulai.',
                3 => 'Umumnya memenuhi jadwal, namun sesekali masih terlambat atau perlu diingatkan oleh atasan untuk segera bersiap di posisinya.',
                4 => 'Konsisten hadir tepat waktu dan siap bertugas sebelum shift dimulai, dengan catatan keterlambatan yang sangat minimal.',
                5 => 'Sangat konsisten hadir tepat waktu, selalu siap bertugas sebelum shift dimulai, serta memiliki catatan disiplin yang sempurna.',
            ],
            'C2' => [
                1 => 'Hasil pekerjaan sering di bawah standar, memiliki kesalahan serius atau berulang yang berdampak besar pada mutu.',
                2 => 'Hasil pekerjaan beberapa kali tidak memenuhi standar, dengan kesalahan berulang yang memerlukan perbaikan signifikan.',
                3 => 'Hasil pekerjaan umumnya memenuhi standar dasar, namun masih terdapat kesalahan minor yang memerlukan koreksi.',
                4 => 'Hasil pekerjaan konsisten memenuhi standar, dengan kesalahan yang jarang terjadi dan hanya berdampak kecil.',
                5 => 'Hasil pekerjaan selalu melampaui atau sangat konsisten memenuhi standar, hampir tanpa cela, dan bebas dari kesalahan besar.',
            ],
            'C3' => [
                1 => 'Banyak tugas utama yang terbengkalai dan tidak tuntas, serta tidak ada inisiatif untuk memberi kabar atau meminta bantuan ke tim lain.',
                2 => 'Beberapa tugas sering terlewat, seperti checklist kebersihan atau restock bahan, dan baru diselesaikan setelah ditegur berulang kali oleh atasan.',
                3 => 'Umumnya mampu menyelesaikan tugas harian, namun sesekali masih ada yang terlewat atau perlu diingatkan, misalnya lupa update logbook atau closingan kurang rapi.',
                4 => 'Hampir seluruh tugas diselesaikan dengan baik; jika ada kendala di lapangan, karyawan aktif berkomunikasi dengan tim atau atasan untuk mencari solusi.',
                5 => 'Seluruh tugas diselesaikan dengan sempurna tanpa perlu diawasi, serta sangat proaktif berkoordinasi dan serah terima (handover) tugas dengan operasional shift berikutnya.',
            ],
            'C4' => [
                1 => 'Pasif dan hampir selalu menunggu instruksi atasan, bahkan untuk tugas operasional rutin yang sudah menjadi makanan sehari-hari.',
                2 => 'Jarang peka terhadap situasi outlet; cenderung acuh dan baru bergerak menangani masalah setelah ditegur atau diarahkan beberapa kali.',
                3 => 'Mampu berinisiatif pada tugas-tugas rutin, namun masih ragu-ragu atau membutuhkan arahan atasan saat menghadapi situasi non-rutin.',
                4 => 'Peka terhadap kebutuhan outlet dan sigap mengambil tindakan yang tepat tanpa perlu diingatkan, serta tahu batasan tanggung jawabnya.',
                5 => 'Sangat proaktif mengenali kebutuhan operasional, tanggap mengambil tindakan darurat sesuai SOP, dan tahu persis kapan harus melapor ke atasan jika masalah di luar wewenangnya.',
            ],
            'C5' => [
                1 => 'Sering menutup diri dari komunikasi, menyembunyikan informasi penting operasional, atau menolak membantu tim lain tanpa alasan yang sah.',
                2 => 'Koordinasi kerja dengan rekan satu shift sering bermasalah, memicu salah paham, dan kerap membutuhkan penanganan atau teguran dari atasan.',
                3 => 'Mampu bekerja sama dalam situasi normal, namun koordinasi dan penyampaian informasi terkadang meleset saat outlet mulai sibuk (rush hour).',
                4 => 'Konsisten menjaga komunikasi yang baik, sigap berkoordinasi antardivisi, misalnya Kasir ke Dapur, serta mendukung rekan kerja secara proporsional.',
                5 => 'Menjadi motor penggerak kekompakan tim; sangat proaktif menjaga kelancaran flow operasional lewat komunikasi yang taktis, jelas, dan selalu siap saling back-up.',
            ],
        ];

        foreach ($rubrik as $kode => $skala) {
            $kriteria = Kriteria::where('kode', $kode)->first();

            if (! $kriteria) {
                continue;
            }

            foreach ($skala as $nilai => $deskripsi) {
                SkalaPenilaian::updateOrCreate(
                    [
                        'kriteria_id' => $kriteria->id,
                        'nilai' => $nilai,
                    ],
                    [
                        'deskripsi' => $deskripsi,
                    ]
                );
            }
        }
    }
}
