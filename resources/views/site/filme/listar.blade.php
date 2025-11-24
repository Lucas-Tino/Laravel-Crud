<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="../css/app.css" media="screen" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../../../css/app.css">
    @vite('resources/css/app.css')
</head>

<!-- adicionando imagem de fundo na página -->
<body class="bg-darkblue" style="background-image: url('{{ asset('storage/moviebg.jpg') }}'); background-size: cover; background-repeat: no-repeat; background-attachment: fixed; backdrop-filter: blur(5px);">
    <div class="bg-brightblue w-100">
        <nav class="navbar navbar-expand-lg navbar-dark nav-bg align-items-center">
            <div class="container">
                <a class="navbar-brand my-auto text-warning" href="{{ route('site.filme') }}">ListaFilmes</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item my-auto"><a class="nav-link link-warning" href="{{ route('site.filme') }}">Início</a></li>
                    <li class="nav-item my-auto"><a class="nav-link link-warning" href="{{ route('site.filme.adicionar') }}">Adicionar</a></li>
                    <li class="nav-item my-auto"><a class="nav-link link-warning" href="{{ route('site.filme.listar') }}">Lista</a></li>
                </ul>

                <!-- barra de pesquisa -->
                <form class="d-flex ms-auto me-3 align-items-center my-auto" action="{{ route('site.filme.listar') }}" method="post">
                    @csrf
                    <input class="form-control form-control-sm me-2 dark" type="search" name="nome" placeholder="Pesquisar..." aria-label="Pesquisar">
                    <button class="btn btn-sm btn-brand btn-outline-warning" type="submit">Buscar</button>
                </form>

                <!-- verifica se o usuário está logado e mostra o botão apropriado -->
                <ul class="navbar-nav align-items-center">
                    @if(session('email'))
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle link-warning" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ session('nome') }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="{{ route('site.sair') }}">Sair</a></li>
                        </ul>
                    </li>
                    @else
                    <li class="nav-item"><a class="nav-link link-warning" href="{{ route('site.login') }}">Login</a></li>
                    @endif
                </ul>
                </div>
            </div>
        </nav>
    </div>

    <div class="container bg-brightblue rounded mt-4 p-4 text-warning">
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <h1 class="mb-0">Lista de Filmes</h1>
        </div>

        <div class="table-responsive rounded p-2 text-warning">
            <table class="table table-striped table-bordered border-warning text-warning mb-0">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Ano</th>
                        <th>Gênero</th>
                        <th>Diretor</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <!-- loop foreach para listar todos os filmes ou aqueles que correspondem à busca, em caso de pesquisa -->
                    @foreach ($filmes as $filme)
                        <tr>
                            <!-- exibição dos dados do filme -->
                            <td class="text-white">{{ $filme->nome }}</td>
                            <td class="text-white">{{ $filme->ano }}</td>
                            <td class="text-white">{{ $filme->genero }}</td>
                            <td class="text-white">{{ $filme->diretor }}</td>
                            <td class="text-warning"><a class="link-danger" href="{{ route('site.filme.excluir', $filme->id) }}">Excluir</a></td>
                            <td class="text-warning"><a class="link-warning" href="{{ route('site.filme.editar', $filme->id) }}">Editar</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <!-- paginação dos filmes para grandes quantidades -->
                {{ $filmes->appends($request)->links() }}
            </div>
            <div class="small text-warning">
                <!-- concatenação para exibir informações sobre a quantidade de filmes -->
                Exibindo {{ $filmes->count() }} filmes de {{ $filmes->total() }} (de {{ $filmes->firstItem() }} a {{ $filmes->lastItem() }})
            </div>
        </div>
    </div>
</body>
</html>