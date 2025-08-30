@extends('layouts.main')

@section('title', 'Cadatrar Artigos')

@section('content')

<div id="articles-create-container" class="col-md-6 offset-md-3">
    <h1>Cadastre seu artigo</h1>
    <form action="/articles" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group"> 
            <label for="image">Insira uma imagem:</label>
            <input type="file" id="image" name="image" class="from-control-file">
        </div>
        
        <div class="form-group">
            <label for="title">Título:</label>
            <input type="text"class ="form-control" id="title" name="title" placeholder="Título do artigo">
        </div>

        <div class="form-group">
            <label for="slug">Slug:</label>
            <input type="text"class ="form-control" id="slug" name="slug" placeholder="Slug do artigo:">
        </div>

        <div class="form-group">
            <label for="content">Conteúdo:</label>
            <textarea name="content" id="content" placeholder="Conteúdo do artigo" class="form-control"></textarea>
        </div>

        <div class="form-group">
            <label>Desenvolvedores:</label>
            <select class="form-control" name="devs[]" multiple>
                @foreach($devs as $dev)
                    <option value="{{ $dev->id }}">{{ $dev->name }} ({{ $dev->seniority }})</option>
                @endforeach
            </select>
        </div>
        

        <div class="form-group">
            <input type="submit" class="btn btn-primary" value="Criar artigo">
        </div>
    </form>
</div>
@endsection
