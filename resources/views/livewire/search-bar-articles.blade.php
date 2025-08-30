<div id="search-geral-articles">
    <div class="col-md-10 offset-md-1 dashboard-title-container">
        <h1>Meus Artigos</h1>
        <form>
            <input wire:model.live="search" type="text" id="search" name="search" class="form-control" placeholder="Buscar">
        </form>
    </div>
    <div class="col-md-10 offset-md-1 dashboard-articles-container">
        @if(count($articles) > 0)
        <table class="table">
            <thead>
                <tr> 
                    <th scope="col">#</th>
                    <th scope="col">Título</th>
                    <th scope="col">Slug</th>
                    <th scope="col">Desenvolvedores</th>
                    <th scope="col">Ações</th>
                </tr>
            </thead>
            <tbody> 
                @foreach($articles as $article)
                    <tr>
                        <td scope="row">{{$loop->index + 1}}</td>
                        <td>{{$article->title}}</a></td>
                        <td>{{$article->slug}}</td>
                        <td>
                            @foreach($article->devs as $dev)
                                {{ $dev->name }}{{ !$loop->last ? ', ' : '' }}
                            @endforeach
                        </td>
                        <td><a href="/articles/edit/{{$article->id}}" class="btn btn-info edit-btn"><ion-icon name="create-outline"></ion-icon>Editar</a>
                            <form class="form-dashboard-article" action="/articles/{{$article->id}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger delete-btn"><ion-icon name="trash-outline"></ion-icon>Deletar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-container">
            {{ $articles->links('pagination::bootstrap-5') }}
        </div>
        @else
        <p>Você ainda não possui artigos cadastrados, <a href="/articles/create">cadastrar artigos.</a></p>
        @endif
    </div>
</div>