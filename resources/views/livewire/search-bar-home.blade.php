<div id="search-geral">
    <div id="search-container" class="col-md-12">
        <h2 id="titulo-busca">Busque um artigo</h2>
        <form>
            <input wire:model.live="search" type="text" id="search" name="search" class="form-control" placeholder="Buscar">
        </form>
    </div>

    <div id="articles-container" class="col-md-12">
        @if($search)
            <h2>Buscando por: {{$search}}</h2>
        @else
            <h1>Artigos</h1>
            <p class="subtitle">Veja os artigos cadastrados</p>
        @endif
        
        <div id="cards-container" class="row">
            @foreach($articles as $article)
            <div class="card col-md-3">
                <img src="img/articles/{{$article->image}}" alt="Card-image">
                <div class="card-body">
                    <p class="card-date">{{ $article->created_at->timezone('America/Sao_Paulo')->format('d/m/Y H:i') }}</p>
                    <p class="card-title">{{$article->title}}</p>
                    <p class="card-devs">
                        @foreach($article->devs as $dev)
                        {{$dev->name}}{{ !$loop->last ? ', ' : '' }}
                        @endforeach
                    </p>
                    <a href="/articles/{{$article->slug}}" class="btn btn-primary">Saber mais...</a>
                </div>
            </div>
            @endforeach
        </div>

        @if(count($articles) == 0 && $search)
            <p>Não foi possível encontrar nenhum artigo com {{$search}}. <a href="/">Ver todos.</a></p>
        @elseif(count($articles) == 0)
            <p>Não há eventos disponíveis.</p>
        @endif

    </div>
</div>