<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Instrument;

class InstrumentSeeder extends Seeder
{
    public function run()
    {

        $instruments = [
            [
                'name' => 'Yamaha F310 Acoustic Guitar',
                'brand' => 'Yamaha',
                'price' => 1700000,
                'description' => 'Gitar akustik tradisional bergaya Barat yang menawarkan kualitas tinggi khas Yamaha dengan harga terjangkau. Cocok untuk pemula.',
                'image' => 'Guitar.jpg',
                'type' => 'Gitar Akustik'
            ],
            [
                'name' => 'Yamaha PSR-E373 Keyboard',
                'brand' => 'Yamaha',
                'price' => 3200000,
                'description' => 'Keyboard portabel 61-tuts yang dilengkapi dengan tuts sensitif sentuhan, cocok untuk belajar dan pentas.',
                'image' => 'Keyboard.jpeg',
                'type' => 'Keyboard'
            ],
            [
                'name' => 'Yamaha DTX402K Electronic Drum',
                'brand' => 'Yamaha',
                'price' => 6500000,
                'description' => 'Drum elektrik yang menggabungkan keahlian Yamaha dalam membuat drum akustik dengan teknologi digital.',
                'image' => 'Drum.webp',
                'type' => 'Drum Elektrik'
            ],
            [
                'name' => 'Fender Player Stratocaster',
                'brand' => 'Fender',
                'price' => 12500000,
                'description' => 'Gitar elektrik untuk mengeksplorasi melodi, ritme, dan berbagai gaya bermusik.',
                'image' => 'Fender Player Stratocaster.webp',
                'type' => 'Gitar Elektrik'
            ],
            [
                'name' => 'Ibanez GSR200 Bass',
                'brand' => 'Ibanez',
                'price' => 3500000,
                'description' => 'Bass elektrik untuk membangun alur ritme bersama drum dalam permainan band.',
                'image' => 'Ibanez GSR200 Bass.webp',
                'type' => 'Bass Elektrik'
            ],
            [
                'name' => 'Roland FP-10 Digital Piano',
                'brand' => 'Roland',
                'price' => 7800000,
                'description' => 'Piano digital untuk latihan di rumah dan mengembangkan permainan piano.',
                'image' => 'Roland FP-10 Digital Piano.webp',
                'type' => 'Piano Digital'
            ],
            [
                'name' => 'Casio CT-S300 Keyboard',
                'brand' => 'Casio',
                'price' => 2900000,
                'description' => 'Keyboard portabel untuk belajar melodi dan mencoba berbagai aransemen musik.',
                'image' => 'Casio CT-S300 Keyboard.jpeg',
                'type' => 'Keyboard'
            ],
            [
                'name' => 'Pearl Roadshow Drum Set',
                'brand' => 'Pearl',
                'price' => 8500000,
                'description' => 'Set drum akustik untuk latihan ritme dan mengiringi penampilan band.',
                'image' => 'Pearl Roadshow Drum Set.jpeg',
                'type' => 'Drum Akustik'
            ],
            [
                'name' => 'Cort AD810 Acoustic Guitar',
                'brand' => 'Cort',
                'price' => 1600000,
                'description' => 'Gitar akustik untuk latihan harian, mengiringi vokal, dan bermain bersama teman.',
                'image' => 'Cort AD810 Acoustic Guitar.jpeg',
                'type' => 'Gitar Akustik'
            ],
            [
                'name' => 'Mahalo MR1 Soprano Ukulele',
                'brand' => 'Mahalo',
                'price' => 450000,
                'description' => 'Ukulele sopran berukuran ringkas untuk memainkan akor dan lagu akustik.',
                'image' => 'Mahalo MR1 Soprano Ukulele.jpeg',
                'type' => 'Ukulele'
            ]
        ];

        foreach ($instruments as $item) {
            Instrument::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}
