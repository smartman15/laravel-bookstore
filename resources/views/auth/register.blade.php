<x-layout>
    <h1>{{ __('messages.register') }}</h1>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 12px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div style="margin-bottom: 8px;">
            <label for="name">{{ __('messages.name') }}</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
        </div>

        <div style="margin-bottom: 8px;">
            <label for="email">{{ __('messages.email') }}</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div style="margin-bottom: 8px;">
            <label for="password">{{ __('messages.password') }}</label><br>
            <input type="password" id="password" name="password" required>
        </div>

        <div style="margin-bottom: 12px;">
            <label for="password_confirmation">{{ __('messages.confirm_password') }}</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <button type="submit">{{ __('messages.register') }}</button>
    </form>

    <p>{{ __('messages.have_account') }} <a href="{{ route('login') }}">{{ __('messages.login_here') }}</a></p>
</x-layout>
