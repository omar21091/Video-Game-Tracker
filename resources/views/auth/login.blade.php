<x-layout title="Sign In">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-4">Sign In</h1>
        <form method="POST" action="/login" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block font-bold">Email:</label>
                <input type="text" id="email" name="email" class="border px-3 py-2 w-full rounded" />
            </div>
            <div>
                <label for="password" class="block font-bold">Password:</label>
                <input type="password" id="password" name="password" class="border px-3 py-2 w-full rounded" />
            </div>
            <div>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Sign in
                </button>
            </div>
        </form>
    </div>
</x-layout>
