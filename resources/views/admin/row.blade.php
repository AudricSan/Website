<fieldset data-row class="tile bg-white">
    <div class="grid gap-4 sm:grid-cols-2">
        @foreach ($definition['fields'] as $name => $field)
            <label class="flex flex-col gap-2 text-sm font-bold text-ink {{ $field['type'] === 'textarea' ? 'sm:col-span-2' : '' }}">
                {{ $field['label'] }}{{ $field['required'] ? ' *' : '' }}
                @if ($field['type'] === 'checkbox')
                    <input type="hidden" name="items[{{ $index }}][{{ $name }}]" value="0">
                    <input type="checkbox" name="items[{{ $index }}][{{ $name }}]" value="1" @checked(($item[$name] ?? '') === '1') class="h-5 w-5">
                @elseif ($field['type'] === 'textarea')
                    <textarea name="items[{{ $index }}][{{ $name }}]" rows="3" class="{{ $inputClass }}">{{ $item[$name] ?? '' }}</textarea>
                @else
                    <input type="text" name="items[{{ $index }}][{{ $name }}]" value="{{ $item[$name] ?? '' }}" class="{{ $inputClass }}">
                @endif
            </label>
        @endforeach
    </div>
    <button type="button" data-remove-row class="mt-4 text-sm font-bold text-muted underline hover:text-ink">Supprimer</button>
</fieldset>
