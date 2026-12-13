<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Equipo;
use App\Models\Partido;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User']
        );

        $equipos = [
            ['Nombre' => 'UD Almería', 'Logo' => 'img/Almeria.png', 'Presupuesto' => 68100000, 'Entrenador' => 'Rubi'],
            ['Nombre' => 'Athletic Club', 'Logo' => 'img/AthleticBilbao.svg', 'Presupuesto' => 237650000, 'Entrenador' => 'Ernesto Valverde'],
            ['Nombre' => 'Atlético de Madrid', 'Logo' => 'img/AtleticoMadrid.svg', 'Presupuesto' => 646900000, 'Entrenador' => 'Diego Simeone'],
            ['Nombre' => 'FC Barcelona', 'Logo' => 'img/Barcelona.svg', 'Presupuesto' => 1190000000, 'Entrenador' => 'Hansi Flick'],
            ['Nombre' => 'Real Betis', 'Logo' => 'img/Betis.svg', 'Presupuesto' => 253050000, 'Entrenador' => 'Manuel Pellegrini'],
            ['Nombre' => 'RC Celta de Vigo', 'Logo' => 'img/Celta.svg', 'Presupuesto' => 207600000, 'Entrenador' => 'Claudio Giráldez'],
            ['Nombre' => 'Cádiz CF', 'Logo' => 'img/Cadiz.png', 'Presupuesto' => 27250000, 'Entrenador' => 'Paco López'],
            ['Nombre' => 'Elche CF', 'Logo' => 'img/Elche.png', 'Presupuesto' => 128050000, 'Entrenador' => 'Eder Sarabia'],
            ['Nombre' => 'RCD Espanyol', 'Logo' => 'img/Espanyol.png', 'Presupuesto' => 135150000, 'Entrenador' => 'Manolo González'],
            ['Nombre' => 'Getafe CF', 'Logo' => 'img/Getafe.svg', 'Presupuesto' => 95600000, 'Entrenador' => 'José Bordalás'],
            ['Nombre' => 'Girona FC', 'Logo' => 'img/Girona.png', 'Presupuesto' => 199200000, 'Entrenador' => 'Míchel'],
            ['Nombre' => 'RCD Mallorca', 'Logo' => 'img/Mallorca.svg', 'Presupuesto' => 83200000, 'Entrenador' => 'Jagoba Arrasate'],
            ['Nombre' => 'CA Osasuna', 'Logo' => 'img/Osasuna.svg', 'Presupuesto' => 102700000, 'Entrenador' => 'Alessio Lisci'],
            ['Nombre' => 'Rayo Vallecano', 'Logo' => 'img/RayoVallecano.svg', 'Presupuesto' => 106200000, 'Entrenador' => 'Iñigo Pérez'],
            ['Nombre' => 'Real Madrid', 'Logo' => 'img/RealMadrid.svg', 'Presupuesto' => 1300000000, 'Entrenador' => 'Xabi Alonso'],
            ['Nombre' => 'Real Sociedad', 'Logo' => 'img/RealSociedad.svg', 'Presupuesto' => 299000000, 'Entrenador' => 'Sergio Francisco'],
            ['Nombre' => 'Sevilla FC', 'Logo' => 'img/Sevilla.svg', 'Presupuesto' => 176500000, 'Entrenador' => 'Matías Almeyda'],
            ['Nombre' => 'Real Valladolid', 'Logo' => 'img/Valladolid.png', 'Presupuesto' => 27500000, 'Entrenador' => 'Guillermo Almada'],
            ['Nombre' => 'Valencia CF', 'Logo' => 'img/Valencia.svg', 'Presupuesto' => 147030000, 'Entrenador' => 'Carlos Corberán'],
            ['Nombre' => 'Villarreal CF', 'Logo' => 'img/Villareal.svg', 'Presupuesto' => 375550000, 'Entrenador' => 'Marcelino'],
        ];

        foreach ($equipos as $equipo) {
            Equipo::updateOrCreate(
                ['Nombre' => $equipo['Nombre']],
                [
                    'Logo' => $equipo['Logo'],
                    'Presupuesto' => $equipo['Presupuesto'],
                    'Entrenador' => $equipo['Entrenador'],
                    'Puntos' => 0,
                    'Goles_Favor' => 0,
                    'Goles_Contra' => 0,
                ]
            );
        }

        Partido::query()->delete();

        $teams = Equipo::query()->orderBy('id')->get();
        mt_srand(2026);

    }
}
