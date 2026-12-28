@extends('layouts.app')
@section('title', 'Users')
@section('content')
<div class="index-page">
<div class="card overflow-hidden">
  <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5">
    <div><h2 class="font-bold text-[#071f4d]">Staff Users</h2><p class="text-sm text-slate-500">Har user ka ek role hai.</p></div>
    <div class="flex gap-2">
      <form method="GET" class="flex gap-2"><input name="search" value="{{ request('search') }}" placeholder="Name, email ya phone search..." class="input w-64" oninput="clearTimeout(this._t);this._t=setTimeout(()=>this.form.submit(),500)"></form>
      @can('users.create')<a href="{{ route('users.create') }}" class="btn-primary btn-sm"><x-btn-icon name="plus" /> Add User</a>@endcan
    </div>
  </div>
  <div class="overflow-x-auto"><table class="w-full">
    <thead class="bg-slate-50"><tr><th class="th">S.No</th><th class="th">Image</th><th class="th">Name</th><th class="th">Email</th><th class="th">Phone</th><th class="th">Role</th><th class="th">Status</th><th class="th text-right">Actions</th></tr></thead>
    <tbody class="divide-y divide-slate-100">
    @forelse($users as $user)
      <tr class="hover:bg-slate-50">
        <td class="td">{{ $users->firstItem() + $loop->index }}</td>
        <td class="td"><x-image-thumb :url="$user->avatarUrl()" :alt="$user->name" /></td>
        <td class="td font-semibold text-slate-900">{{ $user->name }}</td>
        <td class="td">{{ $user->email }}</td><td class="td">{{ $user->phone ?: '—' }}</td>
        <td class="td"><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">{{ $user->getRoleNames()->join(', ') }}</span></td>
        <td class="td">{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
        <td class="td"><div class="actions">
          @can('users.edit')<a href="{{ route('users.edit', $user) }}" class="icon-btn" title="Edit" aria-label="Edit User"><x-btn-icon name="pencil" /></a>@endcan
          @can('users.delete')<form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('User delete karen?')">@csrf @method('DELETE')<button class="icon-btn danger" title="Delete" aria-label="Delete User"><x-btn-icon name="trash" /></button></form>@endcan
        </div></td>
      </tr>
    @empty<tr><td colspan="8" class="td py-10 text-center text-slate-500">Koi user nahi mila.</td></tr>@endforelse
    </tbody></table></div>
  <div class="border-t border-slate-200 p-4">{{ $users->links() }}</div>
</div>
</div>
@endsection
