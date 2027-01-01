<?php

namespace App\Http\Controllers;

use App\Support\ContentSections;
use App\Support\PortfolioData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminContentController extends Controller
{
    public function index(): View
    {
        return view('admin.index', ['sections' => ContentSections::all()]);
    }

    public function edit(string $section): View
    {
        $definition = ContentSections::all()[$section];

        $items = array_map(function (array $item) use ($definition): array {
            foreach ($definition['fields'] as $name => $field) {
                $value = $item[$name] ?? '';
                $item[$name] = match (true) {
                    $field['type'] === 'checkbox' => $value ? '1' : '0',
                    is_array($value) => implode(', ', $value),
                    default => (string) $value,
                };
            }

            return $item;
        }, PortfolioData::get($section));

        return view('admin.edit', [
            'section' => $section,
            'definition' => $definition,
            'items' => old('items', $items),
        ]);
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        $fields = ContentSections::all()[$section]['fields'];

        // Les lignes entièrement vides (ajoutées par erreur) sont ignorées ; une case à cocher ne compte pas.
        $checkboxes = array_keys(array_filter($fields, fn (array $field): bool => $field['type'] === 'checkbox'));
        $rows = array_values(array_filter(
            (array) $request->input('items', []),
            fn ($row) => is_array($row) && count(array_filter(array_diff_key($row, array_flip($checkboxes)), fn ($v) => trim((string) $v) !== '')) > 0,
        ));
        $request->merge(['items' => $rows]);

        $rules = ['items' => ['array', 'max:50']];
        foreach ($fields as $name => $field) {
            $rules["items.*.$name"] = $field['type'] === 'checkbox'
                ? ['nullable', 'in:0,1']
                : [$field['required'] ? 'required' : 'nullable', 'string', 'max:'.($field['type'] === 'textarea' ? 1000 : 255)];
        }

        $validated = $request->validate($rules, [], $this->attributeNames($fields));

        $items = array_map(function (array $row) use ($fields): array {
            $item = [];
            foreach ($fields as $name => $field) {
                $value = trim((string) ($row[$name] ?? ''));
                $item[$name] = match ($field['type']) {
                    'list' => array_values(array_filter(array_map('trim', explode(',', $value)), fn ($v) => $v !== '')),
                    'checkbox' => $value === '1',
                    default => $value,
                };
            }

            return $item;
        }, $validated['items'] ?? []);

        PortfolioData::save($section, $items);

        return redirect()->route('admin.edit', $section)->with('status', 'Modifications enregistrées.');
    }

    public function reset(string $section): RedirectResponse
    {
        PortfolioData::reset($section);

        return redirect()->route('admin.edit', $section)->with('status', 'Valeurs d’origine rétablies.');
    }

    /**
     * @param  array<string, array{label: string}>  $fields
     * @return array<string, string>
     */
    private function attributeNames(array $fields): array
    {
        $names = [];
        foreach ($fields as $name => $field) {
            $names["items.*.$name"] = mb_strtolower($field['label']);
        }

        return $names;
    }
}
