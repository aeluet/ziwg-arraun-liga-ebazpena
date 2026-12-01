<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div>
        <x-input-label for="izena" value="Izena" />
        <x-text-input id="izena" name="izena" type="text" class="mt-1 block w-full" :value="old('izena', $arraunlaria?->izena)" required autofocus />
        <x-input-error class="mt-2" :messages="$errors->get('izena')" />
    </div>

    <div>
        <x-input-label for="abizenak" value="Abizenak" />
        <x-text-input id="abizenak" name="abizenak" type="text" class="mt-1 block w-full" :value="old('abizenak', $arraunlaria?->abizenak)" required />
        <x-input-error class="mt-2" :messages="$errors->get('abizenak')" />
    </div>
</div>

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div>
        <x-input-label for="kluba_id" value="Kluba" />
        <select id="kluba_id" name="kluba_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="">-- Librea (klubik gabe) --</option>
            @foreach ($klubak as $kluba)
                <option value="{{ $kluba->id }}" @selected(old('kluba_id', $arraunlaria?->kluba_id) == $kluba->id)>{{ $kluba->izena }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('kluba_id')" />
    </div>

    <div>
        <x-input-label for="kategoria_id" value="Kategoria" />
        <select id="kategoria_id" name="kategoria_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            <option value="">-- Aukeratu kategoria --</option>
            @foreach ($kategoriak as $kategoria)
                <option value="{{ $kategoria->id }}" @selected(old('kategoria_id', $arraunlaria?->kategoria_id) == $kategoria->id)>{{ $kategoria->izena }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('kategoria_id')" />
    </div>
</div>

<div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
    <div>
        <x-input-label for="lizentzia" value="Lizentzia" />
        <x-text-input id="lizentzia" name="lizentzia" type="text" maxlength="10" class="mt-1 block w-full" :value="old('lizentzia', $arraunlaria?->lizentzia)" required />
        <x-input-error class="mt-2" :messages="$errors->get('lizentzia')" />
    </div>

    <div>
        <x-input-label for="jaiotze_data" value="Jaiotze-data" />
        <x-text-input id="jaiotze_data" name="jaiotze_data" type="date" class="mt-1 block w-full" :value="old('jaiotze_data', $arraunlaria?->jaiotze_data?->format('Y-m-d'))" required />
        <x-input-error class="mt-2" :messages="$errors->get('jaiotze_data')" />
    </div>

    <div>
        <x-input-label for="pisua" value="Pisua (kg)" />
        <x-text-input id="pisua" name="pisua" type="number" step="0.01" class="mt-1 block w-full" :value="old('pisua', $arraunlaria?->pisua)" required />
        <x-input-error class="mt-2" :messages="$errors->get('pisua')" />
    </div>
</div>

<div>
    <x-input-label value="Aldea" />
    <div class="mt-2 flex flex-wrap gap-6">
        @foreach (\App\Enums\Aldea::cases() as $aldea)
            <label class="inline-flex items-center">
                <input type="radio" name="aldea" value="{{ $aldea->value }}" class="border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('aldea', $arraunlaria?->aldea?->value) === $aldea->value)>
                <span class="ms-2 text-sm text-gray-700">{{ ucfirst($aldea->value) }}</span>
            </label>
        @endforeach
    </div>
    <x-input-error class="mt-2" :messages="$errors->get('aldea')" />
</div>

<div>
    <input type="hidden" name="aktibo" value="0">
    <label for="aktibo" class="inline-flex items-center">
        <input id="aktibo" name="aktibo" type="checkbox" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('aktibo', $arraunlaria?->aktibo ?? true))>
        <span class="ms-2 text-sm text-gray-600">Aktibo dago</span>
    </label>
    <x-input-error class="mt-2" :messages="$errors->get('aktibo')" />
</div>

<div>
    <x-input-label for="argazkia" value="Argazkia (irudia, gehienez 2 MB)" />
    @if ($arraunlaria?->argazkia)
        <img src="{{ Storage::url($arraunlaria->argazkia) }}" alt="{{ $arraunlaria->izena }}" class="mt-2 h-32 rounded object-cover">
        <p class="mt-1 text-xs text-gray-500">Irudi berri bat igotzen baduzu, oraingoa ordezkatuko da.</p>
    @endif
    <input id="argazkia" name="argazkia" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-700">
    <x-input-error class="mt-2" :messages="$errors->get('argazkia')" />
</div>
