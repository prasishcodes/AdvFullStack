<x-layouts.app>
    <div class="max-w-md mx-auto mt-8 p-6 bg-white rounded shadow">
        <h1 class="text-xl font-bold mb-4">Register</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4">
                <label for="name" class="block mb-1 font-medium">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label for="email" class="block mb-1 font-medium">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label for="password" class="block mb-1 font-medium">Password</label>
                <input type="password" id="password" name="password" required class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="block mb-1 font-medium">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full border rounded px-3 py-2">
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded">
                Register
            </button>
        </form>
    </div>
</x-layouts.app>
