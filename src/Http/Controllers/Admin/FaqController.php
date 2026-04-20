<?php

/**
 * FAQ Manager - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Faq\Http\Controllers\Admin;

use Contensio\Faq\Models\FaqItem;
use Contensio\Faq\Models\FaqSet;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class FaqController extends Controller
{
    public function index()
    {
        $sets = FaqSet::withCount('items')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        return view('contensio-faq::admin.index', compact('sets'));
    }

    public function create()
    {
        return view('contensio-faq::admin.form', ['faqSet' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $set = FaqSet::create([
            'title'       => $data['title'],
            'slug'        => FaqSet::generateSlug($data['title']),
            'description' => $data['description'],
            'sort_order'  => $data['sort_order'],
        ]);

        $this->syncItems($set, $data['items']);

        return redirect()->route('contensio-faq.index')->with('success', 'FAQ set created.');
    }

    public function edit(int $id)
    {
        $faqSet = FaqSet::with('items')->findOrFail($id);

        return view('contensio-faq::admin.form', compact('faqSet'));
    }

    public function update(Request $request, int $id)
    {
        $faqSet = FaqSet::findOrFail($id);
        $data   = $this->validated($request);

        $slug = $faqSet->title !== $data['title']
            ? FaqSet::generateSlug($data['title'], $faqSet->id)
            : $faqSet->slug;

        $faqSet->update([
            'title'       => $data['title'],
            'slug'        => $slug,
            'description' => $data['description'],
            'sort_order'  => $data['sort_order'],
        ]);

        $this->syncItems($faqSet, $data['items']);

        return redirect()->route('contensio-faq.index')->with('success', 'FAQ set updated.');
    }

    public function destroy(int $id)
    {
        $set = FaqSet::findOrFail($id);
        $set->items()->delete(); // delete items first (no FK cascade in shared table)
        $set->delete();

        return back()->with('success', 'FAQ set deleted.');
    }

    /* ── Private helpers ────────────────────────────────────────────────── */

    private function validated(Request $request): array
    {
        $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string|max:1000',
            'sort_order'       => 'nullable|integer|min:0|max:9999',
            'items'            => 'required|array|min:1',
            'items.*.question' => 'required|string|max:500',
            'items.*.answer'   => 'required|string|max:5000',
        ]);

        return [
            'title'       => strip_tags(trim($request->input('title'))),
            'description' => $request->filled('description') ? trim($request->input('description')) : null,
            'sort_order'  => (int) $request->input('sort_order', 0),
            'items'       => array_values(array_filter(
                $request->input('items', []),
                fn ($item) => ! empty(trim($item['question'] ?? '')) && ! empty(trim($item['answer'] ?? ''))
            )),
        ];
    }

    private function syncItems(FaqSet $set, array $items): void
    {
        $set->items()->delete();

        foreach ($items as $i => $item) {
            FaqItem::create([
                'faq_set_id' => $set->id,
                'question'   => strip_tags(trim($item['question'])),
                'answer'     => trim($item['answer']),
                'sort_order' => $i,
            ]);
        }
    }
}
