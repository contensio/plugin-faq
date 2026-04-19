@php
    use Contensio\Faq\Models\FaqSet;

    $faqSet = null;

    if (isset($faqSetId)) {
        try { $faqSet = FaqSet::with('items')->find((int) $faqSetId); } catch (\Throwable) {}
    } elseif (isset($faqSetSlug)) {
        try { $faqSet = FaqSet::with('items')->where('slug', $faqSetSlug)->first(); } catch (\Throwable) {}
    }

    if (! $faqSet || $faqSet->items->isEmpty()) { return; }
@endphp

<div class="faq-widget" x-data="{ open: null }">

    @if($faqSet->title)
    <h3 class="text-xl font-bold text-ink-900 mb-2">{{ $faqSet->title }}</h3>
    @endif

    @if($faqSet->description)
    <p class="text-base text-ink-600 mb-5">{{ $faqSet->description }}</p>
    @endif

    <div class="divide-y divide-gray-200 border border-gray-200 rounded-xl overflow-hidden">
        @foreach($faqSet->items as $item)
        <div x-data>
            <button type="button"
                    @click="$parent.open = $parent.open === {{ $loop->index }} ? null : {{ $loop->index }}"
                    class="w-full flex items-center justify-between gap-4 px-5 py-4 text-left bg-white hover:bg-gray-50 transition-colors focus:outline-none">
                <span class="text-base font-semibold text-ink-900 leading-snug">{{ $item->question }}</span>
                <span class="shrink-0 text-gray-400 transition-transform duration-200"
                      :class="{ 'rotate-180': $parent.open === {{ $loop->index }} }">
                    <i class="bi bi-chevron-down text-sm"></i>
                </span>
            </button>

            <div x-show="$parent.open === {{ $loop->index }}"
                 x-collapse
                 class="px-5 pb-5 bg-white">
                <div class="pt-1 text-base text-ink-700 leading-relaxed prose prose-sm max-w-none">
                    {!! nl2br(e($item->answer)) !!}
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
