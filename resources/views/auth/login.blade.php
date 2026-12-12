<x-layout>
    <h1>{{ __('messages.login') }}</h1>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 12px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div style="margin-bottom: 8px;">
            <label for="email">{{ __('messages.email') }}</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div style="margin-bottom: 8px;">
            <label for="password">{{ __('messages.password') }}</label><br>
            <input type="password" id="password" name="password" required>
        </div>

        <div style="margin-bottom: 12px;">
            <label>
                <input type="checkbox" name="remember"> {{ __('messages.remember_me') }}
            </label>
        </div>

        <button type="submit">{{ __('messages.login') }}</button>
    </form>

    <p>{{ __('messages.no_account') }} <a href="{{ route('register') }}">{{ __('messages.register_here') }}</a></p>
</x-layout>
