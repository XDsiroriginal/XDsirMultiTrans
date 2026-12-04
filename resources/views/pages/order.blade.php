<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/order.css') }}">
    <title>Заявка на выкуп товара - MultiTrans</title>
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
        <a href="{{ route('order') }}" class="header_text active">Выкуп товаров</a>
        <a href="{{ route('tracking') }}" class="header_text">Трекинг</a>
        <a href="{{ route('warehouses') }}" class="header_text">Склады</a>
        <a href="{{ route('faq') }}" class="header_text">FAQ</a>
    </nav>

    <div class="header_auth_block">
        @auth
            <a href="{{ route('profile') }}" class="header_login_button header_login_button_auth">{{ Auth::user()->first_name }}</a>
            <form action="{{ route('logout') }}" method="POST" class="header_logout_form">
                @csrf
                <button type="submit" class="header_registration_button header_logout_button">Выйти</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="header_login_button">Войти</a>
            <a href="{{ route('register') }}" class="header_registration_button">Регистрация</a>
        @endauth
        <div class="burger">
            <img src="{{ asset('img/burger.png') }}" alt="Меню">
        </div>
    </div>
</header>

<main>
    <div class="page_header_banner order_section_header">
        <div class="page_container">
            <span class="badge badge-accent order_section_badge">Услуга «Купим за вас»</span>
            <h1 class="hero_title order_section_title">Выкуп товаров из зарубежных магазинов</h1>
            <p class="order_section_subtitle">Вставьте ссылку на товар из любого интернет-магазина США, Китая или Индии. Мы выкупим его зарубежной картой, а вы оплатите в рублях.</p>
        </div>
    </div>

    <div class="page_container order_section_container">
        <div class="order_section_content">

            <div class="card order_section_form">
                <h2 class="order_section_form_title">Данные о товаре</h2>

                <form action="{{ route('order.store') }}" method="POST" class="order_section_form_body">
                    @csrf

                    @if ($errors->any())
                        <div class="order_section_error">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <div class="form_group">
                        <label class="form_label" for="order-url">Ссылка на товар в магазине *</label>
                        <input name="product_url" type="url" id="order-url" class="input_field" placeholder="https://www.nike.com/t/air-max-1-..." value="{{ old('product_url') }}" required>
                        @error('product_url')
                            <p class="order_section_error_text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form_group">
                        <label class="form_label" for="order-name">Название товара и артикул</label>
                        <input name="product_name" type="text" id="order-name" class="input_field" placeholder="Например: Nike Air Max 1, размер US 10.5, цвет Triple White" value="{{ old('product_name') }}" required>
                        @error('product_name')
                            <p class="order_section_error_text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="order_section_form_row">
                        <div class="form_group">
                            <label class="form_label" for="order-price">Цена в валюте *</label>
                            <input name="price" type="number" id="order-price" class="input_field" placeholder="120" step="0.01" min="0.01" value="{{ old('price') }}" required>
                            @error('price')
                                <p class="order_section_error_text">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form_group">
                            <label class="form_label" for="order-currency">Валюта</label>
                            <select name="currency" id="order-currency" class="input_field order_section_select">
                                <option value="USD" {{ old('currency') === 'USD' ? 'selected' : '' }}>USD ($ США)</option>
                                <option value="CNY" {{ old('currency') === 'CNY' ? 'selected' : '' }}>CNY (¥ Китай)</option>
                                <option value="INR" {{ old('currency') === 'INR' ? 'selected' : '' }}>INR (₹ Индия)</option>
                                <option value="EUR" {{ old('currency') === 'EUR' ? 'selected' : '' }}>EUR (€ Европа)</option>
                            </select>
                            @error('currency')
                                <p class="order_section_error_text">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form_group">
                            <label class="form_label" for="order-qty">Количество</label>
                            <input name="quantity" type="number" id="order-qty" class="input_field" value="{{ old('quantity', 1) }}" min="1" required>
                            @error('quantity')
                                <p class="order_section_error_text">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form_group">
                        <label class="form_label" for="order-comment">Комментарий к заказу (размер, замена, промокод)</label>
                        <textarea name="comment" id="order-comment" class="input_field order_section_textarea" placeholder="Укажите нужный размер по шкале US/EU, промокод на скидку или условия отмены заказа...">{{ old('comment') }}</textarea>
                    </div>

                    <div class="order_section_result">
                        <div class="order_section_result_row">
                            <span class="order_section_result_label">Комиссия сервиса за выкуп:</span>
                            <strong>10% (минимум 500 ₽)</strong>
                        </div>
                        <div class="order_section_result_row">
                            <span class="order_section_result_label">Способ оплаты:</span>
                            <strong>СБП</strong>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary order_section_submit">Отправить заявку на выкуп</button>
                </form>
            </div>

            <div class="order_section_sidebar">
                <div class="card order_section_info">
                    <h3 class="order_section_info_title">Как происходит выкуп:</h3>

                    <div class="order_section_steps">
                        <div class="order_section_step">
                            <span class="order_section_step_num">1</span>
                            <div>
                                <h4 class="order_section_step_title">Проверка наличия</h4>
                                <p class="order_section_step_text">Оператор открывает магазин, проверяет наличие товара и актуальную скидку.</p>
                            </div>
                        </div>

                        <div class="order_section_step">
                            <span class="order_section_step_num">2</span>
                            <div>
                                <h4 class="order_section_step_title">Оплата счета в рублях</h4>
                                <p class="order_section_step_text">Вы получаете ссылку на безопасную оплату картой РФ или по QR-коду СБП.</p>
                            </div>
                        </div>

                        <div class="order_section_step">
                            <span class="order_section_step_num">3</span>
                            <div>
                                <h4 class="order_section_step_title">Выкуп зарубежной картой</h4>
                                <p class="order_section_step_text">Мы покупаем товар с доставкой на наш безналоговый склад в Делавэре.</p>
                            </div>
                        </div>

                        <div class="order_section_step">
                            <span class="order_section_step_num">4</span>
                            <div>
                                <h4 class="order_section_step_title">Отправка в Россию</h4>
                                <p class="order_section_step_text">Принимаем, фотографируем и отправляем посылку в ваш город.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                <p class="footer_title">Информация</p>
                <div class="footer_links">
                    <a href="{{ route('warehouses') }}" class="footer_link">Адреса складов</a>
                    <a href="{{ route('faq') }}" class="footer_link">Частые вопросы (FAQ)</a>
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
