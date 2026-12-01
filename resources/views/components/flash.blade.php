@if (session('success'))
    <div {{ $attributes->merge(['class' => 'mb-4 rounded-md bg-green-50 p-4 text-sm font-medium text-green-800']) }}>
        {{ session('success') }}
    </div>
@endif
