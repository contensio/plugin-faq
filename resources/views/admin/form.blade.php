@extends('contensio::admin.layout')

@section('title', $faqSet ? 'Edit FAQ Set' : 'New FAQ Set')

@section('content')
<div class="p-6 max-w-2xl"
     x-data="{
         items: {{ $faqSet
             ? json_encode($faqSet->items->map(fn($i) => ['question' => $i->question, 'answer' => $i->answer])->values())
             : json_encode([['question' => '', 'answer' => '']]) }},
         addItem() {
             this.items.push({ question: '', answer: '' });
             this.$nextTick(() => {
                 const inputs = this.$el.querySelectorAll('.item-question');
                 inputs[inputs.length - 1]?.focus();
             });
         },
         removeItem(i) { if (this.items.length > 1) this.items.splice(i, 1); }
     }">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('contensio-faq.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <i class="bi bi-arrow-left text-lg"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">
            {{ $faqSet ? 'Edit FAQ Set' : 'New FAQ Set' }}
        </h1>
    </div>

    @if($errors->any())
    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-800 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST"
          action="{{ $faqSet ? route('contensio-faq.update', $faqSet->id) : route('contensio-faq.store') }}"
          class="space-y-6">
        @csrf
        @if($faqSet) @method('PUT') @endif

        {{-- Set details --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-5">
            <h2 class="text-base font-semibold text-gray-900">Set details</h2>

            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                <input id="title" name="title" type="text" required maxlength="255"
                       value="{{ old('title', $faqSet?->title) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400"
                       placeholder="General Questions">
                <p class="mt-1 text-xs text-gray-400">Displayed above the accordion. Used as the embed reference label.</p>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description <span class="text-gray-400 font-normal">(optional)</span></label>
                <textarea id="description" name="description" rows="2" maxlength="1000"
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400 resize-none"
                          placeholder="A short introduction shown below the title…">{{ old('description', $faqSet?->description) }}</textarea>
            </div>

            <div class="w-24">
                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Sort order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="9999"
                       value="{{ old('sort_order', $faqSet?->sort_order ?? 0) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400">
            </div>
        </div>

        {{-- Q&A items --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-gray-900">Questions &amp; Answers</h2>
                <span class="text-xs text-gray-400" x-text="items.length + ' item' + (items.length !== 1 ? 's' : '')"></span>
            </div>

            @if($errors->has('items') || $errors->has('items.*') || $errors->has('items.*.question') || $errors->has('items.*.answer'))
            <p class="text-red-600 text-sm">Please add at least one complete Q&amp;A item.</p>
            @endif

            <div class="space-y-5">
                <template x-for="(item, i) in items" :key="i">
                    <div class="border border-gray-200 rounded-xl p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-0.5" x-text="'Item ' + (i + 1)"></span>
                            <button type="button" @click="removeItem(i)"
                                    :disabled="items.length <= 1"
                                    class="text-gray-300 hover:text-red-500 disabled:opacity-30 disabled:cursor-not-allowed transition-colors shrink-0"
                                    title="Remove item">
                                <i class="bi bi-x-lg text-sm"></i>
                            </button>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Question</label>
                            <input type="text"
                                   :name="'items[' + i + '][question]'"
                                   x-model="items[i].question"
                                   class="item-question w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400"
                                   maxlength="500"
                                   placeholder="What is…?"
                                   required>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Answer</label>
                            <textarea :name="'items[' + i + '][answer]'"
                                      x-model="items[i].answer"
                                      rows="3"
                                      maxlength="5000"
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ember-400 resize-y"
                                      placeholder="The answer goes here…"
                                      required></textarea>
                        </div>
                    </div>
                </template>
            </div>

            <button type="button" @click="addItem"
                    class="flex items-center gap-2 text-sm text-ember-600 hover:text-ember-700 font-medium transition-colors">
                <i class="bi bi-plus-lg"></i> Add question
            </button>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('contensio-faq.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
            <button type="submit"
                    class="bg-ember-500 hover:bg-ember-600 text-white font-semibold px-6 py-2.5 rounded-lg transition-colors">
                {{ $faqSet ? 'Save changes' : 'Create FAQ set' }}
            </button>
        </div>

    </form>
</div>
@endsection
