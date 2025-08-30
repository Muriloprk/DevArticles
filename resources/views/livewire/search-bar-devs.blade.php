<div id="search-geral-devs">
    <div class="col-md-10 offset-md-1 dashboard-title-container">
        <h1>Meus Desenvolvedores</h1>
        <form>
            <input wire:model.live="search" type="text" id="search" name="search" class="form-control" placeholder="Buscar">
        </form>
    </div>
    <div class="col-md-10 offset-md-1 dashboard-devs-container">
        @if(count($devs) > 0)
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Email</th>
                    <th scope="col">Senioridade</th>
                    <th scope="col">Skills</th>
                    <th scope="col">Artigos</th>
                    <th scope="col">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($devs as $dev)
                    <tr>
                        <td scope="row">{{$loop->index + 1}}</td>
                        <td>{{$dev->name}}</a></td>
                        <td>{{$dev->email}}</td>
                        <td>{{$dev->seniority}}</td>
                        <td>{{$dev->skills}}</td>
                        <td>{{count($dev->articles)}}</td>
                        <td><a href="/devs/edit/{{$dev->id}}" class="btn btn-info edit-btn"><ion-icon name="create-outline"></ion-icon>Editar</a>
                            <form class="form-dashboard-dev" action="/devs/{{$dev->id}}" method="POST">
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
            {{ $devs->links('pagination::bootstrap-5') }}
        </div>
        @else
        <p>Você não possui desenvolvedores cadastrados, <a href="/devs/create">cadastrar desenvolvedor.</a></p>
        @endif
    </div>
</div>