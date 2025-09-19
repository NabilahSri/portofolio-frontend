<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="#" class="nav-logo">
            Bill<span>.</span>
        </a>
        <ul class="nav-menu" id="nav-menu">
            <li class="nav-item">
                <a href="#home" class="nav-link active">{{ __('home.home') }}</a>
            </li>
            <li class="nav-item">
                <a href="#about" class="nav-link">{{ __('home.about') }}</a>
            </li>
            <li class="nav-item">
                <a href="#services" class="nav-link">{{ __('home.services') }}</a>
            </li>
            <li class="nav-item">
                <a href="#clients" class="nav-link">{{ __('home.clients') }}</a>
            </li>
            <li class="nav-item">
                <a href="#portfolio" class="nav-link">{{ __('home.portofolio') }}</a>
            </li>
            <li class="nav-item">
                <a href="#contact" class="nav-link">{{ __('home.contact') }}</a>
            </li>
            <li class="nav-item">

            </li>
        </ul>

        <div class="language-switcher">
            <a href="{{ route('switch.lang', 'id') }}">
                <button class="language-option {{ session('locale') == 'id' ? 'active' : '' }}"
                    id="id-lang">ID</button>
            </a>
            <a href="{{ route('switch.lang', 'en') }}">
                <button class="language-option {{ session('locale') == 'en' || !session('locale') ? 'active' : '' }}"
                    id="en-lang">EN</button>
            </a>
        </div>

        <button class="hamburger" id="hamburger">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</nav>
