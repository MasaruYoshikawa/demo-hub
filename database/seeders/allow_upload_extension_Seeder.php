<?php

namespace Database\Seeders;

use App\Models\AllowUploadExtension;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class allow_upload_extension_Seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            AllowUploadExtension::create([
                'id' => 1,
                'extensions' => 'mp3',
            ]);

            AllowUploadExtension::create([
                'id' => 2,
                'extensions' => 'mp3,aac,mp4,m4a,flac,wma,aiff,alac',
            ]);

    }
}
