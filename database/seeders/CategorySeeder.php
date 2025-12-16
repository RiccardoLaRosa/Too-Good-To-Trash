<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'title'=>'Immobiliare',
        ]);
        Category::create([
            'title'=>'Veicoli',
        ]);
        Category::create([
            'title'=>'Lavoro e Servizi',
        ]);
        Category::create([
            'title'=>'Elettronica',
        ]);
        Category::create([
            'title'=>'Casa e Giardino',
        ]);
        Category::create([
            'title'=>'Arredamento',
        ]);
        Category::create([
            'title'=>'Moda e Accessori',
        ]);
        Category::create([
            'title'=>'Sport e Tempo Libero',
        ]);
        Category::create([
            'title'=>'Animali',
        ]);
        Category::create([
            'title'=>'Varie',
        ]);

    }
}
