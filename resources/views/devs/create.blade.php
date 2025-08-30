@extends('layouts.main')

@section('title', 'Cadastrar desenvolvedores')

@section('content')

<div id="dev-create-container" class="col-md-6 offset-md-3">
    <h1>Cadastre seu desenvolvedor</h1>
    <form action="/devs" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Desenvolvedor:</label>
            <input type="text"class ="form-control" id="name" name="name" placeholder="Nome do desenvolvedor">
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="text"class ="form-control" id="email" name="email" placeholder="Email do desenvolvedor">
        </div>

        <div class="form-group">
            <label for="seniority">Qual a senioridade do desenvolvedor?</label>
            <select name="seniority" id="seniority" class="form-control">
                <option value="jr">Junior</option>
                <option value="pl">Pleno</option>
                <option value="sr">Sênior</option>
            </select>
        </div>

        <div class="form-group">
            <label for="skills">Skills:</label>
            <textarea name="skills" id="skills" placeholder="Skills do desenvolvedor" class="form-control"></textarea>
        </div>


        <div class="form-group">
            <input type="submit" class="btn btn-primary" value="Cadastrar Desenvolvedor">
        </div>
    </form>
</div>
@endsection