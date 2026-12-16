@extends('layouts.admin')

@section('title', 'Messages')

@section('content')
<h1 class="font-display text-3xl font-semibold mb-6">Contact Messages</h1>

<div class="bg-white border border-[#C5C5BC] divide-y divide-[#C5C5BC]">
    @forelse($messages as $msg)
    <div class="p-5 flex flex-wrap justify-between gap-4">
        <div class="max-w-2xl">
            <p class="font-semibold">{{ $msg->subject }} <span class="text-xs font-normal text-[#62635D]">({{ $msg->status }})</span></p>
            <p class="text-xs text-[#62635D] mb-2">{{ $msg->name }} · {{ $msg->email }} · {{ $msg->created_at->format('d M Y H:i') }}</p>
            <p class="text-sm">{{ $msg->message }}</p>
        </div>
        <div class="flex items-start gap-3 text-xs">
            @if($msg->status === 'unread')
            <form method="POST" action="{{ route('admin.messages.read', $msg) }}">
                @csrf @method('PATCH')
                <button type="submit" class="underline cursor-pointer">Mark Read</button>
            </form>
            @endif
            <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" onsubmit="return confirm('Delete message?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-[#CC4C2B] underline cursor-pointer">Delete</button>
            </form>
        </div>
    </div>
    @empty
    <p class="p-6 text-sm text-[#62635D]">No contact messages received yet.</p>
    @endforelse
</div>

<div class="mt-4">{{ $messages->links() }}</div>
@endsection
