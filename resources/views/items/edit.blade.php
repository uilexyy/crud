@extends('layouts.app')

@section('title', 'Edit Item')

@section('content')
    <div class="mb-6">
        <a href="{{ route('items.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-400 transition hover:text-slate-600">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            Back to items
        </a>
    </div>

    <div class="overflow-hidden rounded-3xl border border-slate-200/70 bg-white shadow-sm shadow-slate-200/30">
        <div class="border-b border-slate-100 bg-gradient-to-r from-moss-50/50 to-white px-8 py-6 sm:px-10">
            <div class="flex items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-moss-50 text-base font-bold text-moss-600">
                    {{ strtoupper(substr($item->name, 0, 1)) }}
                </span>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-800">Edit Item</h1>
                    <p class="mt-0.5 text-sm text-slate-500">Update the details of your item.</p>
                </div>
            </div>
        </div>

        <form action="{{ route('items.update', $item) }}" method="POST" class="px-8 py-8 sm:px-10">
            @csrf @method('PUT')

            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                    <div class="relative mt-1.5">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                            <svg class="size-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125"/></svg>
                        </div>
                        <input type="text" name="name" id="name" value="{{ old('name', $item->name) }}" required
                            class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-10 pr-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 shadow-sm transition duration-200 focus:border-moss-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-moss-200/50 @error('name') border-red-300 focus:border-red-400 focus:ring-red-200/50 @enderror"
                            placeholder="Enter item name">
                    </div>
                    @error('name')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                    <div class="relative mt-1.5">
                        <div class="pointer-events-none absolute top-0 left-0 flex items-start pt-3 pl-3.5">
                            <svg class="size-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
                        </div>
                        <textarea name="description" id="description" rows="4"
                            class="block w-full rounded-xl border border-slate-200 bg-slate-50/50 pl-10 pr-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 shadow-sm transition duration-200 focus:border-moss-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-moss-200/50 @error('description') border-red-300 focus:border-red-400 focus:ring-red-200/50 @enderror"
                            placeholder="Enter a description (optional)">{{ old('description', $item->description) }}</textarea>
                    </div>
                    @error('description')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex items-center gap-3 border-t border-slate-100 pt-6">
                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-br from-moss-400 to-moss-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-moss-200 transition duration-200 hover:from-moss-500 hover:to-moss-700 hover:shadow-md hover:shadow-moss-300 active:scale-[0.97]">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125"/></svg>
                    Update Item
                </button>
                <a href="{{ route('items.index') }}"
                    class="rounded-xl px-5 py-2.5 text-sm font-medium text-slate-500 transition hover:bg-slate-100 hover:text-slate-700">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
