<?php

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert(
            [
                'name'=>'Niranjan Poudel',
                'email'=>'niranjan60@gmail.com',
                'password'=>bcrypt('Niranjan@123'),
            ]);
    }
}
