<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editatu: {{ $arraunlaria->izena }} {{ $arraunlaria->abizenak }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('arraunlariak.update', $arraunlaria) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    @include('arraunlariak.partials.form', ['arraunlaria' => $arraunlaria])

                    <div class="flex items-center gap-4">
                        <x-primary-button>Eguneratu</x-primary-button>
                        <a href="{{ route('arraunlariak.index') }}" class="text-sm text-gray-600 hover:underline">Utzi</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
