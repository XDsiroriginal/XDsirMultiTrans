<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
    <title>Личный кабинет - MultiTrans</title>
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
        <a href="{{ route('profile') }}" class="header_login_button header_login_button_auth active">{{ Auth::user()->first_name }}</a>
        <form action="{{ route('logout') }}" method="POST" class="header_logout_form">
            @csrf
            <button type="submit" class="header_registration_button header_logout_button">Выйти</button>
        </form>
        <div class="burger">
            <img src="{{ asset('img/burger.png') }}" alt="Меню">
        </div>
    </div>
</header>

<main>
    <div class="page_container">

        @if (session('success'))
            <div class="profile_section_alert_success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="profile_section_alert_error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="profile_section_alert_error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <section class="profile_section_header_card">
            <div class="profile_section_user_left">
                <div class="profile_section_avatar_box">
                    <img src="{{ asset('img/user.png') }}" alt="Аватар">
                </div>
                <div class="profile_section_name_box">
                    <h1 class="profile_section_user_name">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h1>
                    <p class="profile_section_suite_tag">Ваш персональный номер клиента: <strong>#MT-{{ 10000 + Auth::user()->id }}</strong></p>
                </div>
            </div>

            <div class="profile_section_finance_right">
                <div class="profile_section_balance_block">
                    <span class="profile_section_balance_label">Текущий баланс:</span>
                    <span class="profile_section_balance_amount">{{ number_format(Auth::user()->money, 2, '.', ' ') }} ₽</span>
                </div>
                <div class="profile_section_finance_actions">
                    <button type="button" class="profile_section_topup_button" data-open-topup="1">+ Пополнить</button>
                    <a href="{{ route('order') }}" class="profile_section_order_button">+ Заказать выкуп</a>
                </div>
            </div>
        </section>

        @php
            $pendingOrders = $orders->where('status', 'pending');
            $pendingTotal = $pendingOrders->sum('rub_total');
            $currentMoney = (float)Auth::user()->money;
            $needsTopup = $pendingOrders->isNotEmpty() && ($currentMoney < $pendingTotal);
            $shortage = $needsTopup ? ($pendingTotal - $currentMoney) : 0;
        @endphp

        @if ($needsTopup)
            <div class="profile_section_alert_warning">
                <div class="profile_section_alert_warning_content">
                    <div class="profile_section_alert_warning_icon">
                        <img src="{{ asset('img/icon-warning.svg') }}" alt="" width="22" height="22">
                    </div>
                    <div>
                        <h4 class="profile_section_alert_warning_title">Пополните баланс для начала работы по заказам</h4>
                        <p class="profile_section_alert_warning_text">
                            Для выкупа товаров по вашим заявкам необходимо <strong>{{ number_format($pendingTotal, 2, '.', ' ') }} ₽</strong>. Не хватает: <strong class="profile_section_alert_warning_strong">{{ number_format($shortage, 2, '.', ' ') }} ₽</strong> (текущий баланс: {{ number_format($currentMoney, 2, '.', ' ') }} ₽). Пополните счёт, чтобы менеджер приступил к выкупу.
                        </p>
                    </div>
                </div>
                <button type="button" class="profile_section_alert_warning_button" data-open-topup="{{ ceil($shortage) }}">
                    + Пополнить на {{ number_format($shortage, 2, '.', ' ') }} ₽
                </button>
            </div>
        @endif

        <section class="profile_section_stats_grid">
            <div class="profile_section_stat_card">
                <span class="profile_section_stat_num">{{ $orders->where('status', 'pending')->count() }}</span>
                <span class="profile_section_stat_title">Ожидают выкупа</span>
            </div>
            <div class="profile_section_stat_card">
                <span class="profile_section_stat_num profile_section_stat_accent">{{ $orders->where('status', 'purchased')->count() }}</span>
                <span class="profile_section_stat_title">Выкуплено</span>
            </div>
            <div class="profile_section_stat_card">
                <span class="profile_section_stat_num">{{ $orders->where('status', 'delivered')->count() }}</span>
                <span class="profile_section_stat_title">Доставлено посылок</span>
            </div>
            <div class="profile_section_stat_card">
                <span class="profile_section_stat_num">{{ $orders->count() }}</span>
                <span class="profile_section_stat_title">Всего заказов</span>
            </div>
        </section>

        <section class="profile_section_main_grid">

            <div class="profile_section_parcels_panel">
                <div class="profile_section_panel_top_row">
                    <div class="profile_section_tabs_nav">
                        <button type="button" class="profile_section_tab_button active" id="tab-btn-orders" data-profile-tab="orders">
                            Заказы и посылки ({{ $orders->count() }})
                        </button>
                        <button type="button" class="profile_section_tab_button" id="tab-btn-transactions" data-profile-tab="transactions">
                            История операций ({{ $transactions->count() }})
                        </button>
                    </div>
                    <div class="profile_section_panel_actions">
                        <a href="{{ route('order') }}" class="profile_section_action_button" id="action-order-btn">+ Заявка на выкуп</a>
                        <button type="button" class="profile_section_action_button profile_section_tab_action_hidden" id="action-topup-btn" data-open-topup="1">+ Пополнить</button>
                    </div>
                </div>

                <div id="panel-orders-content">
                    @forelse ($orders as $order)
                        <div class="profile_section_parcel_item">
                            <div class="profile_section_parcel_info_left">
                                <div class="profile_section_parcel_icon">
                                    <img src="{{ asset('img/box.png') }}" alt="Посылка">
                                </div>
                                <div>
                                    <h4 class="profile_section_parcel_title_text">
                                        Заказ #{{ 1000 + $order->id }} - {{ $order->product_name }}
                                    </h4>
                                    <p class="profile_section_parcel_desc_text">
                                        {{ $order->price }} {{ $order->currency }} × {{ $order->quantity }} шт. • Итого к оплате: <strong>{{ number_format($order->rub_total, 2, '.', ' ') }} ₽</strong>
                                        @if ($order->status === 'pending' && $currentMoney < $order->rub_total)
                                            <span class="profile_section_parcel_shortage_warning">Недостаточно средств на балансе для выкупа</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="profile_section_parcel_actions_right">
                                @if ($order->status === 'pending')
                                    <span class="profile_section_status_pending">Ожидает выкупа</span>
                                @elseif ($order->status === 'purchased')
                                    <span class="profile_section_status_purchased">Выкуплен</span>
                                @elseif ($order->status === 'delivered')
                                    <span class="profile_section_status_delivered">Вручено</span>
                                @elseif ($order->status === 'shipped')
                                    <span class="profile_section_status_purchased">отправлен</span>
                                @elseif ($order->status === 'warehouse')
                                    <span class="profile_section_status_purchased">на складе</span>
                                @else
                                    <span class="profile_section_parcel_badge">{{ $order->status }}</span>
                                @endif
                                <div class="profile_section_parcel_buttons_group">
                                    <a href="{{ route('tracking', ['query' => 1000 + $order->id]) }}" class="profile_section_parcel_button profile_section_parcel_button_primary">Трекинг</a>
                                    <a href="{{ $order->product_url }}" target="_blank" rel="noopener noreferrer" class="profile_section_parcel_button profile_section_parcel_button_outline">Товар ↗</a>
                                    @if ($order->status === 'pending')
                                        <form action="{{ route('order.cancel', $order) }}" method="POST" data-confirm="Отменить заказ #{{ 1000 + $order->id }}?" class="profile_section_parcel_form">
                                            @csrf
                                            <button type="submit" class="profile_section_parcel_button profile_section_parcel_button_outline profile_section_parcel_cancel">Отменить</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="profile_section_empty_card">
                            <p class="profile_section_empty_title">У вас пока нет активных заказов</p>
                            <p class="profile_section_empty_text">Отправьте ссылку на товар из зарубежного магазина, и мы рассчитаем стоимость выкупа.</p>
                            <a href="{{ route('order') }}" class="profile_section_empty_button_action">Создать первую заявку</a>
                        </div>
                    @endforelse

                    <div class="profile_section_promo_card">
                        <p class="profile_section_promo_title">Купили товар сами в зарубежном магазине?</p>
                        <p class="profile_section_promo_text">Используйте адреса наших складов в США, Китае или Индии для прямой доставки покупок.</p>
                        <a href="{{ route('warehouses') }}" class="profile_section_promo_button">Посмотреть адреса складов</a>
                    </div>
                </div>

                <div id="panel-transactions-content" class="profile_section_panel_content_hidden">
                    @forelse ($transactions as $tx)
                        <div class="profile_section_tx_item">
                            <div class="profile_section_tx_info_left">
                                <div class="profile_section_tx_icon_box {{ $tx['is_income'] ? 'profile_section_tx_icon_income' : 'profile_section_tx_icon_expense' }}">
                                    @if ($tx['is_income'])
                                        <img src="{{ asset('img/paper-money-two.png') }}" class="profile_section_tx_icon_img" alt="Пополнение">
                                    @else
                                        <img src="{{ asset('img/buy.png') }}" class="profile_section_tx_icon_img" alt="Списание">
                                    @endif
                                </div>
                                <div>
                                    <h4 class="profile_section_tx_title">{{ $tx['title'] }}</h4>
                                    <p class="profile_section_tx_meta">
                                        {{ $tx['date'] ? $tx['date']->format('d.m.Y, H:i') : 'Дата не указана' }} • <span>{{ $tx['reference'] }}</span>
                                    </p>
                                </div>
                            </div>

                            <div class="profile_section_tx_actions_right">
                                <div class="profile_section_tx_amount {{ $tx['is_income'] ? 'profile_section_tx_amount_income' : 'profile_section_tx_amount_expense' }}">
                                    {{ $tx['is_income'] ? '+' : '-' }}{{ number_format($tx['amount'], 2, '.', ' ') }} ₽
                                </div>
                                <span class="{{ $tx['is_income'] ? ($tx['status_key'] === 'completed' ? 'profile_section_status_delivered' : 'profile_section_status_pending') : 'profile_section_status_purchased' }}">
                                    {{ $tx['status'] }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="profile_section_empty_card">
                            <p class="profile_section_empty_title">История операций пуста</p>
                            <p class="profile_section_empty_text">Здесь будут отображаться пополнения баланса через СБП и списания за выкуп товаров.</p>
                            <button type="button" class="profile_section_empty_button_action" data-open-topup="1">Пополнить баланс</button>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="profile_section_warehouse_sidebar">
                <div class="profile_section_row">
                    <h3 class="profile_section_title">Ваши склады</h3>
                    <a href="{{ route('warehouses') }}" class="profile_section_link">Все склады →</a>
                </div>

                <div class="profile_section_warehouse_card">
                    <div class="profile_section_row">
                        <strong class="profile_section_value"><img src="{{ asset('img/america-flag.png') }}" class="flag_icon_sm" alt="США"> США (Делавэр)</strong>
                        <span class="profile_section_badge">0% tax</span>
                    </div>
                    <p class="profile_section_text">
                        Full Name: {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}<br>
                        Address: 1515 N DuPont Hwy, Suite #MT-{{ 10000 + Auth::user()->id }}<br>
                        City: New Castle, DE 19720<br>
                        Phone: +1 (302) 414-8890
                    </p>
                    <a href="{{ route('warehouses') }}" class="profile_section_button_small">Все данные адреса</a>
                </div>

                <div class="profile_section_warehouse_card">
                    <div class="profile_section_row">
                        <strong class="profile_section_value"><img src="{{ asset('img/china_price_flag.png') }}" class="flag_icon_sm" alt="Китай"> Китай (Гуанчжоу)</strong>
                        <span class="profile_section_badge_plain">Guangzhou</span>
                    </div>
                    <p class="profile_section_text">
                        收件人: MultiTrans (MT-{{ 10000 + Auth::user()->id }}) {{ Auth::user()->first_name }}<br>
                        广东省 广州市 白云区 鹤龙街道鹤边路88号<br>
                        Postcode: 510440 • Tel: +86 138 2619 4482
                    </p>
                    <a href="{{ route('warehouses') }}" class="profile_section_button_small">Все данные адреса</a>
                </div>

                <div class="profile_section_warehouse_card">
                    <strong class="profile_section_form_title">Данные профиля</strong>
                    <form action="{{ route('profile.update') }}" method="POST" class="profile_section_form">
                        @csrf
                        <div>
                            <label class="form_label profile_section_form_label" for="profile-first-name">Имя</label>
                            <input type="text" name="first_name" id="profile-first-name" class="input_field" value="{{ old('first_name', Auth::user()->first_name) }}" required>
                        </div>
                        <div>
                            <label class="form_label profile_section_form_label" for="profile-last-name">Фамилия</label>
                            <input type="text" name="last_name" id="profile-last-name" class="input_field" value="{{ old('last_name', Auth::user()->last_name) }}">
                        </div>
                        <div>
                            <label class="form_label profile_section_form_label" for="profile-email">Email</label>
                            <input type="email" name="email" id="profile-email" class="input_field" value="{{ old('email', Auth::user()->email) }}" required>
                        </div>
                        <div>
                            <label class="form_label profile_section_form_label" for="profile-phone">Телефон</label>
                            <input type="text" name="phone" id="profile-phone" class="input_field" value="{{ old('phone', Auth::user()->phone) }}" required>
                        </div>
                        <div>
                            <label class="form_label profile_section_form_label" for="profile-adres">Адрес доставки</label>
                            <input type="text" name="adres" id="profile-adres" class="input_field" value="{{ old('adres', Auth::user()->adres) }}">
                        </div>
                        <button type="submit" class="profile_section_form_button">Сохранить</button>
                    </form>
                </div>

                <div class="profile_section_warehouse_card">
                    <strong class="profile_section_form_title">Смена пароля</strong>
                    <form action="{{ route('profile.password') }}" method="POST" class="profile_section_form">
                        @csrf
                        <div>
                            <label class="form_label profile_section_form_label" for="current-password">Текущий пароль</label>
                            <input type="password" name="current_password" id="current-password" class="input_field" required>
                        </div>
                        <div>
                            <label class="form_label profile_section_form_label" for="new-password">Новый пароль</label>
                            <input type="password" name="password" id="new-password" class="input_field" minlength="8" pattern="(?=.*[A-Za-zА-Яа-яЁё]).*(?=.*\d).{8,}" title="Минимум 8 символов, должен содержать буквы и цифры" required>
                            <p class="profile_section_form_note">Минимум 8 символов, буквы и цифры</p>
                        </div>
                        <div>
                            <label class="form_label profile_section_form_label" for="new-password-confirmation">Подтверждение пароля</label>
                            <input type="password" name="password_confirmation" id="new-password-confirmation" class="input_field" minlength="8" required>
                        </div>
                        <button type="submit" class="profile_section_form_button_outline">Обновить пароль</button>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <div id="topup-modal" class="profile_section_modal_backdrop profile_section_modal_backdrop_wrap">
        <div class="profile_section_modal_card">
            <div class="profile_section_modal_header">
                <h3 class="profile_section_modal_title" id="topup-modal-title">Пополнение баланса</h3>
                <button type="button" class="profile_section_modal_close" id="topup-modal-close">&times;</button>
            </div>

            <div id="topup-form-step">
                <form id="topup-form">
                    @csrf
                    <div class="form_group profile_section_modal_form_group">
                        <label class="form_label" for="topup-amount">Сумма пополнения (₽)</label>
                        <input type="number" name="amount" id="topup-amount" class="input_field" value="1000" min="10" max="100000000" step="any" required>
                    </div>
                    <div class="profile_section_quick_amounts_row profile_section_modal_quick_amounts">
                        <button type="button" class="profile_section_chip_button" data-topup-amount="1000">1 000 ₽</button>
                        <button type="button" class="profile_section_chip_button" data-topup-amount="3000">3 000 ₽</button>
                        <button type="button" class="profile_section_chip_button" data-topup-amount="5000">5 000 ₽</button>
                        <button type="button" class="profile_section_chip_button" data-topup-amount="10000">10 000 ₽</button>
                    </div>
                    <div class="profile_section_payment_method_box profile_section_modal_payment_method">
                        <label class="radio_label profile_section_modal_radio">
                            <input type="radio" name="method" value="sbp" checked>
                            <span>Система быстрых платежей (СБП 0%)</span>
                        </label>
                    </div>
                    <button type="submit" id="topup-submit-btn" class="profile_section_modal_submit">Пополнить счёт</button>
                </form>
            </div>

            <div id="topup-qr-step" class="profile_section_modal_qr">
                <div class="profile_section_modal_qr_amount">
                    <span class="profile_section_modal_qr_label">К оплате:</span>
                    <div id="qr-amount-val" class="profile_section_modal_qr_value">0.00 ₽</div>
                </div>

                <div class="profile_section_modal_qr_box">
                    <img id="qr-image" src="" alt="QR-код оплаты" class="profile_section_modal_qr_image">
                </div>

                <p class="profile_section_modal_qr_text">
                    Отсканируйте QR-код в мобильном приложении банка для завершения оплаты
                </p>

                <div class="profile_section_modal_qr_actions">
                    <a id="qr-test-link" href="#" target="_blank" class="profile_section_modal_qr_link">
                        Перейти к оплате
                    </a>
                    <button type="button" class="profile_section_modal_qr_reset" id="topup-reset-btn">
                        Выбрать другую сумму
                    </button>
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

<script>
    function closeTopupModal() {
        document.getElementById('topup-modal').style.display = 'none';
        resetTopupModal();
    }

    function openTopupModal(amount) {
        var modal = document.getElementById('topup-modal');
        if (!modal) { return; }
        modal.style.display = 'flex';
        if (amount) {
            var input = document.getElementById('topup-amount');
            if (input) { input.value = amount; }
        }
    }

    function resetTopupModal() {
        document.getElementById('topup-form-step').style.display = 'block';
        document.getElementById('topup-qr-step').style.display = 'none';
        document.getElementById('topup-submit-btn').disabled = false;
        document.getElementById('topup-submit-btn').innerText = 'Оплатить сейчас';
        document.getElementById('topup-modal-title').innerText = 'Пополнение баланса';
        document.getElementById('topup-amount').value = '1000';
    }

    function handleTopupSubmit(e) {
        e.preventDefault();

        const form = e.target;
        const amount = document.getElementById('topup-amount').value;
        const btn = document.getElementById('topup-submit-btn');

        btn.disabled = true;
        btn.innerText = 'Генерация QR-кода...';

        fetch('{{ route("balance.topup") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ amount: amount })
        })
        .then(async function(response) {
            const data = await response.json();

            if (!response.ok) {
                let errorMsg = 'Ошибка при создании платежа.';
                if (data && data.message) errorMsg = data.message;
                if (data && data.errors) {
                    errorMsg = Object.values(data.errors).flat().join('
');
                }
                alert(errorMsg);
                btn.disabled = false;
                btn.innerText = 'Оплатить сейчас';
                return;
            }

            const rubAmount = parseFloat(data.amount).toLocaleString('ru-RU', { minimumFractionDigits: 2 });
            document.getElementById('qr-amount-val').innerText = rubAmount + ' ₽';
            document.getElementById('qr-image').src = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' + encodeURIComponent(data.qr_payload);
            document.getElementById('qr-test-link').href = data.confirm_url;

            document.getElementById('topup-form-step').style.display = 'none';
            document.getElementById('topup-qr-step').style.display = 'block';
            document.getElementById('topup-modal-title').innerText = 'Оплата по СБП';
        })
        .catch(function() {
            alert('Сетевая ошибка. Попробуйте еще раз.');
            btn.disabled = false;
            btn.innerText = 'Оплатить сейчас';
        });
    }

    function switchProfileTab(tab) {
        const isOrders = (tab === 'orders');
        document.getElementById('panel-orders-content').style.display = isOrders ? 'block' : 'none';
        document.getElementById('panel-transactions-content').style.display = isOrders ? 'none' : 'block';

        document.getElementById('tab-btn-orders').classList.toggle('active', isOrders);
        document.getElementById('tab-btn-transactions').classList.toggle('active', !isOrders);

        document.getElementById('action-order-btn').style.display = isOrders ? 'inline-flex' : 'none';
        document.getElementById('action-topup-btn').style.display = isOrders ? 'none' : 'inline-flex';
    }

    document.querySelectorAll('[data-open-topup]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var val = btn.getAttribute('data-open-topup');
            openTopupModal(val && val !== '1' ? val : null);
        });
    });

    document.querySelectorAll('[data-profile-tab]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            switchProfileTab(btn.getAttribute('data-profile-tab'));
        });
    });

    document.querySelectorAll('[data-topup-amount]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var input = document.getElementById('topup-amount');
            if (input) { input.value = btn.getAttribute('data-topup-amount'); }
        });
    });

    var topupBackdrop = document.getElementById('topup-modal');
    if (topupBackdrop) {
        topupBackdrop.addEventListener('click', function(event) {
            if (event.target === topupBackdrop) { closeTopupModal(); }
        });
    }

    var topupClose = document.getElementById('topup-modal-close');
    if (topupClose) { topupClose.addEventListener('click', closeTopupModal); }

    var topupForm = document.getElementById('topup-form');
    if (topupForm) { topupForm.addEventListener('submit', handleTopupSubmit); }

    var topupReset = document.getElementById('topup-reset-btn');
    if (topupReset) { topupReset.addEventListener('click', resetTopupModal); }

    document.querySelectorAll('form[data-confirm]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            var msg = form.getAttribute('data-confirm') || 'Подтвердите действие';
            if (!confirm(msg)) { e.preventDefault(); }
        });
    });
</script>

</body>
</html>
