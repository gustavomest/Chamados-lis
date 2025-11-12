<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Chamados</title>
    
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
        /* Garante que os cards na mesma linha tenham a mesma altura */
        .card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .card-body {
            flex-grow: 1; /* Faz o corpo do card crescer para preencher o espaço */
        }
        /* Esconde os ícones do tema por padrão (serão mostrados pelo JS) */
        #theme-icon-light, #theme-icon-dark {
            display: none;
        }
    </style>
</head>
<body class="bg-body-tertiary">
    
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-center">
                <h1 class="mb-0 me-3">Visualização de Chamados</h1>
                <button class="btn btn-outline-secondary" id="theme-toggle" type="button">
                    <i class="bi bi-sun" id="theme-icon-light"></i>
                    <i class="bi bi-moon-stars-fill" id="theme-icon-dark"></i>
                </button>
            </div>
            
            <a href="{{ route('chamados.create') }}" class="btn btn-primary">
                Criar Novo Chamado
            </a>
        </div>
        <hr>
        
        <div class="row">
            
            @forelse ($chamados as $chamado)
                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="card shadow-sm h-100">
                        
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <strong>
                                @if ($chamado->numero_os)
                                    OS: {{ $chamado->numero_os }}
                                @else
                                    Chamado #{{ $chamado->id }}
                                @endif
                            </strong>
                            
                            @if ($chamado->status == 'Aberto')
                                <span class="badge bg-success">Aberto</span>
                            @elseif ($chamado->status == 'Em Andamento')
                                <span class="badge bg-warning text-dark">Em Andamento</span>
                            @else
                                <span class="badge bg-danger">Fechado</span>
                            @endif
                        </div>
                        
                        <div class="card-body">
                            <h5 class="card-title">Aberto por: {{ $chamado->nome_solicitante }}</h5>
                            <p class="card-text">{{ $chamado->descricao }}</p>
                            
                            @if ($chamado->status == 'Fechado' && $chamado->resolucao)
                                <hr>
                                <strong>Resolução:</strong>
                                <p class="card-text text-body-secondary fst-italic">
                                    {{ $chamado->resolucao }}
                                </p>
                            @endif
                        </div>
                        
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <small class="text-body-secondary">{{ $chamado->created_at->format('d/m/Y H:i') }}</small>
                            <div class="d-flex gap-2">
                                @if ($chamado->anexo_path)
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalAnexo{{ $chamado->id }}">
                                        Ver Anexo
                                    </button>
                                @endif
                                <a href="{{ route('chamados.edit', $chamado->id) }}" class="btn btn-sm btn-outline-warning">
                                    Editar
                                </a>
                                </div>
                        </div>
                    </div> </div> @if ($chamado->anexo_path)
                <div class="modal fade" id="modalAnexo{{ $chamado->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $chamado->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalLabel{{ $chamado->id }}">Anexo - Chamado #{{ $chamado->id }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img src="{{ asset('storage/' . $chamado->anexo_path) }}" class="img-fluid" alt="Anexo do chamado">
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            
                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Nenhum chamado encontrado. Clique em "Criar Novo Chamado" para começar.
                    </div>
                </div>
            @endforelse
            
        </div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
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
        });
    </script>
</body>
</html>