@extends('layouts.app')

@section('title', 'Registrar - Album de Turma')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="castle-header">
            <h1 class="mb-0">🏰 Bem-vindo ao Album de Turma</h1>
            <p class="mb-0 mt-2">Crie sua conta para começar a preservar suas memórias</p>
        </div>

        <div class="castle-card p-4 mt-4">
            <h2 class="text-center mb-4" style="color: var(--castle-blue);">📝 Criar Conta</h2>
            
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label">👤 Nome de Usuário</label>
                    <input type="text" 
                           class="form-control castle-input @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           placeholder="Digite seu nome completo">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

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
                           placeholder="Digite uma senha segura">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">🔒 Confirmar Senha</label>
                    <input type="password" 
                           class="form-control castle-input" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           required 
                           placeholder="Digite a senha novamente">
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary castle-btn py-2">
                        ✨ Criar Conta
                    </button>
                </div>
            </form>

            <div class="text-center mt-3">
                <p class="mb-0">Já tem uma conta? 
                    <a href="{{ route('login') }}" style="color: var(--castle-blue);">
                        🚪 Faça login aqui
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
