<nav style="display: flex; gap: 12px; align-items: center; margin-bottom: 16px;">
    <a href="/">{{ __('messages.home') }}</a>
    <a href="/books">{{ __('messages.books') }}</a>

    @if (auth()->check() && auth()->user()->isAdmin())
        <a href="/categories">{{ __('messages.categories') }}</a>
        <a href="/authors">{{ __('messages.authors') }}</a>
    @endif

    <span style="margin-left: auto; display: flex; gap: 12px; align-items: center;">
        <span>
            <a href="{{ route('lang.switch', 'id') }}" style="{{ app()->getLocale() === 'id' ? 'font-weight: bold;' : '' }}">Indonesia</a>
            |
            <a href="{{ route('lang.switch', 'en') }}" style="{{ app()->getLocale() === 'en' ? 'font-weight: bold;' : '' }}">English</a>
        </span>

        @auth
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit">{{ __('messages.logout') }}</button>
            </form>
        @else
            <a href="{{ route('login') }}">{{ __('messages.login') }}</a>
            <a href="{{ route('register') }}">{{ __('messages.register') }}</a>
        @endauth
    </span>
</nav>
