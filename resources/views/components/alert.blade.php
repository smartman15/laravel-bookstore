@if (session('success'))
    <div class="mb-6 rounded-xl border border-emerald-300 bg-emerald-50/90 px-4 py-3 text-sm text-emerald-900 shadow-sm">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-6 rounded-xl border border-red-300 bg-red-50/90 px-4 py-3 text-sm text-red-900 shadow-sm">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-300 bg-red-50/90 px-4 py-3 text-sm text-red-900 shadow-sm">
        <strong class="font-semibold">{{ __('messages.error_occurred') }}</strong>
        <ul class="mt-1.5 list-disc list-inside space-y-0.5 text-xs">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif