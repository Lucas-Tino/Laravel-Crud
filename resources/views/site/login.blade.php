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

    <div class="container bg-brightblue rounded position-absolute top-50 start-50 translate-middle w-50 text-warning p-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card bg-transparent border-0">
                    <div class="card-body">
                        <h1 class="card-title mb-3 text-warning text-center">Login</h1>

                        <form action="{{ route('site.login') }}" method="post">
                            <!-- token de usuário -->
                            @csrf
                            <div class="mb-3">
                                <input name="usuario" value="{{ old('usuario') }}" type="text" placeholder="Usuário" class="form-control">
                                <!-- verificação de erros -->
                                <div class="text-danger small">{{ $errors->has('usuario') ? $errors->first('usuario') : '' }}</div>
                            </div>

                            <div class="mb-3">
                                <input name="senha" value="{{ old('senha') }}" type="password" placeholder="Senha" class="form-control">
                                <div class="text-danger small">{{ $errors->has('senha') ? $errors->first('senha') : '' }}</div>
                            </div>
                            
                            <button type="submit" class="btn btn-lg btn-brand btn-warning w-100">Acessar</button>
                        </form>

                        <!-- verificação de erros de login -->
                        @if(isset($erro) && $erro != '')
                            <div class="mt-3 text-danger">{{ $erro }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>