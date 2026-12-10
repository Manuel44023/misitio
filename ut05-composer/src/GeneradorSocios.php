<?php
declare(strict_types=1);

namespace Biblioteca;

use Faker\Factory;

class GeneradorSocios
{
    /**
     * Genera una lista de socios falsos.
     *
     * @return array<int, array{nombre: string, email: string, curso: string}>
     */
    public function generar(int $cantidad): array
    {
        $faker = Factory::create('es_ES');   // datos en castellano
        $socios = [];
        for ($i = 0; $i < $cantidad; $i++) {
            $socios[] = [
                'nombre' => $faker->name(),
                'email'  => $faker->unique()->safeEmail(),
                'curso'  => $faker->randomElement(['1.º DAW', '2.º DAW', '1.º SMR']),
            ];
        }
        return $socios;
    }
}
