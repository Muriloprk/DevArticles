@extends('layouts.main')

@section('title', $article->title)

@section('content')

<div class="col-md-10 offset-md-1 article-container">
    <div class="row">
        <div id="image-container" class="col-md-6">
            <img src="/img/articles/{{$article->image}}" alt="{{$article->title}}" class="image-fluid">
        </div>
        <div id="info-container" class="col-md-6">
            <h1>{{$article->title}}</h1>
            <p class="article-slug"><ion-icon name="finger-print-outline"></ion-icon> {{$article->slug}}</p>
            <p class="articles-devs"><ion-icon name="people-outline"></ion-icon>
            @foreach($article->devs as $dev)
                {{ $dev->name }}{{ !$loop->last ? ', ' : '' }}
            @endforeach
            </p>
        </div>
        <div class="col-md-12" id="content-container">
            <p class="article-content">{{$article->content}}</p>
        </div>
    </div>
</div>

@endsection