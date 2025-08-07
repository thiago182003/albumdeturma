@extends('layouts.app')

@section('title', 'Criar Álbum - Album de Turma')

@section('content')
<div class="castle-header">
    <h1 class="mb-0">✨ Criar Novo Álbum</h1>
    <p class="mb-0 mt-2">Comece a criar o álbum da sua turma</p>
</div>

<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="castle-card p-4">
            <form method="POST" action="{{ route('albums.store') }}">
                @csrf
                
                <div class="mb-4">
                    <label for="name" class="form-label">🎓 Nome do Álbum</label>
                    <input type="text" 
                           class="form-control castle-input @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           placeholder="Ex: Turma 3º Ano A - Colégio São José">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        💡 Dica: Use um nome descritivo para identificar facilmente sua turma
                    </div>
                </div>

                <div class="mb-4">
                    <label for="year" class="form-label">📅 Ano da Turma</label>
                    <input type="number" 
                           class="form-control castle-input @error('year') is-invalid @enderror" 
                           id="year" 
                           name="year" 
                           value="{{ old('year', date('Y')) }}" 
                           min="1900" 
                           max="{{ date('Y') + 10 }}" 
                           required 
                           placeholder="{{ date('Y') }}">
                    @error('year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        📖 O ano de formatura ou conclusão da turma
                    </div>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label">📝 Descrição (Opcional)</label>
                    <textarea class="form-control castle-input @error('description') is-invalid @enderror" 
                              id="description" 
                              name="description" 
                              rows="4" 
                              placeholder="Conte um pouco sobre essa turma especial...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        ✨ Adicione detalhes sobre a escola, curso, ou memórias especiais
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-primary castle-btn flex-fill">
                        🚀 Criar Álbum
                    </button>
                    
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                        ↩️ Voltar
                    </a>
                </div>
            </form>
        </div>

        <!-- Card informativo -->
        <div class="castle-card p-4 mt-4">
            <h5 style="color: var(--castle-blue);">🎯 Próximos passos</h5>
            <ul class="mb-0">
                <li>📝 Após criar o álbum, você poderá adicionar os participantes</li>
                <li>📸 Para cada participante, você pode adicionar nome e foto</li>
                <li>🎨 O álbum terá um visual bonito e organizado</li>
                <li>💾 Todas as informações ficam salvas na sua conta</li>
            </ul>
        </div>
    </div>
</div>
@endsection
