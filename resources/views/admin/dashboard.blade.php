@extends('layouts.app')

@section('title', 'Admin')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight text-slate-800">Admin Dashboard</h1>
        <p class="mt-1.5 text-sm text-slate-500">Manage items — you can delete any item here.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm shadow-slate-200/30">
            <div class="flex items-center gap-3">
                <span class="flex size-10 items-center justify-center rounded-xl bg-moss-50 text-moss-600">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                </span>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ \App\Models\User::count() }}</p>
                    <p class="text-xs text-slate-500">Total Users</p>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm shadow-slate-200/30">
            <div class="flex items-center gap-3">
                <span class="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5v11.25A2.25 2.25 0 0 1 18 21H6a2.25 2.25 0 0 1-2.25-2.25V7.5m16.5 0-3-3m3 3h-3m-7.5 0v.75m0 0v.75m0-.75h3m-3 0H6m6 0h3m-9 0v.75m0 0v.75m0-.75H6"/></svg>
                </span>
                <div>
                    <p class="text-2xl font-bold text-slate-800">{{ \App\Models\Item::count() }}</p>
                    <p class="text-xs text-slate-500">Total Items</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8">
        <h2 class="mb-4 text-lg font-semibold text-slate-800">All Items</h2>
        @php $items = \App\Models\Item::latest()->paginate(10); @endphp

        @if ($items->count())
            <div class="space-y-2">
                @foreach ($items as $item)
                    <div class="flex items-center justify-between rounded-xl border border-slate-200/60 bg-white px-5 py-3 shadow-sm shadow-slate-200/20">
                        <div class="min-w-0 flex-1">
                            <span class="text-sm font-medium text-slate-700">{{ $item->name }}</span>
                            <span class="ml-2 text-xs text-slate-400">{{ $item->created_at->diffForHumans() }}</span>
                        </div>
                        <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this item permanently?')" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-500 transition hover:bg-red-50">
                                Delete
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">
                {{ $items->links() }}
            </div>
        @else
            <p class="text-sm text-slate-400">No items yet.</p>
        @endif
    </div>
@endsection
