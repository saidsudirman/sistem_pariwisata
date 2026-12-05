<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;
use App\Models\Destination;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Data Paket Wisata
        |--------------------------------------------------------------------------
        */

        $packages = [
            [
                'name' => 'Paket Wisata Alam',
                'slug' => 'paket-wisata-alam',
                'description' => 'Nikmati pengalaman wisata alam dengan pemandangan yang indah, udara segar, dan berbagai aktivitas menarik bersama keluarga maupun teman.',
                'duration_days' => 2,
                'duration_nights' => 1,
                'price' => 350000,
                'quota' => 20,
                'meeting_point' => 'Makassar',
                'facilities' => [
                    'Transportasi wisata',
                    'Tiket masuk destinasi',
                    'Pemandu wisata',
                    'Konsumsi',
                    'Dokumentasi',
                ],
                'requirements' => [
                    'Peserta dalam kondisi sehat',
                    'Membawa identitas diri',
                    'Mengikuti arahan pemandu wisata',
                ],
                'status' => 'aktif',
            ],

            [
                'name' => 'Paket Wisata Keluarga',
                'slug' => 'paket-wisata-keluarga',
                'description' => 'Paket perjalanan wisata yang cocok untuk keluarga dengan pilihan destinasi menarik dan kegiatan rekreasi yang menyenangkan.',
                'duration_days' => 3,
                'duration_nights' => 2,
                'price' => 750000,
                'quota' => 15,
                'meeting_point' => 'Makassar',
                'facilities' => [
                    'Transportasi pulang pergi',
                    'Akomodasi penginapan',
                    'Tiket masuk destinasi',
                    'Konsumsi',
                    'Pemandu wisata',
                ],
                'requirements' => [
                    'Melakukan pemesanan sebelum keberangkatan',
                    'Membawa identitas diri',
                    'Mematuhi jadwal perjalanan',
                ],
                'status' => 'aktif',
            ],

            [
                'name' => 'Paket Wisata Budaya',
                'slug' => 'paket-wisata-budaya',
                'description' => 'Jelajahi kekayaan budaya, sejarah, dan tradisi lokal melalui perjalanan wisata edukatif yang memberikan pengalaman baru.',
                'duration_days' => 1,
                'duration_nights' => 0,
                'price' => 250000,
                'quota' => 25,
                'meeting_point' => 'Makassar',
                'facilities' => [
                    'Transportasi wisata',
                    'Tiket masuk destinasi',
                    'Pemandu wisata',
                    'Dokumentasi',
                ],
                'requirements' => [
                    'Membawa identitas diri',
                    'Mengikuti aturan lokasi wisata',
                    'Menjaga kebersihan lingkungan',
                ],
                'status' => 'aktif',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | Simpan Data Paket
        |--------------------------------------------------------------------------
        */

        foreach ($packages as $data) {
            Package::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Hubungkan Paket dengan Destinasi
        |--------------------------------------------------------------------------
        */

        $destinations = Destination::with('category')
            ->where('status', 'aktif')
            ->get();

        $packageAlam = Package::where(
            'slug',
            'paket-wisata-alam'
        )->first();

        $packageKeluarga = Package::where(
            'slug',
            'paket-wisata-keluarga'
        )->first();

        $packageBudaya = Package::where(
            'slug',
            'paket-wisata-budaya'
        )->first();

        if ($packageAlam) {
            $idsAlam = $destinations
                ->filter(fn ($destination) =>
                    $destination->category?->name === 'Wisata Alam'
                )
                ->take(3)
                ->pluck('id')
                ->toArray();

            $packageAlam->destinations()->sync($idsAlam);
        }

        if ($packageKeluarga) {
            $idsKeluarga = $destinations
                ->take(3)
                ->pluck('id')
                ->toArray();

            $packageKeluarga->destinations()->sync($idsKeluarga);
        }

        if ($packageBudaya) {
            $idsBudaya = $destinations
                ->filter(fn ($destination) =>
                    $destination->category?->name === 'Wisata Budaya'
                )
                ->take(3)
                ->pluck('id')
                ->toArray();

            $packageBudaya->destinations()->sync($idsBudaya);
        }
    }
}
