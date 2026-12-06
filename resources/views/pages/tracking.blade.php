<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tracking.css') }}">
    <title>Отслеживание посылок - MultiTrans</title>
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
        <a href="{{ route('tracking') }}" class="header_text active">Трекинг</a>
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
    <section class="tracking_section_search">
        <div class="tracking_section_search_wrapper">
            <span class="tracking_section_badge">Живой трекинг посылок 24/7</span>
            <h1 class="tracking_section_title">Где сейчас ваша посылка?</h1>
            <p class="tracking_section_subtitle">
                Введите номер заказа (например, 1001) или международный трек-номер MultiTrans.
            </p>

            <form action="{{ route('tracking') }}" method="GET" class="tracking_section_search_form">
                <input type="text" name="query" id="track-input" class="input_field" value="{{ $query }}" placeholder="Например: 1001 или MT1001US" required>
                <button type="submit" class="tracking_section_search_button">Найти</button>
            </form>

            @if ($userOrders->isNotEmpty())
                <div class="tracking_section_quick_tracks">
                    <span>Ваши недавние заказы:</span>
                    @foreach ($userOrders as $uOrder)
                        <a href="{{ route('tracking', ['query' => 1000 + $uOrder->id]) }}" class="tracking_section_track_chip">
                            Заказ #{{ 1000 + $uOrder->id }} ({{ Str::limit($uOrder->product_name, 18) }})
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <div id="tracking-result" class="tracking_section_result_container">
        @if ($order)
            <div class="tracking_section_main_card">
                <div class="tracking_section_header_info">
                    <div>
                        <div class="tracking_section_title_sub">Номер отправления / заказа</div>
                        <div class="tracking_section_code">
                            <span>{{ $trackNumber }}</span>
                        </div>
                    </div>

                    <div class="tracking_section_status_wrap">
                        <span class="tracking_section_status">
                            {{ $currentStage['status_title'] }}
                        </span>
                        <div class="tracking_section_status_text">
                            Дата оформления: <strong>{{ $order->created_at ? $order->created_at->format('d.m.Y H:i') : 'Сегодня' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="tracking_section_metrics_grid">
                    <div>
                        <div class="tracking_section_metric_label">Маршрут</div>
                        <div class="tracking_section_metric_val">{{ $routeTitle }}</div>
                    </div>
                    <div>
                        <div class="tracking_section_metric_label">Количество</div>
                        <div class="tracking_section_metric_val">{{ $order->quantity }} шт.</div>
                    </div>
                    <div>
                        <div class="tracking_section_metric_label">Сумма к оплате</div>
                        <div class="tracking_section_metric_val">{{ number_format($order->rub_total, 2, '.', ' ') }} ₽</div>
                    </div>
                    <div>
                        <div class="tracking_section_metric_label">Получатель</div>
                        <div class="tracking_section_metric_val">{{ $order->user ? $order->user->first_name : 'Клиент' }} (Suite #{{ 10000 + $order->user_id }})</div>
                    </div>
                </div>

                <h3 class="tracking_section_card_title">Этапы выполнения</h3>
                <div class="tracking_section_steps_bar">
                    <div class="tracking_section_steps_bar_fill" data-fill="{{ $currentStage['fill'] }}"></div>

                    <div class="tracking_section_step_node {{ $currentStage['step'] >= 1 ? ($currentStage['step'] == 1 ? 'active' : 'done') : 'pending' }}">
                        <div class="tracking_section_step_circle">1</div>
                        <div class="tracking_section_step_name">Заявка принята</div>
                    </div>

                    <div class="tracking_section_step_node {{ $currentStage['step'] >= 2 ? ($currentStage['step'] == 2 ? 'active' : 'done') : 'pending' }}">
                        <div class="tracking_section_step_circle">2</div>
                        <div class="tracking_section_step_name">Выкуп в магазине</div>
                    </div>

                    <div class="tracking_section_step_node {{ $currentStage['step'] >= 3 ? ($currentStage['step'] == 3 ? 'active' : 'done') : 'pending' }}">
                        <div class="tracking_section_step_circle">3</div>
                        <div class="tracking_section_step_name">Склад за рубежом</div>
                    </div>

                    <div class="tracking_section_step_node {{ $currentStage['step'] >= 4 ? ($currentStage['step'] == 4 ? 'active' : 'done') : 'pending' }}">
                        <div class="tracking_section_step_circle">4</div>
                        <div class="tracking_section_step_name">Таможня РФ</div>
                    </div>

                    <div class="tracking_section_step_node {{ $currentStage['step'] >= 5 ? ($currentStage['step'] == 5 ? 'active' : 'done') : 'pending' }}">
                        <div class="tracking_section_step_circle">5</div>
                        <div class="tracking_section_step_name">Доставка по РФ</div>
                    </div>

                    <div class="tracking_section_step_node {{ $currentStage['step'] >= 6 ? 'done' : 'pending' }}">
                        <div class="tracking_section_step_circle">6</div>
                        <div class="tracking_section_step_name">Пункт выдачи</div>
                    </div>
                </div>

                <h3 class="tracking_section_history_title">История отправления</h3>
                <div class="tracking_section_timeline_log">
                    <div class="tracking_section_timeline_entry tracking_section_timeline_entry_highlight">
                        <div class="tracking_section_entry_date">{{ $order->created_at ? $order->created_at->format('d.m.Y H:i') : 'Сегодня' }}</div>
                        <div class="tracking_section_entry_title">{{ $currentStage['status_title'] }}</div>
                        <div class="tracking_section_entry_location">Товар: {{ $order->product_name }}. Заказ зарегистрирован в системе MultiTrans.</div>
                    </div>
                </div>
            </div>

            <div class="tracking_section_sidebar">
                <div class="tracking_section_contents_card">
                    <div class="tracking_section_history_header">
                        <h3 class="tracking_section_history_header_title">Товар в заказе</h3>
                        <span>{{ $order->quantity }} шт.</span>
                    </div>

                    <div class="profile_section_parcel_item">
                        <div class="tracking_section_parcel_info">
                            <h4 class="tracking_section_parcel_title">{{ $order->product_name }}</h4>
                            <p class="tracking_section_parcel_text">{{ $order->price }} {{ $order->currency }}</p>
                        </div>
                        <div class="tracking_section_parcel_price">
                            {{ number_format($order->rub_total, 2, '.', ' ') }} ₽
                        </div>
                    </div>

                    <div class="tracking_section_history_footer">
                        <a href="{{ $order->product_url }}" target="_blank" rel="noopener noreferrer" class="tracking_section_history_link">
                            Открыть товар в магазине ↗
                        </a>
                    </div>
                </div>

                <div class="tracking_section_info">
                    <h3 class="tracking_section_info_title">Получение в РФ</h3>
                    <p class="tracking_section_info_text">Пункты выдачи СДЭК / Boxberry</p>
                    <p class="tracking_section_info_note">После прибытия в РФ вам поступит СМС с кодом получения заказа.</p>
                </div>
            </div>
        @elseif ($searched)
            <div class="tracking_section_main_card tracking_section_empty">
                <h3 class="tracking_section_empty_title">Заказ не найден</h3>
                <p class="tracking_section_empty_text">
                    По запросу «{{ $query }}» отправление не найдено. Проверьте правильность введённого номера заказа или трек-номера.
                </p>
                <a href="{{ route('profile') }}" class="tracking_section_empty_button">Перейти в личный кабинет</a>
            </div>
        @else
            <div class="tracking_section_main_card tracking_section_empty">
                <h3 class="tracking_section_empty_title">Введите номер отправления</h3>
                <p class="tracking_section_empty_text_last">
                    Укажите номер заказа из личного кабинета, чтобы узнать его статус и местонахождение.
                </p>
            </div>
        @endif
    </div>
<script>
var trackingFill = document.querySelector('[data-fill]');
if (trackingFill) {
    trackingFill.style.width = trackingFill.getAttribute('data-fill');
}
</script>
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
                    <a href="{{ route('tracking') }}" class="footer_link">Трекинг</a>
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
