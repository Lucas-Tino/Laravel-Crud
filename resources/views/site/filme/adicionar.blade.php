<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="../css/app.css" media="screen" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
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
    <div class="container bg-brightblue rounded position-relative mt-4 p-4 text-warning">
        <div class="rounded px-5 text-dark">
            <h1 class="card-title mb-4 text-warning text-center">
                <!-- verifica se a requisição é e edição ou cadastro e filme e exibe o texto certo -->
                @if (Request::is('site/filme/editar/*'))
                    Atualizar
                @else
                    Cadastrar
                @endif
            </h1>
            <div class="mb-2 text-success">{{ $msg ?? '' }}</div>

            <form method="post" action="{{ route('site.filme.adicionar') }}">
                <input type="hidden" name="id" value="{{ $filme->id ?? '' }}">
                @csrf
                <div class="mb-3">
                    <input type="text" name="nome" value="{{ $filme->nome ?? old('nome') }}" placeholder="Nome" class="form-control">
                    <!-- verificação e erros -->
                    <div class="text-danger small">{{ $errors->has('nome') ? $errors->first('nome') : '' }}</div>
                </div>

                <div class="mb-3">
                    <input type="number" name="ano" value="{{ $filme->ano ?? old('ano') }}" placeholder="Ano" class="form-control">
                    <div class="text-danger small">{{ $errors->has('ano') ? $errors->first('ano') : '' }}</div>
                </div>

                <div class="mb-3">
                    <input type="text" name="genero" value="{{ $filme->genero ?? old('genero') }}" placeholder="Gênero" class="form-control">
                    <div class="text-danger small">{{ $errors->has('genero') ? $errors->first('genero') : '' }}</div>
                </div>

                <div class="mb-3">
                    <input type="text" name="diretor" value="{{ $filme->diretor ?? old('diretor') }}" placeholder="Diretor" class="form-control">
                    <div class="text-danger small">{{ $errors->has('diretor') ? $errors->first('diretor') : '' }}</div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-lg btn-brand btn-warning w-100">
                        <!-- verifica se a requisição é e edição ou cadastro e filme e exibe o texto certo novamente -->
                        @if (Request::is('site/filme/editar/*'))
                            Atualizar
                        @else
                            Cadastrar
                        @endif
                    </button>
                </div>
            </form>
        </div>
    </div>