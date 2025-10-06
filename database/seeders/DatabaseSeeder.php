<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder {
    public function run(){
        DB::table('roles')->insert([['name'=>'admin'],['name'=>'editor'],['name'=>'user']]);

        DB::table('users')->insert([
            ['name'=>'Admin','email'=>'admin@example.com','password'=>bcrypt('password'),'role_id'=>1],
            ['name'=>'Editor','email'=>'editor@example.com','password'=>bcrypt('password'),'role_id'=>2]
        ]);

        $categories = ['Electrónica','Ropa','Hogar','Juguetes','Alimentos'];
        foreach($categories as $c){
            DB::table('categories')->insert(['name'=>$c,'created_at'=>now(),'updated_at'=>now()]);
        }

        for($i=1;$i<=20;$i++){
            DB::table('products')->insert([
                'name'=>"Producto $i",
                'description'=>'Descripción del producto '.$i,
                'price'=>rand(100,5000)/100,
                'category_id'=>rand(1,5),
                'stock'=>rand(0,100),
                'created_at'=>now(),
                'updated_at'=>now()
            ]);
        }
    }
}
