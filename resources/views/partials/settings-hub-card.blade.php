@php
    use Contensio\Faq\Models\FaqSet;
    try { $faqSetCount = FaqSet::count(); } catch (\Throwable) { $faqSetCount = null; }
@endphp
<a href="{{ route('contensio-faq.index') }}"
   class="block bg-white border border-gray-200 rounded-xl p-5 hover:border-ember-400 hover:shadow-sm transition-all group">
    <div class="flex items-start justify-between gap-3">
        <div class="w-10 h-10 rounded-lg bg-ember-500/10 text-ember-600 flex items-center justify-center text-xl shrink-0">
            <i class="bi bi-question-circle"></i>
        </div>
        @if($faqSetCount !== null)
        <span class="text-sm font-semibold text-gray-400">{{ $faqSetCount }} set{{ $faqSetCount !== 1 ? 's' : '' }}</span>
        @endif
    </div>
    <p class="mt-3 font-semibold text-gray-900 group-hover:text-ember-600 transition-colors">FAQ</p>
    <p class="mt-0.5 text-sm text-gray-500">Grouped Q&amp;A sets with accordion display.</p>
</a>
