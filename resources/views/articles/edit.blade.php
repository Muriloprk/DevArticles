@extends('layouts.main')

@section('title', 'Editando: ' . $article->title)

@section('content')

<div id="articles-create-container" class="col-md-6 offset-md-3">
    <h1>Editando o artigo: {{$article->title}}</h1>
    <form action="/articles/update/{{$article->id}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group"> 
            <label for="image">Insira uma imagem:</label>
            <input type="file" id="image" name="image" class="from-control-file">]
            <img src="/img/articles/{{$article->image}}" alt="{{$article->title}}" class="img-preview">
        </div>
        
        <div class="form-group">
            <label for="title">Título:</label>
            <input type="text"class ="form-control" id="title" name="title" placeholder="Título do artigo" value="{{$article->title}}">
        </div>

        <div class="form-group">
            <label for="slug">Slug:</label>
            <input type="text"class ="form-control" id="slug" name="slug" placeholder="Slug do artigo:" value="{{$article->slug}}">
        </div>

        <div class="form-group">
            <label for="content">Conteúdo:</label>
            <textarea name="content" id="content" placeholder="Conteúdo do artigo" class="form-control">{{$article->content}}</textarea>
        </div>

        <div class="form-group">
            <label>Desenvolvedores:</label>
            <select class="form-control" name="devs[]" multiple>
                @foreach($devs as $dev)
                    <option value="{{ $dev->id }}" {{ in_array($dev->id, old('devs', $selectedDevs ?? [])) ? 'selected' : '' }}>
                        {{ $dev->name }} ({{ $dev->seniority }})
                    </option>
                @endforeach
            </select>
        </div>
        

        <div class="form-group">
            <input type="submit" class="btn btn-primary" value="Editar artigo">
        </div>
    </form>
</div>
@endsection
