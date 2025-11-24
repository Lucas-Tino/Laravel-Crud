<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Filme;

class FilmeController extends Controller
{
    public function index() {
        return view('site.filme.index');
    }

    public function listar(Request $request) {

        // busca os filmes e salva em variáveis. Caso hajam parâmetros, busca apenas com base nestes parâmetros
        $filmes = Filme::where('nome', 'like', '%'.$request->input('nome').'%')
        ->where('ano', 'like', '%'.$request->input('ano').'%')
        ->where('genero', 'like', '%'.$request->input('genero').'%')
        ->where('diretor', 'like', '%'.$request->input('diretor').'%')
        // limita os resultados a 5 por página
        ->paginate(5);

        // retorna a view da página de lista
        return view('site.filme.listar', ['filmes' => $filmes, 'request' => $request->all()]);
    }

    public function adicionar(Request $request) {

        $msg = '';

        // cadastro de filmes caso não haja um id
        if($request->input('_token') != '' && $request->input('id') == '') {
            // definição de requisitos para os campos
            $regras = [
                'nome' => 'required|min:3|max:80',
                'ano' => 'required',
                'genero' => 'required|min:3|max:50',
                'diretor' => 'required|min:3|max:80'
            ];

            // definição de mensagens de erro caso os dados não cumpram os requisitos
            $feedback = [
                'required' => 'O campo :attribute deve ser preenchido',
                'nome.min' => 'O campo nome deve ter no mínimo 3 caracteres',
                'nome.max' => 'O campo nome deve ter no máximo 80 caracteres',
                'genero.min' => 'O campo gênero deve ter no mínimo 3 caracteres',
                'genero.max' => 'O campo gênero deve ter no máximo 50 caracteres',
                'diretor.min' => 'O campo diretor deve ter no mínimo 3 caracteres',
                'diretor.max' => 'O campo diretor deve ter no máximo 80 caracteres',
            ];

            // validação
            $request->validate($regras, $feedback);

            $filme = new Filme();
            $filme->create($request->all());

            // confirmação do cadastro
            $msg = 'Cadastro realizado com sucesso';
        }

        // edição de um filme caso haja um id
        if($request->input('_token') != '' && $request->input('id') != '') {
            // busca por id e atualização dos dados
            $filme = Filme::find($request->input('id'));
            $update = $filme->update($request->all());

            // verificação se funcionou para exibir mensagem de cofirmação ou erro
            if($update) {
                $msg = 'Atualização realizada com sucesso';
            } else {
                $msg = 'Erro ao tentar atualizar o registro';
            }

            // redireciona para a página de edição com a mensagem e o id
            return redirect()->route('site.filme.editar', ['id' => $request->input('id'), 'msg' => $msg]);
        }

        // redireciona para a página de cadastro
        return view('site.filme.adicionar', ['msg' => $msg]);
    }

    public function editar($id, $msg = '') {
        $filme = Filme::find($id);

        return view('site.filme.adicionar', ['filme' => $filme, 'msg' => $msg]);
    }

    public function excluir($id) {
        // busca o filme por id e exclui
        $filme = Filme::find($id);
        $delete = $filme->delete();

        // verificação se funcionou para exibir mensagem de cofirmação ou erro
        if($delete) {
            return redirect()->route('site.filme.listar')->with('msg', 'Registro excluído com sucesso');
        } else {
            return redirect()->route('site.filme.listar')->with('msg', 'Erro ao tentar excluir o registro');
        }
    }
}