<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Backoffice') — Dewa Kusuma CMS</title>
    @vite(['resources/css/frontend.css'])
</head>
<body class="bg-[#F7F6F1] text-[#20211F] min-h-screen flex flex-col md:flex-row">
    <aside class="w-full md:w-60 bg-[#171816] text-[#EEEDE7] p-6 flex flex-col justify-between shrink-0">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="font-display text-xl font-bold tracking-tight block mb-8">dk. backoffice</a>
            <nav class="space-y-2 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block py-2 px-3 rounded {{ request()->routeIs('admin.dashboard') ? 'bg-[#CC4C2B] text-white' : 'hover:bg-[#20211F]' }}">Dashboard</a>
                <a href="{{ route('admin.profile.edit') }}" class="block py-2 px-3 rounded {{ request()->routeIs('admin.profile.*') ? 'bg-[#CC4C2B] text-white' : 'hover:bg-[#20211F]' }}">Profile & Hero</a>
                <a href="{{ route('admin.projects.index') }}" class="block py-2 px-3 rounded {{ request()->routeIs('admin.projects.*') ? 'bg-[#CC4C2B] text-white' : 'hover:bg-[#20211F]' }}">Projects</a>
                <a href="{{ route('admin.messages.index') }}" class="block py-2 px-3 rounded {{ request()->routeIs('admin.messages.*') ? 'bg-[#CC4C2B] text-white' : 'hover:bg-[#20211F]' }}">Messages</a>
                <a href="{{ route('admin.resumes.index') }}" class="block py-2 px-3 rounded {{ request()->routeIs('admin.resumes.*') ? 'bg-[#CC4C2B] text-white' : 'hover:bg-[#20211F]' }}">Resumes</a>
            </nav>
        </div>

        <div class="pt-6 border-t border-[#3B3D37] mt-8 space-y-3 text-sm">
            <a href="{{ route('home') }}" target="_blank" class="block text-[#A8AAA1] hover:text-white">View Public Site ↗</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="text-left text-[#F07855] hover:underline cursor-pointer">Logout</button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-6 md:p-10 max-w-6xl">
        @if(session('success'))
        <div class="mb-6 p-4 border border-[#CC4C2B] bg-white text-sm">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
