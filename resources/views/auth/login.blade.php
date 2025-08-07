@extends('layouts.app')

@section('title', 'Login - Album de Turma')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="castle-header">
            <h1 class="mb-0">🏰 Album de Turma</h1>
            <p class="mb-0 mt-2">Entre na sua conta para acessar seus álbuns</p>
        </div>

        <div class="castle-card p-4 mt-4">
            <h2 class="text-center mb-4" style="color: var(--castle-blue);">🚪 Entrar</h2>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="mb-3">
                    <label for="email" class="form-label">📧 E-mail</label>
                    <input type="email" 
                           class="form-control castle-input @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           placeholder="Digite seu e-mail">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">🔒 Senha</label>
                    <input type="password" 
                           class="form-control castle-input @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           required 
                           placeholder="Digite sua senha">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label" for="remember">
                            🧠 Lembrar de mim
                        </label>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary castle-btn py-2">
                        🚀 Entrar
                    </button>
                </div>
            </form>

            <div class="text-center mt-3">
                <p class="mb-0">Não tem uma conta? 
                    <a href="{{ route('register') }}" style="color: var(--castle-blue);">
                        📝 Cadastre-se aqui
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
