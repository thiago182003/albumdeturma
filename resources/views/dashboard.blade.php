@extends('layouts.app')

@section('title', 'Dashboard - Album de Turma')

@section('content')
<div class="castle-header">
    <h1 class="mb-0">📚 Meus Álbuns de Turma</h1>
    <p class="mb-0 mt-2">Gerencie e visualize todos os seus álbuns em um só lugar</p>
</div>

<div class="row mt-4">
    <div class="col-12">
        @if($albums->count() > 0)
            <div class="row">
                @foreach($albums as $album)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="castle-card h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title mb-0" style="color: var(--castle-blue);">
                                    🎓 {{ $album->name }}
                                </h5>
                                <span class="badge bg-primary">{{ $album->year }}</span>
                            </div>
                            
                            @if($album->description)
                            <p class="card-text text-muted mb-3">{{ $album->description }}</p>
                            @endif
                            
                            <div class="mb-3">
                                <small class="text-muted">
                                    👥 {{ $album->participants->count() }} participante(s)
                                </small>
                            </div>

                            <!-- Preview dos participantes -->
                            @if($album->participants->count() > 0)
                            <div class="mb-3">
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($album->participants->take(6) as $participant)
                                        @if($participant->photo_path)
                                            <img src="{{ asset('storage/' . $participant->photo_path) }}" 
                                                 alt="{{ $participant->name }}" 
                                                 class="rounded-circle" 
                                                 style="width: 30px; height: 30px; object-fit: cover; border: 2px solid var(--castle-blue-light);"
                                                 title="{{ $participant->name }}">
                                        @else
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" 
                                                 style="width: 30px; height: 30px; border: 2px solid var(--castle-blue-light);"
                                                 title="{{ $participant->name }}">
                                                👤
                                            </div>
                                        @endif
                                    @endforeach
                                    
                                    @if($album->participants->count() > 6)
                                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white" 
                                             style="width: 30px; height: 30px; font-size: 10px;">
                                            +{{ $album->participants->count() - 6 }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @endif
                            
                            <div class="d-flex gap-2">
                                <a href="{{ route('albums.edit', $album) }}" 
                                   class="btn btn-primary castle-btn flex-fill">
                                    ✏️ Editar
                                </a>
                                
                                <form method="POST" 
                                      action="{{ route('albums.destroy', $album) }}" 
                                      class="d-inline"
                                      onsubmit="return confirm('Tem certeza que deseja excluir este álbum? Esta ação não pode ser desfeita.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-transparent border-0 text-muted small">
                            Criado em {{ $album->created_at->format('d/m/Y') }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <div class="castle-card p-5">
                    <h3 style="color: var(--castle-blue);">🏰 Nenhum álbum encontrado</h3>
                    <p class="text-muted mb-4">Que tal criar seu primeiro álbum de turma?</p>
                    <a href="{{ route('albums.create') }}" class="btn btn-primary castle-btn">
                        ✨ Criar Meu Primeiro Álbum
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Botão flutuante para adicionar álbum -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050;">
    <a href="{{ route('albums.create') }}" 
       class="btn btn-primary castle-btn rounded-circle shadow-lg"
       style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 24px;"
       title="Criar novo álbum">
        ➕
    </a>
</div>
@endsection
