<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dev;
use App\Models\Article;

class ArticlesController extends Controller
{ 
    public function index(){
        $articles = Article::all();
        return view('welcome', ['articles' => $articles]);
    }

    public function dashboard(){

        $user = auth()->user();
        $articles = $user->articles()->paginate(8);

        return view('/articles/dashboard-articles' , ['articles' => $articles]);
    }

    public function create(){

        $devs = Dev::all();

        return view('/articles/create', ['devs'=> $devs]);
    }

    public function store(Request $request){

        $article = new Article;

        $article->title = $request->title;
        $article->slug = $request->slug;
        $article->content = $request->content;

        if($request->hasFile('image') && $request->file('image')->isValid()){

            $requestImage = $request->image;
            $extension = $requestImage->extension();
            $imageName = md5($requestImage->getClientOriginalName() . strtotime("now") . "." . $extension);
            $requestImage->move(public_path('img/articles'), $imageName);
            $article->image = $imageName;
        }else{
             $article->image = 'default.jpg';
        }
 
        $user = auth()->user();
        $article->user_id = $user->id;

        $article->save();

        $article->devs()->attach($request->devs);

        return redirect('/')->with('msg', 'Artigo cadastrado com sucesso!');
    }

   public function show($slug){

        $article = Article::where('slug', $slug)->firstOrFail();

        return view('articles/show', ['article' => $article]);

    }

    public function destroy($id){

        Article::findOrFail($id)->delete();

        return redirect('articles/dashboard-articles')->with('msg', 'Artigo excluido com sucesso.');;
    }
     
    public function edit($id){
        
        $article = Article::with('devs')->findOrFail($id);
        $devs = Dev::all();
        $selectedDevs = $article->devs->pluck('id')->toArray();

        return view('articles/edit', ['article' => $article, 'devs'=>$devs, 'selectedDevs'=>$selectedDevs]);
    }
    public function update(Request $request, $id){

        

        $article = Article::findOrFail($id);

        $article->update($request->except('devs', 'image'));

        $article->devs()->sync($request->input('devs', []));

        if($request->hasFile('image') && $request->file('image')->isValid()){

            $requestImage = $request->image;
            $extension = $requestImage->extension();
            $imageName = md5($requestImage->getClientOriginalName() . strtotime("now") . "." . $extension);
            $requestImage->move(public_path('img/articles'), $imageName);
            $article->image = $imageName;
        }

        if(!$article->image){
            $article->image = 'default.jpg';
        }

        $article->save();

        return redirect('articles/dashboard-articles')->with('msg', 'Artigo editado com sucesso.');
    }
}
