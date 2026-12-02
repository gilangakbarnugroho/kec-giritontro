<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    protected $model = Department::class;

    public function definition(): array
    {
        static $sequence = 1;
        $units = [
            'Kelurahan Giritontro',
            'Kelurahan Bayemharjo',
            'Desa Jatirejo',
            'Desa Pucanganom',
            'Desa Ngargoharjo',
            'Desa Tlogoharjo',
            'Desa Tlogosari',
        ];
        $index = ($sequence - 1) % count($units);
        $num = $sequence++;

        return [
            'name' => $units[$index].($num > count($units) ? ' '.$num : ''),
            'code' => 'UNIT-'.strtoupper($this->faker->unique()->bothify('??##')).'-'.$num,
            'description' => $this->faker->sentence(),
            'is_active' => true,
        ];
    }
}
