<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $arraunlaria->izena }} {{ $arraunlaria->abizenak }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col gap-6 sm:flex-row">
                <div class="shrink-0">
                    @if ($arraunlaria->argazkia)
                        <img src="{{ Storage::url($arraunlaria->argazkia) }}" alt="{{ $arraunlaria->izena }}" class="w-48 rounded object-cover shadow">
                    @else
                        <div class="flex h-48 w-48 items-center justify-center rounded bg-gray-100 text-gray-400">Argazkirik ez</div>
                    @endif
                </div>

                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="font-medium text-gray-500">Kluba</dt>
                        <dd class="text-gray-900">
                            {{ $arraunlaria->kluba?->izena ?? 'Librea' }}
                            @if ($arraunlaria->kluba?->herria)
                                <span class="text-gray-500">({{ $arraunlaria->kluba->herria }})</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Kategoria</dt>
                        <dd class="text-gray-900">{{ $arraunlaria->kategoria?->izena ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Lizentzia</dt>
                        <dd class="text-gray-900">{{ $arraunlaria->lizentzia }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Jaiotze-data</dt>
                        <dd class="text-gray-900">{{ $arraunlaria->jaiotze_data->format('Y/m/d') }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Pisua</dt>
                        <dd class="text-gray-900">{{ number_format($arraunlaria->pisua, 2, ',', '.') }} kg</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Aldea</dt>
                        <dd class="text-gray-900">{{ ucfirst($arraunlaria->aldea->value) }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Aktibo</dt>
                        <dd class="text-gray-900">{{ $arraunlaria->aktibo ? 'Bai' : 'Ez' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-4">
                <a href="{{ route('arraunlariak.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Arraunlarien zerrendara itzuli</a>
            </div>
        </div>
    </div>
</x-app-layout>
