@extends('layouts.app')
@section('title', 'Brands')
@section('content')
<div class="index-page">
<div class="card overflow-hidden">
  <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5">
    <div><h2 class="font-bold text-[#071f4d]">Brands</h2><p class="text-sm text-slate-500">Battery brands yahan manage karen.</p></div>
    <div class="flex gap-2">
      <form method="GET"><input name="search" value="{{ request('search') }}" placeholder="Brand search..." class="input w-56" oninput="clearTimeout(this._t);this._t=setTimeout(()=>this.form.submit(),500)"></form>
      @can('brands.create')<a href="{{ route('brands.create') }}" class="btn-primary btn-sm"><x-btn-icon name="plus" /> Add Brand</a>@endcan
    </div>
  </div>
  <div class="overflow-x-auto"><table class="w-full">
    <thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Image</th><th class="th">Name</th><th class="th">Products</th><th class="th">Status</th><th class="th text-right">Actions</th></tr></thead>
    <tbody class="divide-y divide-slate-100">
    @forelse($items as $item)
      <tr class="hover:bg-slate-50">
        <td class="td">{{ $items->firstItem() + $loop->index }}</td>
        <td class="td"><x-image-thumb :url="$item->imageUrl()" :alt="$item->name" /></td>
        <td class="td font-semibold text-slate-900">{{ $item->name }}<span class="block text-xs font-normal text-slate-500">{{ $item->description }}</span></td>
        <td class="td">{{ $item->products_count }}</td>
        <td class="td"><span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $item->is_active ? 'Active' : 'Inactive' }}</span></td>
        <td class="td"><div class="actions">
          @can('brands.edit')<a href="{{ route('brands.edit', $item) }}" class="icon-btn" title="Edit" aria-label="Edit Brand"><x-btn-icon name="pencil" /></a>@endcan
          @can('brands.delete')<form method="POST" action="{{ route('brands.destroy', $item) }}" onsubmit="return confirm('Brand delete karen?')">@csrf @method('DELETE')<button class="icon-btn danger" title="Delete" aria-label="Delete Brand"><x-btn-icon name="trash" /></button></form>@endcan
        </div></td>
      </tr>
    @empty<tr><td colspan="6" class="td py-10 text-center text-slate-500">Koi brand nahi mila.</td></tr>@endforelse
    </tbody></table></div>
  <div class="border-t border-slate-200 p-4">{{ $items->links() }}</div>
</div>
</div>
@endsection
