@extends('contensio::admin.layout')

@section('title', 'FAQ Manager')

@section('content')
<div class="p-6">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">FAQ Manager</h1>
            <p class="mt-1 text-gray-500">Create and manage groups of frequently asked questions.</p>
        </div>
        <a href="{{ route('contensio-faq.create') }}"
           class="inline-flex items-center gap-2 bg-ember-500 hover:bg-ember-600 text-white font-semibold text-sm px-4 py-2.5 rounded-lg transition-colors">
            <i class="bi bi-plus-lg"></i>
            New FAQ set
        </a>
    </div>

    @if(session('success'))
    <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-800 text-sm">
        {{ session('success') }}
    </div>
    @endif

    @if($sets->isEmpty())
    <div class="bg-white border border-gray-200 rounded-xl py-16 text-center text-gray-400">
        <i class="bi bi-question-circle text-4xl mb-3 block"></i>
        <p class="text-lg font-medium text-gray-500">No FAQ sets yet</p>
        <p class="text-sm mt-1 mb-5">Create your first FAQ set and embed it anywhere on your site.</p>
        <a href="{{ route('contensio-faq.create') }}"
           class="inline-flex items-center gap-2 bg-ember-500 hover:bg-ember-600 text-white font-semibold text-sm px-4 py-2 rounded-lg transition-colors">
            <i class="bi bi-plus-lg"></i> Create an FAQ set
        </a>
    </div>
    @else
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50">
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">Title</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">Items</th>
                    <th class="text-left px-5 py-3 text-xs font-bold uppercase tracking-wider text-gray-500">Embed</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($sets as $set)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-3.5">
                        <p class="font-medium text-gray-900">{{ $set->title }}</p>
                        @if($set->description)
                        <p class="text-xs text-gray-400 mt-0.5 line-clamp-1">{{ $set->description }}</p>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 font-semibold text-gray-700">
                        {{ $set->items_count }} item{{ $set->items_count !== 1 ? 's' : '' }}
                    </td>
                    <td class="px-5 py-3.5">
                        <code class="text-xs font-mono text-gray-500 bg-gray-100 px-2 py-1 rounded select-all">@{{include('contensio-faq::partials.faq-set', ['faqSetId' => {{ $set->id }}])}}</code>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('contensio-faq.edit', $set->id) }}"
                               class="text-gray-400 hover:text-ember-600 transition-colors" title="Edit">
                                <i class="bi bi-pencil text-base"></i>
                            </a>
                            <form method="POST" action="{{ route('contensio-faq.destroy', $set->id) }}"
                                  onsubmit="return confirm('Delete this FAQ set and all its items?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors" title="Delete">
                                    <i class="bi bi-trash text-base"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

</div>
@endsection
