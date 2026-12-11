<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Konsumsi Rapat', 'description' => 'Snack dan minuman rapat rutin pengurus HIMTI'],
            ['name' => 'ATK & Percetakan', 'description' => 'Kertas, spidol, banner, dan fotokopi surat'],
            ['name' => 'Acara & Seminar', 'description' => 'Kebutuhan teknis workshop atau seminar prodi'],
            ['name' => 'Operasional Sekretariat', 'description' => 'Kebersihan, listrik, dan perlengkapan ruang HIMTI'],
        ];

        foreach ($categories as $cat) {
            ExpenseCategory::create($cat);
        }
    }
}
