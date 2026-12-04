<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/payment.css') }}">
    <title>Оплата завершена - MultiTrans</title>
</head>
<body>

<header>
    <a href="{{ route('home') }}" class="main_button">
        <img src="{{ asset('img/logo.png') }}" alt="MultiTrans Logo">
        <p class="logo_name">MultiTrans</p>
    </a>

    <nav class="nav_menu">
        <a href="{{ route('home') }}" class="header_text">Главная</a>
        <a href="{{ route('shop') }}" class="header_text">Магазины</a>
        <a href="{{ route('price') }}" class="header_text">Тарифы</a>
        <a href="{{ route('order') }}" class="header_text">Выкуп товаров</a>
        <a href="{{ route('tracking') }}" class="header_text">Трекинг</a>
        <a href="{{ route('warehouses') }}" class="header_text">Склады</a>
        <a href="{{ route('faq') }}" class="header_text">FAQ</a>
    </nav>

    <div class="header_auth_block">
        <a href="{{ route('profile') }}" class="header_login_button header_login_button_auth active">{{ Auth::user()->first_name ?? 'Личный кабинет' }}</a>
        <div class="burger">
            <img src="{{ asset('img/burger.png') }}" alt="Меню">
        </div>
    </div>
</header>

<main class="payment_section_main">
    <div class="card payment_section_card">

        <div class="payment_section_icon">
            <img src="{{ asset('img/icon-check-green.svg') }}" alt="" width="36" height="36">
        </div>

        <h1 class="payment_section_title">
            {{ $alreadyCompleted ? 'Платёж уже зачислен' : 'Оплата успешно завершена' }}
        </h1>

        <p class="payment_section_text">
            {{ $alreadyCompleted ? 'Средства по этому платежу уже были ранее начислены на ваш баланс.' : 'Средства успешно зачислены на ваш лицевой счёт в сервисе MultiTrans.' }}
        </p>

        <div class="payment_section_details">
            <div class="payment_section_row">
                <span class="payment_section_label">Сумма платежа:</span>
                <strong class="payment_section_value">+{{ number_format($payment->amount, 2, '.', ' ') }} ₽</strong>
            </div>
            <div class="payment_section_row">
                <span class="payment_section_label">Номер транзакции:</span>
                <span class="payment_section_code">{{ substr($payment->uuid, 0, 18) }}...</span>
            </div>
            <div class="payment_section_row">
                <span class="payment_section_label">Лицевой счёт:</span>
                <span class="payment_section_value_plain">Suite #MT-{{ 10000 + $payment->user_id }}</span>
            </div>
            <div class="payment_section_row_last">
                <span class="payment_section_label">Статус:</span>
                <span class="payment_section_status">Успешно</span>
            </div>
        </div>

        <a href="{{ route('profile') }}" class="btn-primary payment_section_button">
            Вернуться в личный кабинет
        </a>
    </div>
</main>

<footer>
    <div class="footer_container">
        <div class="footer_links-block">
            <div class="footer_brand_block">
                <div class="footer_brand_logo">
                    <img src="{{ asset('img/logo.png') }}" alt="MultiTrans">
                    <p>MultiTrans</p>
                </div>
                <p class="footer_brand_desc">Сервис международной доставки и выкупа товаров без наценок посредников.</p>
            </div>
            <div class="footer_section">
                <p class="footer_title">Навигация</p>
                <div class="footer_links">
                    <a href="{{ route('home') }}" class="footer_link">Главная</a>
                    <a href="{{ route('shop') }}" class="footer_link">Каталог магазинов</a>
                    <a href="{{ route('price') }}" class="footer_link">Тарифы доставки</a>
                    <a href="{{ route('order') }}" class="footer_link">Заявка на выкуп</a>
                </div>
            </div>
            <div class="footer_section">
                <p class="footer_title">Склады</p>
                <div class="footer_links">
                    <a href="{{ route('warehouses') }}" class="footer_link">США (Делавэр)</a>
                    <a href="{{ route('warehouses') }}" class="footer_link">Китай (Гуанчжоу)</a>
                    <a href="{{ route('warehouses') }}" class="footer_link">Индия (Мумбаи)</a>
                    <a href="{{ route('faq') }}" class="footer_link">Таможенные правила</a>
                </div>
            </div>
            <div class="footer_contacts-block">
                <p class="footer_phone">+7 (800) 555-35-35</p>
                <p class="footer_schedule">Ежедневно с 7:00 до 21:00 (МСК)</p>
            </div>
        </div>
        <hr class="footer_divider">
        <div class="footer_bottom-block">
            <p>© 2026 MultiTrans Logistics. Все права защищены.</p>
            <div class="footer_socials">
                <a href="#"><img src="{{ asset('img/max-messenger-horizontal-logo 1.png') }}" alt="MAX" class="footer_social-icon"></a>
                <a href="#"><img src="{{ asset('img/vk-horizontal-logo 1.png') }}" alt="VK" class="footer_social-icon"></a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>
