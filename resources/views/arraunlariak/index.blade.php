<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Arraunlariak
            </h2>

            @if (auth()->user()->role === \App\Enums\Role::Admin)
                <a href="{{ route('arraunlariak.create') }}">
                    <x-primary-button type="button">Arraunlari berria</x-primary-button>
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Argazkia</th>
                            <th class="px-6 py-3">Izen-abizenak</th>
                            <th class="px-6 py-3">Kluba</th>
                            <th class="px-6 py-3">Kategoria</th>
                            <th class="px-6 py-3">Aldea</th>
                            <th class="px-6 py-3">Ekintzak</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($arraunlariak as $arraunlaria)
                            <tr>
                                <td class="px-6 py-4 text-gray-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4">
                                    @if ($arraunlaria->argazkia)
                                        <img src="{{ Storage::url($arraunlaria->argazkia) }}" alt="{{ $arraunlaria->izena }}" class="h-12 w-12 rounded-full object-cover">
                                    @else
                                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-xs text-gray-400">—</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <a href="{{ route('arraunlariak.show', $arraunlaria) }}" class="hover:underline">{{ $arraunlaria->izena }} {{ $arraunlaria->abizenak }}</a>
                                    @unless ($arraunlaria->aktibo)
                                        <span class="ms-2 rounded bg-yellow-100 px-2 py-0.5 text-xs text-yellow-800">Ez dago aktibo</span>
                                    @endunless
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $arraunlaria->kluba?->izena ?? 'Librea' }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $arraunlaria->kategoria?->izena }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ ucfirst($arraunlaria->aldea->value) }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if (auth()->user()->role === \App\Enums\Role::Admin)
                                            <a href="{{ route('arraunlariak.edit', $arraunlaria) }}">
                                                <x-secondary-button>Editatu</x-secondary-button>
                                            </a>
                                            <form method="POST" action="{{ route('arraunlariak.destroy', $arraunlaria) }}" onsubmit="return confirm('Ziur arraunlaria ezabatu nahi duzula?')">
                                                @csrf
                                                @method('DELETE')
                                                <x-danger-button>Ezabatu</x-danger-button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">Ez dago arraunlaririk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
