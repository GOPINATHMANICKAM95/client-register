<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Client Registration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Mobile scaling -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-4 sm:p-6">

    <div class="w-full max-w-4xl mx-auto bg-white shadow-md rounded-xl p-6 sm:p-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-6 text-center">Client Registration</h1>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-center">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-gray-600 mb-1 font-medium">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-500 outline-none">
                @error('name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-gray-600 mb-1 font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-500 outline-none">
                @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-gray-600 mb-1 font-medium">Company Name</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" required
                       class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-500 outline-none">
                @error('company_name') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-gray-600 mb-1 font-medium">WhatsApp No</label>
                <input type="text" name="whatsapp_no" value="{{ old('whatsapp_no') }}" required
                       class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-500 outline-none">
                @error('whatsapp_no') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                    class="w-full bg-indigo-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-indigo-700 transition duration-200">
                Register
            </button>
        </form>

        <hr class="my-8">

        <!-- Registered Clients -->
        <h2 class="text-xl sm:text-2xl font-semibold text-gray-800 mb-4 text-center">Registered Clients</h2>

        <!-- Mobile cards -->
        <div class="space-y-4 sm:hidden">
            @forelse($clients as $client)
                <div class="p-4 border rounded-lg shadow-sm bg-gray-50">
                    <p class="font-semibold text-gray-800">{{ $client->name }}</p>
                    <p class="text-gray-600 text-sm">{{ $client->email }}</p>
                    <p class="text-gray-600 text-sm">{{ $client->company_name }}</p>
                    <p class="text-gray-600 text-sm">WhatsApp: {{ $client->whatsapp_no }}</p>
                    <p class="text-gray-500 text-xs mt-2">Registered: {{ $client->created_at->format('d-m-Y H:i') }}</p>
                </div>
            @empty
                <p class="text-center text-gray-500">No clients registered yet.</p>
            @endforelse
        </div>

        <!-- Desktop Table -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-2 border">#</th>
                        <th class="p-2 border">Name</th>
                        <th class="p-2 border">Email</th>
                        <th class="p-2 border">Company</th>
                        <th class="p-2 border">WhatsApp</th>
                        <th class="p-2 border">Registered At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        <tr class="hover:bg-gray-50">
                            <td class="p-2 border">{{ $client->id }}</td>
                            <td class="p-2 border">{{ $client->name }}</td>
                            <td class="p-2 border">{{ $client->email }}</td>
                            <td class="p-2 border">{{ $client->company_name }}</td>
                            <td class="p-2 border">{{ $client->whatsapp_no }}</td>
                            <td class="p-2 border">{{ $client->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center p-4 text-gray-500">No clients registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
