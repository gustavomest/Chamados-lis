<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Chamado</title>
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
                <h1 class="mb-0 me-3">Criar Novo Chamado</h1>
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
                <form action="{{ route('chamados.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf 

                    <div class="mb-3">
                        <label for="nome_solicitante" class="form-label">Nome de quem Abriu:</label>
                        <select class="form-select" id="nome_solicitante" name="nome_solicitante" required>
                            <option value="" selected disabled>Selecione um nome...</option>
                            <option value="Gustavo" {{ old('nome_solicitante') == 'Gustavo' ? 'selected' : '' }}>Gustavo</option>
                            <option value="Felipe" {{ old('nome_solicitante') == 'Felipe' ? 'selected' : '' }}>Felipe</option>
                            <option value="Aimê" {{ old('nome_solicitante') == 'Aimê' ? 'selected' : '' }}>Aimê</option>
                            <option value="Yolanda" {{ old('nome_solicitante') == 'Yolanda' ? 'selected' : '' }}>Yolanda</option>
                            <option value="Guilherme" {{ old('nome_solicitante') == 'Guilherme' ? 'selected' : '' }}>Guilherme</option>
                            <option value="Ivilanei" {{ old('nome_solicitante') == 'Ivilanei' ? 'selected' : '' }}>Ivilanei</option>
                        </select>
                        @error('nome_solicitante')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="numero_os" class="form-label">Número da OS (Opcional):</label>
                        <input type="text" class="form-control" id="numero_os" name="numero_os" value="{{ old('numero_os') }}">
                        @error('numero_os')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição:</label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="5" required>{{ old('descricao') }}</textarea>
                        @error('descricao')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="anexo" class="form-label">Anexo de Imagem (Opcional):</label>
                        <input class="form-control" type="file" id="anexo" name="anexo" accept="image/*">
                        @error('anexo')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status:</label>
                        <select class="form-select" id="status" name="status">
                            <option value="Aberto" {{ old('status') == 'Aberto' ? 'selected' : '' }}>Aberto</option>
                            <option value="Em Andamento" {{ old('status') == 'Em Andamento' ? 'selected' : '' }}>Em Andamento</option>
                            <option value="Fechado" {{ old('status') == 'Fechado' ? 'selected' : '' }}>Fechado</option>
                        </select>
                        @error('status')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3" id="campo-resolucao" style="display: {{ old('status') == 'Fechado' ? 'block' : 'none' }};">
                        <label for="resolucao" class="form-label">Resolução (Obrigatório ao fechar):</label>
                        <textarea class="form-control" id="resolucao" name="resolucao" rows="5">{{ old('resolucao') }}</textarea>
                        @error('resolucao')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        Salvar Chamado
                    </button>
                </form>
            </div>
        </div>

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

            // *** NOVA LÓGICA: Mostrar/Esconder Resolução ***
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