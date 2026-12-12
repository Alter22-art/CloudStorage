<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bucket;

class BucketSeeder extends Seeder
{
    public function run(): void
    {
        $buckets = [
            [
                'name' => 'bucket-akademik',
                'description' => 'Penyimpanan data mahasiswa',
            ],
            [
                'name' => 'bucket-dosen',
                'description' => 'Penyimpanan data dosen',
            ],
            [
                'name' => 'bucket-materi',
                'description' => 'Penyimpanan materi perkuliahan',
            ],
            [
                'name' => 'bucket-administrasi',
                'description' => 'Penyimpanan dokumen administrasi',
            ],
            [
                'name' => 'bucket-arsip',
                'description' => 'Penyimpanan arsip akademik',
            ],
        ];

        foreach ($buckets as $bucket) {
            Bucket::firstOrCreate(
                ['name' => $bucket['name']],
                ['description' => $bucket['description']]
            );
        }
    }
}