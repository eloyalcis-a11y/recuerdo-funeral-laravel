<?php

namespace Database\Seeders;

use App\Models\Memorial;
use Illuminate\Database\Seeder;

class MemorialSeeder extends Seeder
{
    public function run(): void
    {
        if (Memorial::query()->exists()) {
            return;
        }

        $memorial = Memorial::create([
            'slug' => 'alejandro-morales',
            'brand_name' => 'Recuerdo Eterno',
            'funeral_home_name' => 'Memorial San Ángel',
            'full_name' => 'Alejandro Morales Mendoza',
            'short_name' => 'Alejandro',
            'birth_year' => '1958',
            'birth_place' => 'Guadalajara',
            'birth_date' => '14/05/1958',
            'death_year' => '2026',
            'death_place' => 'Zapopan',
            'death_date' => '16/12/2026',
            'age_text' => '68 años',
            'service_title' => 'Capilla "Santa Sofía"',
            'service_city' => 'Zapopan',
            'service_date' => '18/12/2026',
            'service_time' => '04:00 PM',
            'disposition_type' => 'Cremación',
            'disposition_place' => 'Crematorio Jardines del Valle',
            'disposition_date' => '18/12/2026',
            'short_url_label' => '',
            'visits' => 24,
            'is_default' => true,
        ]);

        $memorial->photos()->createMany([
            [
                'url' => '/assets/samples/recuerdo-1.svg',
                'author_name' => 'Sofía Morales',
                'relationship' => 'Hija',
                'caption' => 'Siempre con una sonrisa y un buen consejo.',
                'is_visible' => true,
            ],
            [
                'url' => '/assets/samples/recuerdo-2.svg',
                'author_name' => 'Familia Morales',
                'relationship' => 'Familia',
                'caption' => 'Momentos inolvidables en cada reunión.',
                'is_visible' => true,
            ],
            [
                'url' => '/assets/samples/recuerdo-3.svg',
                'author_name' => 'Carlos Vega',
                'relationship' => 'Amigo',
                'caption' => 'Tu amistad será un tesoro para siempre.',
                'is_visible' => true,
            ],
        ]);

        $memorial->condolences()->createMany([
            [
                'author_name' => 'Sofía Morales',
                'relationship' => 'Hija',
                'message' => 'Papá, gracias por enseñarnos a vivir con alegría, honestidad y tanto cariño. Cada historia que nos contaste y cada abrazo se quedan guardados en nuestro corazón para siempre.',
                'is_visible' => true,
            ],
            [
                'author_name' => 'Carlos Vega',
                'relationship' => 'Amigo',
                'message' => 'Siempre recordaré tu nobleza, tu sentido del humor y la calidez con la que recibías a todos. Descansa en paz, querido amigo.',
                'is_visible' => true,
            ],
            [
                'author_name' => 'Elena Mendoza',
                'relationship' => 'Hermana',
                'message' => 'Que Dios te reciba con los brazos abiertos. Tu recuerdo permanecerá vivo en el corazón de toda nuestra familia.',
                'is_visible' => true,
            ],
        ]);
    }
}
