<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bucket;
use App\Models\Folder;

class FolderSeeder extends Seeder
{
    public function run(): void
    {
        $structures = [
            'bucket-akademik' => [
                'Data_Mahasiswa',
                'Data_Nilai',
                'Kartu_Rencana_Studi',
                'Transkrip_Nilai',
            ],

            'bucket-dosen' => [
                'Data_Dosen',
                'RPS',
                'Materi_Pengajaran',
            ],

            'bucket-materi' => [
                'Materi_Kuliah',
                'Modul_Pembelajaran',
                'Presentasi',
            ],

            'bucket-administrasi' => [
                'Surat_Menyurat',
                'Dokumen_Keuangan',
                'Dokumen_Institusi',
            ],

            'bucket-arsip' => [
                'Arsip_Akademik',
                'Arsip_Kegiatan',
                'Arsip_Dokumen',
            ],
        ];

        foreach ($structures as $bucketName => $folders) {
            $bucket = Bucket::where('name', $bucketName)->first();

            if (!$bucket) {
                continue;
            }

            foreach ($folders as $folderName) {
                Folder::firstOrCreate([
                    'bucket_id' => $bucket->id,
                    'parent_id' => null,
                    'name' => $folderName,
                ]);
            }
        }
    }
}