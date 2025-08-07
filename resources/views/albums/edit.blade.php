@extends('layouts.app')

@section('title', 'Editar ' . $album->name . ' - Album de Turma')

@section('content')
<div class="castle-header">
    <h1 class="mb-0">✏️ {{ $album->name }}</h1>
    <p class="mb-0 mt-2">Ano: {{ $album->year }} | Participantes: {{ $album->participants->count() }}</p>
</div>

<div class="row mt-4">
    <!-- Informações do Álbum -->
    <div class="col-md-4 mb-4">
        <div class="castle-card p-4">
            <h5 style="color: var(--castle-blue);">📋 Informações do Álbum</h5>
            
            <form method="POST" action="{{ route('albums.update', $album) }}" class="mb-3">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="name" class="form-label">🎓 Nome</label>
                    <input type="text" 
                           class="form-control castle-input @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $album->name) }}" 
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="year" class="form-label">📅 Ano</label>
                    <input type="number" 
                           class="form-control castle-input @error('year') is-invalid @enderror" 
                           id="year" 
                           name="year" 
                           value="{{ old('year', $album->year) }}" 
                           min="1900" 
                           max="{{ date('Y') + 10 }}" 
                           required>
                    @error('year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">📝 Descrição</label>
                    <textarea class="form-control castle-input @error('description') is-invalid @enderror" 
                              id="description" 
                              name="description" 
                              rows="3">{{ old('description', $album->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary castle-btn w-100">
                    💾 Salvar Alterações
                </button>
            </form>

            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary w-100">
                ↩️ Voltar ao Dashboard
            </a>
        </div>
    </div>

    <!-- Adicionar Participante -->
    <div class="col-md-8 mb-4">
        <div class="castle-card p-4 mb-4">
            <h5 style="color: var(--castle-blue);">➕ Adicionar Participante</h5>
            <p class="text-muted mb-3">Adicione aqui os nomes dos participantes da turma</p>
            
            <form method="POST" action="{{ route('albums.participants.add', $album) }}" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="participant_name" class="form-label">👤 Nome do Participante</label>
                        <input type="text" 
                               class="form-control castle-input @error('name') is-invalid @enderror" 
                               id="participant_name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               required 
                               placeholder="Digite o nome completo">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="photo" class="form-label">📸 Foto (Opcional)</label>
                        <input type="file" 
                               class="form-control castle-input @error('photo') is-invalid @enderror" 
                               id="photo" 
                               name="photo" 
                               accept="image/*">
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            📷 Formatos aceitos: JPG, PNG, GIF (máx. 2MB)
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary castle-btn">
                    ✨ Adicionar Participante
                </button>
            </form>
        </div>

        <!-- Lista de Participantes -->
        <div class="castle-card p-4">
            <h5 style="color: var(--castle-blue);">👥 Participantes da Turma</h5>
            
            @if($album->participants->count() > 0)
                <div class="row">
                    @foreach($album->participants as $participant)
                    <div class="col-md-6 mb-3">
                        <div class="participant-card p-3">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    @if($participant->photo_path)
                                        <img src="{{ asset('storage/' . $participant->photo_path) }}" 
                                             alt="{{ $participant->name }}" 
                                             class="photo-preview">
                                    @else
                                        <div class="photo-preview bg-light d-flex align-items-center justify-content-center">
                                            <span style="font-size: 2rem;">👤</span>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $participant->name }}</h6>
                                    <small class="text-muted">
                                        Adicionado em {{ $participant->created_at->format('d/m/Y') }}
                                    </small>
                                </div>
                                
                                <form method="POST" 
                                      action="{{ route('albums.participants.remove', [$album, $participant]) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Tem certeza que deseja remover {{ $participant->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-outline-danger btn-sm"
                                            title="Remover participante">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4">
                    <div class="text-muted">
                        <p class="mb-0">👥 Nenhum participante adicionado ainda</p>
                        <small>Use o formulário acima para adicionar o primeiro participante</small>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
// Preview da imagem antes de enviar
document.getElementById('photo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // Criar preview se não existir
            let preview = document.getElementById('photo-preview');
            if (!preview) {
                preview = document.createElement('img');
                preview.id = 'photo-preview';
                preview.className = 'mt-2 rounded';
                preview.style.maxWidth = '100px';
                preview.style.maxHeight = '100px';
                e.target.parentNode.appendChild(preview);
            }
            preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection
