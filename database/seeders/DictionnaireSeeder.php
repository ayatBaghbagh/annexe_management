<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dictionnaire;

class DictionnaireSeeder extends Seeder
{
    public function run()
    {
        $donneesDictionnaire = [
            // Arrondissements
            ['code' => 'س ب', 'signification' => 'سيدي برنوصي', 'type' => 'arrondissement'],
            ['code' => 'س م', 'signification' => 'سيدي مومن', 'type' => 'arrondissement'],
            
            // Districts de Sidi Bernoussi
            ['code' => 'سيدي برنوصي د', 'signification' => 'سيدي برنوصي', 'type' => 'district'],
            ['code' => 'ح ص', 'signification' => 'الحي الصناعي', 'type' => 'district'],
            
            // Districts de Sidi Moumen
            ['code' => 'سيدي مومن د', 'signification' => 'سيدي مومن', 'type' => 'district'],
            ['code' => 'م ح', 'signification' => 'المحطة', 'type' => 'district'],
            ['code' => 'أ ل د', 'signification' => 'أهل لوغلام', 'type' => 'district'],
            ['code' => 'أ ز د', 'signification' => 'الأزهر', 'type' => 'district'],
            
            // Annexes de Sidi Bernoussi - Centre
            ['code' => 'س ب أ', 'signification' => 'سيدي برنوصي', 'type' => 'annexe'],
            ['code' => 'ح ط', 'signification' => 'حي طريق', 'type' => 'annexe'],
            ['code' => 'ق س', 'signification' => 'حي قدس', 'type' => 'annexe'],
            ['code' => 'م ن', 'signification' => 'حي المنزه', 'type' => 'annexe'],
            
            // Annexes de Sidi Bernoussi - Industriel
            ['code' => 'ش ف', 'signification' => 'حي الشفشاوني', 'type' => 'annexe'],
            ['code' => 'س ح', 'signification' => 'حي لاعادة', 'type' => 'annexe'],
            
            // Annexes de Sidi Moumen - Centre
            ['code' => 'ح و', 'signification' => 'حي الولاء', 'type' => 'annexe'],
            ['code' => 'أ ب', 'signification' => 'حي أبير', 'type' => 'annexe'],
            ['code' => 'ب س', 'signification' => 'حي بيوسيت', 'type' => 'annexe'],
            ['code' => 'ق ر', 'signification' => 'القرية', 'type' => 'annexe'],
            
            // Annexes de Sidi Moumen - Mahata
            ['code' => 'ج ه', 'signification' => 'حي الجوهرة', 'type' => 'annexe'],
            ['code' => 'أ م ن', 'signification' => 'حي الأمان', 'type' => 'annexe'],
            ['code' => 'ح د', 'signification' => 'حي الحديقة', 'type' => 'annexe'],
            ['code' => 'ب ي ض', 'signification' => 'حي البيضاء', 'type' => 'annexe'],
            
            // Annexes de Sidi Moumen - Ahl Loughlam
            ['code' => 'ا ن', 'signification' => 'حي اناسي', 'type' => 'annexe'],
            ['code' => 'س 1', 'signification' => 'حي السلام 1', 'type' => 'annexe'],
            ['code' => 'س 2', 'signification' => 'حي السلام 2', 'type' => 'annexe'],
            ['code' => 'أ ل أ', 'signification' => 'حي أهل لوغلام', 'type' => 'annexe'],
            
            // Annexes de Sidi Moumen - Azhar
            ['code' => 'أ ز أ', 'signification' => 'حي الأزهر', 'type' => 'annexe'],
            ['code' => 'م د', 'signification' => 'حي مدينتي', 'type' => 'annexe'],
            
            // Abréviations générales
            ['code' => 'ب', 'signification' => 'بلوك', 'type' => 'block'],
            ['code' => 'ر', 'signification' => 'رقم', 'type' => 'numero'],
            ['code' => 'ز', 'signification' => 'زنقة', 'type' => 'rue'],
        ];

        // Vider la table d'abord pour éviter les doublons
        Dictionnaire::truncate();

        foreach ($donneesDictionnaire as $donnee) {
            Dictionnaire::create($donnee);
        }
        
        $this->command->info('DictionnaireSeeder exécuté avec succès!');
    }
}