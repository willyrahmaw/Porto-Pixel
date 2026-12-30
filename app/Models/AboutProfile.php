<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutProfile extends Model
{
    protected $fillable = [
        'eyebrow',
        'heading',
        'heading_accent',
        'bio_paragraph_1',
        'bio_paragraph_2',
        'projects_count',
        'users_count',
        'satisfaction_rate',
    ];

    public static function current(): self
    {
        return static::first() ?? new static([
            'eyebrow' => '02 // Tentang Saya',
            'heading' => 'FULL STACK DEVELOPER &',
            'heading_accent' => 'ML ENTHUSIAST.',
            'bio_paragraph_1' => 'Halo! Saya Willy Rahma Wijaya, seorang Full Stack Developer dan Machine Learning Enthusiast asal Indonesia. Saya merancang serta membangun produk digital secara menyeluruh — mulai dari antarmuka frontend yang interaktif dan responsif, arsitektur backend & API yang skalabel, hingga pengelolaan database yang efisien.',
            'bio_paragraph_2' => 'Di luar pengembangan web, saya aktif mengeksplorasi Machine Learning & AI — memadukan model prediksi, pemrosesan data, dan automasi cerdas langsung ke dalam aplikasi web modern agar setiap sistem tidak hanya tampil solid, tetapi juga mampu memberikan nilai analitik dan pengalaman pengguna yang lebih adaptif.',
            'projects_count' => '24+',
            'users_count' => '12K+',
            'satisfaction_rate' => '99%',
        ]);
    }
}
