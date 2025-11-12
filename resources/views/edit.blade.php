<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Chamado #{{ $chamado->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script>
        (function() {
            function setTheme(theme) {
                document.documentElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem('theme', theme);
            }
            const savedTheme = localStorage.getItem('theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (savedTheme) {
                setTheme(savedTheme);
            } else if (prefersDark) {
                setTheme('dark');
            } else {
                setTheme('light');
            }
        })();
    </script>
    <style>
        #theme-icon-light, #theme-icon-dark { display: none; }
    </style>
</head>
<body class="bg-body-tertiary">
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center">
                <h1 class="mb-0 me-3">Editar Chamado #{{ $chamado->id }}</h1>
                <button class="btn btn-outline-secondary" id="theme-toggle" type="button">
                    <i class="bi bi-sun" id="theme-icon-light"></i>
                    <i class="bi bi-moon-stars-fill" id="theme-icon-dark"></i>
                </button>
            </div>
            <a href="{{ route('chamados.index') }}" class="btn btn-outline-secondary">Voltar</a>
        </div>
        <hr>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('chamados.update', $chamado->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf 
                    @method('PUT') 

                    <div class="mb-3">
                        <label for="nome_solicitante" class="form-label">Nome de quem Abriu:</label>
                        <select class="form-select" id="nome_solicitante" name="nome_solicitante" required>
                            <option value="" disabled>Selecione um nome...</option>
                            @php
                                $valorSelecionado = old('nome_solicitante', $chamado->nome_solicitante);
                            @endphp
                            <option value="Gustavo" {{ $valorSelecionado == 'Gustavo' ? 'selected' : '' }}>Gustavo</option>
                            <option value="Felipe" {{ $valorSelecionado == 'Felipe' ? 'selected' : '' }}>Felipe</option>
                            <option value="Aimê" {{ $valorSelecionado == 'Aimê' ? 'selected' : '' }}>Aimê</option>
                            <option value="Yolanda" {{ $valorSelecionado == 'Yolanda' ? 'selected' : '' }}>Yolanda</option>
                            <option value="Guilherme" {{ $valorSelecionado == 'Guilherme' ? 'selected' : '' }}>Guilherme</option>
                            <option value="Ivilanei" {{ $valorSelecionado == 'Ivilanei' ? 'selected' : '' }}>Ivilanei</option>
                        </select>
                        @error('nome_solicitante')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="numero_os" class="form-label">Número da OS (Opcional):</label>
                        <input type="text" class="form-control" id="numero_os" name="numero_os" 
                               value="{{ old('numero_os', $chamado->numero_os) }}">
                        @error('numero_os')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição:</label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="5" required>{{ old('descricao', $chamado->descricao) }}</textarea>
                        @error('descricao')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="anexo" class="form-label">Anexo de Imagem (Opcional):</label>
                        <input class="form-control" type="file" id="anexo" name="anexo" accept="image/*">
                        @if ($chamado->anexo_path)
                            <div class="form-text mt-2">
                                Anexo atual: 
                                <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#modalAnexoAtual">
                                    Ver Anexo Atual
                                </button>
                                (Para trocar, selecione um novo arquivo.)
                            </div>
                        @endif
                        @error('anexo')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status:</label>
                        <select class="form-select" id="status" name="status">
                            <option value="Aberto" {{ old('status', $chamado->status) == 'Aberto' ? 'selected' : '' }}>Aberto</option>
                            <option value="Em Andamento" {{ old('status', $chamado->status) == 'Em Andamento' ? 'selected' : '' }}>Em Andamento</option>
                            <option value="Fechado" {{ old('status', $chamado->status) == 'Fechado' ? 'selected' : '' }}>Fechado</option>
                        </select>
                        @error('status')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3" id="campo-resolucao" style="display: {{ old('status', $chamado->status) == 'Fechado' ? 'block' : 'none' }};">
                        <label for="resolucao" class="form-label">Resolução:</label>
                        <textarea class="form-control" id="resolucao" name="resolucao" rows="5">{{ old('resolucao', $chamado->resolucao) }}</textarea>
                        @error('resolucao')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-warning w-100">
                        Atualizar Chamado
                    </button>
                </form>
            </div>
        </div>

        @if ($chamado->anexo_path)
            <div class="modal fade" id="modalAnexoAtual" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Anexo Atual - Chamado #{{ $chamado->id }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img src="{{ asset('storage/' . $chamado->anexo_path) }}" class="img-fluid" alt="Anexo do chamado">
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Lógica do Dark Mode
            const themeToggleBtn = document.getElementById('theme-toggle');
            const iconLight = document.getElementById('theme-icon-light');
            const iconDark = document.getElementById('theme-icon-dark');
            function updateIcon() {
                const currentTheme = document.documentElement.getAttribute('data-bs-theme');
                if (currentTheme === 'dark') {
                    iconLight.style.display = 'none';
                    iconDark.style.display = 'inline-block';
                } else {
                    iconLight.style.display = 'inline-block';
                    iconDark.style.display = 'none';
                }
            }
            updateIcon();
            themeToggleBtn.addEventListener('click', function () {
                const currentTheme = document.documentElement.getAttribute('data-bs-theme');
                if (currentTheme === 'dark') {
                    document.documentElement.setAttribute('data-bs-theme', 'light');
                    localStorage.setItem('theme', 'light');
                } else {
                    document.documentElement.setAttribute('data-bs-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                }
                updateIcon();
            });

            // *** LÓGICA: Mostrar/Esconder Resolução ***
            const statusSelect = document.getElementById('status');
            const resolucaoCampo = document.getElementById('campo-resolucao');
            const resolucaoTextarea = document.getElementById('resolucao');

            statusSelect.addEventListener('change', function() {
                if (this.value === 'Fechado') {
                    resolucaoCampo.style.display = 'block';
                    resolucaoTextarea.setAttribute('required', 'required');
                } else {
                    resolucaoCampo.style.display = 'none';
                    resolucaoTextarea.removeAttribute('required');
                }
            });
            // Dispara o evento 'change' no carregamento da página para acertar o estado inicial
            statusSelect.dispatchEvent(new Event('change'));
        });
    </script>
</body>
</html>