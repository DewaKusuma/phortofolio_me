@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1 class="font-display text-3xl font-semibold mb-8">Dashboard</h1>

<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-10">
    <div class="bg-white border border-[#C5C5BC] p-5">
        <p class="text-xs uppercase tracking-wider text-[#62635D]">Projects (Published)</p>
        <p class="font-display text-3xl font-bold mt-2">{{ $stats['published_projects'] }} / {{ $stats['projects'] }}</p>
    </div>
    <div class="bg-white border border-[#C5C5BC] p-5">
        <p class="text-xs uppercase tracking-wider text-[#62635D]">Experiences</p>
        <p class="font-display text-3xl font-bold mt-2">{{ $stats['experiences'] }}</p>
    </div>
    <div class="bg-white border border-[#C5C5BC] p-5">
        <p class="text-xs uppercase tracking-wider text-[#62635D]">Unread Messages</p>
        <p class="font-display text-3xl font-bold mt-2 text-[#CC4C2B]">{{ $stats['unread_messages'] }}</p>
    </div>
</div>

<h2 class="font-display text-xl font-semibold mb-4">Recent Contact Messages</h2>
<div class="bg-white border border-[#C5C5BC] divide-y divide-[#C5C5BC]">
    @forelse($recentMessages as $msg)
    <div class="p-4 flex justify-between items-center gap-4">
        <div>
            <p class="font-medium">{{ $msg->subject }} <span class="text-xs text-[#62635D]">— {{ $msg->name }}</span></p>
            <p class="text-xs text-[#62635D]">{{ $msg->email }} · {{ $msg->created_at->diffForHumans() }}</p>
        </div>
        <span class="text-xs uppercase px-2 py-1 border border-[#C5C5BC]">{{ $msg->status }}</span>
    </div>
    @empty
    <p class="p-4 text-sm text-[#62635D]">No messages yet.</p>
    @endforelse
</div>
@endsection
