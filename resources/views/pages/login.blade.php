<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <title>Вход в аккаунт - MultiTrans</title>
</head>
<body>

<div class="auth_section_wrapper">
    <header class="auth_section_header">
        <a href="{{ route('home') }}" class="main_button">
            <img src="{{ asset('img/logo.png') }}" alt="MultiTrans Logo">
            <p class="logo_name">MultiTrans</p>
        </a>
        <a href="{{ route('home') }}" class="auth_section_back_link">← На главную</a>
    </header>

    <main class="auth_section_main">
        <div class="auth_section_card">
            <div class="auth_section_title_box">
                <h1 class="auth_section_title">Вход в кабинет</h1>
                <p class="auth_section_subtitle">Управляйте вашими посылками и заказами</p>
            </div>

            <form class="auth_section_form" action="{{ route('login.perform') }}" method="POST">
                @csrf
                @if ($errors->any())
                    <div class="auth_section_error">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                <div class="form_group">
                    <label class="form_label" for="login-email">Электронная почта</label>
                    <input name="email" type="email" id="login-email" class="input_field" placeholder="name@example.com" value="{{ old('email') }}" required>
                    @error('email')
                        <p class="auth_section_error_text">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form_group">
                    <div class="auth_section_form_row">
                        <label class="form_label" for="login-password">Пароль</label>
                        <a href="{{ route('faq') }}" class="auth_section_form_link">Забыли пароль?</a>
                    </div>
                    <input name="password" type="password" id="login-password" class="input_field" placeholder="ваш пароль" required>
                    @error('password')
                        <p class="auth_section_error_text">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="auth_section_form_button">Войти</button>
            </form>
            <div class="auth_section_switch">
                Еще нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a>
            </div>
        </div>
    </main>
</div>

</body>
</html>
