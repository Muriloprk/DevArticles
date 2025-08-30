@extends('layouts.main')

@section('title', 'Editando: ' . $dev->name)

@section('content')

<div id="dev-create-container" class="col-md-6 offset-md-3">
    <h1>Editando o desenvolvedor: {{$dev->name}}</h1>
    <form action="/devs/update/{{$dev->id}}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">Desenvolvedor:</label>
            <input type="text"class ="form-control" id="name" name="name" placeholder="Nome do desenvolvedor" value="{{$dev->name}}">
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="text"class ="form-control" id="email" name="email" placeholder="Email do desenvolvedor" value="{{$dev->email}}">
        </div>

        <div class="form-group">
            <label for="seniority">Qual a senioridade do desenvolvedor?</label>
            <select name="seniority" id="seniority" class="form-control">
                <option value="jr" {{ $dev->seniority == 'jr' ? 'selected' : '' }}>Junior</option>
                <option value="pl" {{ $dev->seniority == 'pl' ? 'selected' : '' }}>Pleno</option>
                <option value="sr" {{ $dev->seniority == 'sr' ? 'selected' : '' }}>Sênior</option>
            </select>
        </div>

        <div class="form-group">
            <label for="skills">Skills:</label>
            <textarea name="skills" id="skills" placeholder="Skills do desenvolvedor" class="form-control">{{$dev->skills}}</textarea>
        </div>


        <div class="form-group">
            <input type="submit" class="btn btn-primary" value="Editar Desenvolvedor">
        </div>
    </form>
</div>

@endsection