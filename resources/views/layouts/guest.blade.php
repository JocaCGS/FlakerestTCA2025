<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>FLAKEREST</title>

    <!-- Fonte principal -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- CSS global -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- CSS exclusivo -->
    @if (request()->routeIs('login'))
        <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    @elseif (request()->routeIs('register'))
        <link rel="stylesheet" href="{{ asset('css/register.css') }}">
    @endif
</head>

<body>

    <!-- Container dinâmico -->
    @if (request()->routeIs('register'))
        <div class="register-container">
    @else
        <div class="page-container">
    @endif

        <!-- Logo -->
        <div class="auth-logo">
            <img src="{{ asset('images/flakerest.jpg') }}" alt="Flakerest Icon">
        </div>

        <!-- Marca -->
        <div class="brand-name">
            <span class="flake">FLAKE</span><span class="rest">REST</span>
        </div>

        <!-- Títulos -->
        @if (request()->routeIs('login'))
            <div class="welcome-text">
                <h1>Bem-vindo de volta 👋</h1>
                <p>Entre na sua conta e continue explorando tudo que o Flakerest tem pra te oferecer.</p>
            </div>
        @elseif (request()->routeIs('register'))
            <div class="welcome-text">
                <h1>Crie sua conta ✨</h1>
                <p>Junte-se ao Flakerest e comece seu lugar para colecionar o que te inspira.</p>
            </div>
        @endif

        <!-- Card do formulário -->
        <div class="auth-card">
            {{ $slot }}

            @if (request()->routeIs('login'))
                <p class="register-hint">
                    Novo por aqui?
                    <a href="{{ route('register') }}">Criar conta</a>
                </p>
            @elseif (request()->routeIs('register'))
                <p class="register-hint">
                    Já tem conta?
                    <a href="{{ route('login') }}">Entrar</a>
                </p>
            @endif
        </div>

    </div> <!-- fecha container -->

</body>
</html>
