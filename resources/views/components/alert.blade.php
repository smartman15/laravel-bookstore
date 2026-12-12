@if (session('success'))
    <div style="color: green; background-color: #e6ffed; border: 1px solid #b7eb8f; padding: 10px; margin-bottom: 12px; border-radius: 4px;">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div style="color: #cf1322; background-color: #fff1f0; border: 1px solid #ffa39e; padding: 10px; margin-bottom: 12px; border-radius: 4px;">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div style="color: #cf1322; background-color: #fff1f0; border: 1px solid #ffa39e; padding: 10px; margin-bottom: 12px; border-radius: 4px;">
        <strong>{{ __('messages.error_occurred') }}</strong>
        <ul style="margin: 6px 0 0 18px; padding: 0;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
