<?php

namespace App\Http\Controllers;

use App\Models\Chamado; // Importa o Model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Importa o Storage para gerenciar arquivos

class ChamadoController extends Controller
{
    /**
     * READ: Lógica da PÁGINA INICIAL (Ver todos os chamados)
     *
     * Busca todos os chamados no banco e os envia para a view 'index'.
     */
    public function index()
    {
        // Busca todos os chamados do banco de dados, em ordem de criação (mais novos primeiro)
        $chamados = Chamado::orderBy('created_at', 'desc')->get();

        // Carrega a view 'index.blade.php' e envia a variável $chamados para ela
        return view('index', ['chamados' => $chamados]);
    }

    /**
     * CREATE (Form): Lógica para MOSTRAR O FORMULÁRIO de criação
     *
     * Apenas carrega a view 'create.blade.php'.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * CREATE (Save): Lógica para SALVAR o novo chamado no banco
     *
     * Valida os dados e salva o novo chamado (e o anexo, se houver).
     */
    public function store(Request $request)
    {
        // 1. Validação dos campos
        $request->validate([
            'resolucao' => 'required_if:status,Fechado|nullable|string',
            'numero_os' => 'nullable|string|max:255',
            'nome_solicitante' => 'required|string|max:255',
            'descricao' => 'required|string',
            'status' => 'required|string',
            'anexo' => 'nullable|image|max:2048' // anexo opcional, deve ser imagem, max 2MB
        ]);

        $caminhoAnexo = null;

        // 2. Lógica de Upload da Imagem (se existir)
        if ($request->hasFile('anexo')) {
            // Salva o arquivo na pasta 'public/anexos'
            $caminhoAnexo = $request->file('anexo')->store('anexos', 'public');
        }

        // 3. Salvar no Banco de Dados
        Chamado::create([
            'resolucao' => $request->status == 'Fechado' ? $request->resolucao : null,
            'numero_os' => $request->numero_os,
            'nome_solicitante' => $request->nome_solicitante,
            'descricao' => $request->descricao,
            'status' => $request->status,
            'anexo_path' => $caminhoAnexo,
        ]);

        // 4. Redirecionar de volta para a página inicial
        return redirect()->route('chamados.index');
    }

    /**
     * UPDATE (Form): Lógica para MOSTRAR A PÁGINA DE EDIÇÃO
     *
     * O Laravel injeta o $chamado automaticamente (Route Model Binding).
     */
    public function edit(Chamado $chamado)
    {
        // Apenas carrega a view 'edit.blade.php' e passa o chamado para ela
        return view('edit', ['chamado' => $chamado]);
    }

    /**
     * UPDATE (Save): Lógica para SALVAR A ATUALIZAÇÃO no banco
     *
     * Valida os dados, atualiza o chamado e gerencia a troca de anexos.
     */
    public function update(Request $request, Chamado $chamado)
    {
        // 1. Validação
        $request->validate([
            'numero_os' => 'nullable|string|max:255',
            'nome_solicitante' => 'required|string|max:255',
            'descricao' => 'required|string',
            'status' => 'required|string',
            'anexo' => 'nullable|image|max:2048',
            'resolucao' => 'required_if:status,Fechado|nullable|string'
        ]);

        $caminhoAnexo = $chamado->anexo_path; // Mantém o caminho antigo por padrão

        // 2. Lógica de Upload (se um NOVO anexo foi enviado)
        if ($request->hasFile('anexo')) {
            
            // 2a. Deleta o anexo antigo, se ele existir
            if ($chamado->anexo_path) {
                Storage::disk('public')->delete($chamado->anexo_path);
            }

            // 2b. Salva o novo anexo
            $caminhoAnexo = $request->file('anexo')->store('anexos', 'public');
        }

        // 3. Atualizar o chamado no Banco de Dados
        $chamado->update([
            'numero_os' => $request->numero_os,
            'nome_solicitante' => $request->nome_solicitante,
            'descricao' => $request->descricao,
            'status' => $request->status,
            'anexo_path' => $caminhoAnexo, 
            'resolucao' => $request->status == 'Fechado' ? $request->resolucao : null
        ]);

        // 4. Redirecionar de volta para a página inicial
        return redirect()->route('chamados.index');
    }

    /**
     * DELETE: Lógica para EXCLUIR O CHAMADO do banco
     *
     * Deleta o anexo (se existir) e depois o registro do chamado.
     */
    public function destroy(Chamado $chamado)
    {
        // 1. Deleta o anexo, se ele existir
        if ($chamado->anexo_path) {
            Storage::disk('public')->delete($chamado->anexo_path);
        }

        // 2. Deleta o chamado do banco de dados
        $chamado->delete();

        // 3. Redirecionar de volta para a página inicial
        return redirect()->route('chamados.index');
    }
}