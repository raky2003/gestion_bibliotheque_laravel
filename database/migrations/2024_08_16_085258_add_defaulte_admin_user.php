<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

     public function up()
     {
         DB::table('users')->insert([
             'name' => 'Admin User',
             'email' => 'admin1@gmail.com',
             'password' => Hash::make('password123'), 
             'role' => 'admin',
             'created_at' => now(),
             'updated_at' => now(),
         ]);
     }

     /**
      * Reverse the migrations.
      *
      * @return void
      */
     public function down()
     {
         DB::table('users')->where('email', 'admin1@gmail.com')->delete();
     }
};
