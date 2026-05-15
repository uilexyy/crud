@extends('layouts.app')

@section('title', 'Items')

@section('content')
    <div class="mb-8 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-800">Items</h1>
            <p class="mt-1 text-sm text-slate-500">Manage your collection of items.</p>
        </div>
        @if ($items->count())
            <p class="text-sm text-slate-400">{{ $items->total() }} {{ Str::plural('item', $items->total()) }} total</p>
        @endif
    </div>

    @if ($items->count())
        <div class="space-y-3">
            @foreach ($items as $item)
                <div class="group animate-fade-in-up rounded-2xl border border-slate-200/70 bg-white px-6 py-5 shadow-sm shadow-slate-200/30 transition-all duration-200 hover:-translate-y-0.5 hover:border-moss-200/80 hover:shadow-md hover:shadow-moss-100/50" style="animation-delay: {{ $loop->index * 0.05 }}s">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2.5">
                                <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-moss-50 text-xs font-bold text-moss-600">
                                    {{ strtoupper(substr($item->name, 0, 1)) }}
                                </span>
                                <div>
                                    <h3 class="truncate text-base font-semibold text-slate-800">{{ $item->name }}</h3>
                                    <p class="text-xs text-slate-400">Created {{ $item->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            @if ($item->description)
                                <p class="mt-2 ml-10 line-clamp-2 text-sm leading-relaxed text-slate-500">{{ $item->description }}</p>
                            @endif
                        </div>
                        <div class="flex shrink-0 items-center gap-1">
                            @if (Auth::user()->isAdmin())
                                <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="rounded-lg p-2 text-slate-400 transition hover:bg-red-50 hover:text-red-500"
                                            title="Delete item">
                                        <svg class="size-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                    </button>
                                </form>
                            @else
                                <span class="rounded-lg p-2 text-slate-300" title="View only">
                                    <svg class="size-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $items->links() }}
        </div>
    @else
        <div class="animate-fade-in-up flex flex-col items-center justify-center rounded-3xl border-2 border-dashed border-slate-200 bg-white/50 px-6 py-20 text-center shadow-sm shadow-slate-200/20 backdrop-blur-sm">
            <div class="mb-5 flex size-16 items-center justify-center rounded-2xl bg-moss-50">
                <svg class="size-8 text-moss-400" fill="none" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
            </div>
            <h2 class="text-xl font-semibold text-slate-700">No items yet</h2>
            <p class="mt-1.5 max-w-sm text-sm text-slate-400">Start building your collection — create your first item to see it here.</p>
            @if (!Auth::user()->isAdmin())
                <a href="{{ route('items.create') }}" class="mt-7 inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-br from-moss-400 to-moss-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-moss-200 transition duration-200 hover:from-moss-500 hover:to-moss-700 hover:shadow-md hover:shadow-moss-300 active:scale-[0.97]">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Create Item
                </a>
            @endif
        </div>
    @endif
@endsection
