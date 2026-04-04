<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Media;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $images = [
            'https://res.cloudinary.com/de8zjwcva/image/upload/v1775265207/wjdzo8hb3bd1vvkojkfi.png',
            'https://res.cloudinary.com/de8zjwcva/image/upload/v1775265158/tutorial-api-rest-laravel_jxbsmr.png',
            'https://res.cloudinary.com/de8zjwcva/image/upload/v1775265157/tendencias-diseno-web-2024_egfodf.png',
            'https://res.cloudinary.com/de8zjwcva/image/upload/v1775265156/seo-2024-estrategias_wvt8kp.jpg',
            'https://res.cloudinary.com/de8zjwcva/image/upload/v1775265155/principios-diseno-ui-ux_cw2nbb.jpg',
            'https://res.cloudinary.com/de8zjwcva/image/upload/v1775265154/introduccion-a-laravel-12_qfutfb.jpg',
            'https://res.cloudinary.com/de8zjwcva/image/upload/v1775265153/iniciar-negocio-en-linea_i2brst.webp',
            'https://res.cloudinary.com/de8zjwcva/image/upload/v1775265152/guia-completa-vue-js-3_rmtxdx.jpg',
            'https://res.cloudinary.com/de8zjwcva/image/upload/v1775265151/futuro-inteligencia-artificial_qxjsz1.jpg',
            'https://res.cloudinary.com/de8zjwcva/image/upload/v1775265158/test_yedy26.jpg',
        ];

        foreach ($images as $url) {
            Media::create([
                'url' => $url
            ]);
        }
    }
}
