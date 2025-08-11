<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyUsers extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $userData = [
            [
                'name'=>'Mas Member',
                'email'=>'member@gmail.com',
                'role'=>'member',
                'password'=>bcrypt(123456)
            ],
            [
                'name'=>'Mas Provider',
                'email'=>'provider@gmail.com',
                'role'=>'provider',
                'password'=>bcrypt(123456)
            ],
            [
                'name'=>'Mas Admin',
                'email'=>'admin@gmail.com',
                'role'=>'admin',
                'password'=>bcrypt(123456)
            ],
        ];

        foreach($userData as $key => $val){
            User::create($val);
        }
    }
}
