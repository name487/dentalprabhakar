<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Treatment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        return view('catalog.index', [
            'medicines' => Medicine::orderBy('name')->get(),
            'treatments' => Treatment::orderBy('name')->get(),
        ]);
    }

    public function create(string $type): View
    {
        return view('catalog.form', ['type' => $type, 'item' => $this->newItem($type)]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $item = $this->newItem($type);
        $item->fill($this->validated($request, $item))->save();

        return redirect()->route('catalog.index')->with('status', $item->name.' added.');
    }

    public function edit(string $type, int $id): View
    {
        return view('catalog.form', ['type' => $type, 'item' => $this->newItem($type)->newQuery()->findOrFail($id)]);
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        $item = $this->newItem($type)->newQuery()->findOrFail($id);
        $item->update($this->validated($request, $item));

        return redirect()->route('catalog.index')->with('status', $item->name.' updated.');
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        $item = $this->newItem($type)->newQuery()->findOrFail($id);
        $item->delete();

        return redirect()->route('catalog.index')->with('status', $item->name.' deleted.');
    }

    private function newItem(string $type): Medicine|Treatment
    {
        return $type === 'medicines' ? new Medicine : new Treatment;
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, Medicine|Treatment $item): array
    {
        $name = ['required', 'string', 'max:255', Rule::unique($item->getTable())->ignore($item)];

        return $request->validate($item instanceof Treatment
            ? ['name' => $name, 'price' => ['required', 'integer', 'between:0,1000000']]
            : [
                'name' => $name,
                'dose' => ['nullable', 'string', 'max:255'],
                'frequency' => ['nullable', 'string', 'max:255'],
                'duration' => ['nullable', 'string', 'max:255'],
            ]);
    }
}
