<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dev;

class DevsController extends Controller
{

    public function dashboard(){

        $user = auth()->user();
        $devs = $user->devs()->paginate(8);

        return view('/devs/dashboard-devs' , ['devs' => $devs]);
    }

    public function create(){
        return view('devs/create');
    }

    public function store(Request $request){
 
        $dev = new Dev;

        $dev->name = $request->name;
        $dev->email = $request->email;
        $dev->seniority = $request->seniority;
        $dev->skills = $request->skills;

        $user = auth()->user();
        $dev->user_id = $user->id;

        $dev->save();

        return redirect('/')->with('msg', 'Desenvolvedor cadastrado com sucesso!');

    }

    public function destroy($id){

        Dev::findOrFail($id)->delete();

        return redirect('devs/dashboard-devs')->with('msg', 'Desenvolvedor excluido com sucesso.');
    }

    public function edit($id){
        
        $dev = Dev::findOrFail($id);

        return view('devs/edit', ['dev' => $dev]);
    }
    public function update(Request $request){

        Dev::findOrFail($request->id)->update($request->all());


        return redirect('devs/dashboard-devs')->with('msg', 'Desenvolvedor editado com sucesso.');
    }
}
