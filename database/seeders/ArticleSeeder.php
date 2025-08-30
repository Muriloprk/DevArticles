<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
 
use App\Models\User;
use App\Models\Article;
use App\Models\Dev;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        foreach($users as $user){

            $articles = Article::factory(2)->create(['user_id' => $user->id]);
            
            foreach ($articles as $article){
                $devIds = $user->devs()->pluck('id');

                if($devIds->isNotEmpty()){
                    $article->devs()->attach($devIds->random(rand(1, min(3, $devIds->count())))->toArray());
                }
            }
        }
        
    }
}
 