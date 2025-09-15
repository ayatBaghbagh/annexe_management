<?php
// database/seeders/DictionnaireSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dictionnaire;

class DictionnaireSeeder extends Seeder
{
    public function run()
    {
        $donneesDictionnaire = [
            ['code' => 'س م', 'signification' => 'سيدي مومن', 'type' => 'arrondissement'],
            ['code' => 'س م ح', 'signification' => 'سيدي مومن حي', 'type' => 'arrondissement'],
            ['code' => 'ح ق', 'signification' => 'حي القرية', 'type' => 'annexe'],
            ['code' => 'ح الولاء', 'signification' => 'حي الولاء', 'type' => 'annexe'],
            ['code' => 'ب', 'signification' => 'بلوك', 'type' => 'abreviation'],
            ['code' => 'ر', 'signification' => 'رقم', 'type' => 'abreviation'],
            ['code' => 'ز', 'signification' => 'زنقة', 'type' => 'abreviation'],
            ['code' => 'ش', 'signification' => 'شارع', 'type' => 'abreviation'],
            ['code' => 'م', 'signification' => 'مجموعة', 'type' => 'abreviation'],
            ['code' => 'ع', 'signification' => 'عمارة', 'type' => 'abreviation'],
            ['code' => 'ف', 'signification' => 'فصيلة', 'type' => 'abreviation'],
            ['code' => 'ج', 'signification' => 'جزء', 'type' => 'abreviation'],
        ];

        foreach ($donneesDictionnaire as $donnee) {
            Dictionnaire::create($donnee);
        }
    }
}