<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\User;

class LoginController extends Controller
{
    public function index(Request $request) {
        // verificação de erros relacionados ao login

        $erro = '';

        if($request->get('erro') == 1) {
            $erro = 'Usuário e ou senha não existe';
        }

        if($request->get('erro') == 2) {
            $erro = 'Necessário realizar login para ter acesso a página';
        }

        return view('site.login', ['titulo' => 'Login', 'erro' => $erro]);
    }

    public function autenticar(Request $request) {

        // definição de regras para autenticação
        $regras = [
            'usuario' => 'email',
            'senha' => 'required'
        ];

        // mensagens para exibir caso os dados não sejam preenchidos corretamente
        $feedback = [
            'usuario.email' => 'O campo usuário (e-mail) é obrigatório',
            'senha.required' => 'O campo senha é obrigatório'
        ];

        // validação
        $request->validate($regras, $feedback);

        // recuperação dos dados
        $email = $request->get('usuario');
        $password = $request->get('senha');

        echo "Usuário: $email | Senha: $password";
        echo "<br>";

        // inicialização do usuario
        $user = new User();

        // atribuição de valores ao usuario
        $usuario = $user->where('email', $email)
                    ->where('password', $password)
                    ->get()
                    ->first();

        // caso dê certo, os dados do usuário são salvos na sessão
        if(isset($usuario->name)) {
            $request->session()->put('nome', $usuario->name);
            $request->session()->put('email', $usuario->email);

            return redirect()->route('site.filme');
        } else {
            // se não funcionar, redireciona com um código de erro
            return redirect()->route('site.login', ['erro' => 1]);
        }
    }

    public function sair() {
        $request = request();

        if($request->hasSession()) {
            Log::info('logout - session before', $request->session()->all());

            // Invalida a sessão atual e gera um novo token
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            Log::info('logout - session after', $request->session()->all());
        }

        // redireciona para a página inicial do site
        return redirect()->route('site.filme');
    }
}