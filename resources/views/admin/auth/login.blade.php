<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login — Dewa Kusuma</title>
    @vite(['resources/css/frontend.css'])
</head>
<body class="bg-[#EEEDE7] text-[#20211F] min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-[#F7F6F1] border border-[#C5C5BC] p-8">
        <p class="font-display text-xl font-bold mb-1">dk. backoffice</p>
        <h1 class="text-sm uppercase tracking-wider text-[#62635D] mb-6">Administrator Sign In</h1>

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs uppercase tracking-wider mb-1">Email</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}" class="w-full border border-[#C5C5BC] bg-white px-3 py-2">
                @error('email') <p class="text-xs text-[#CC4C2B] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-xs uppercase tracking-wider mb-1">Password</label>
                <input id="password" name="password" type="password" required class="w-full border border-[#C5C5BC] bg-white px-3 py-2">
            </div>

            <button type="submit" class="w-full bg-[#CC4C2B] text-white py-2.5 text-xs uppercase tracking-wider font-semibold cursor-pointer">
                Sign In
            </button>
        </form>
    </div>
</body>
</html>
