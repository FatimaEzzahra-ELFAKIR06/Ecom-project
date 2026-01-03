<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\categories;
use Faker\Factory as Faker;

class kilo extends Seeder
{
    /**
     * Run the database seeds.
     */
  public function run(){
    $faker =Faker::create();

    for ($i=0; $i<10;$i++) {
        categories::create([
            'name'        => $faker->name(),
            'description' => $faker->text(200),
        ]);
    }
}

}
