<x-layout title="Add new game">
  <!-- Title with dark theme and gradient text -->
  <h1 class="text-5xl font-extrabold text-center my-6 text-transparent bg-gradient-to-r from-black to-gray-800 bg-clip-text">
    Insert a New Game
  </h1>

  <form method="POST" action="/games">
    @csrf

    <!-- Table layout with dark theme -->
    <div class="overflow-hidden rounded-lg shadow-lg bg-gray-800 mt-8 border border-gray-700">
      <table class="min-w-full table-auto text-white">
        <thead>
          <tr class="bg-gray-700">
            <th class="px-6 py-4 text-sm font-medium text-left">Field</th>
            <th class="px-6 py-4 text-sm font-medium text-left">Value</th>
          </tr>
        </thead>
        <tbody class="bg-gray-800">
          <!-- Title Input -->
          <tr class="hover:bg-gray-600">
            <td class="px-6 py-4"><label for="title" class="text-gray-300">Title:</label></td>
            <td class="px-6 py-4">
              <input type="text" id="title" name="title" value="{{ old('title') }}" 
                     class="w-full p-3 border border-gray-600 bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
              @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </td>
          </tr>

          <!-- Year Input -->
          <tr class="hover:bg-gray-600">
            <td class="px-6 py-4"><label for="year" class="text-gray-300">Year:</label></td>
            <td class="px-6 py-4">
              <input type="text" id="year" name="year" value="{{ old('year') }}" 
                     class="w-full p-3 border border-gray-600 bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
              @error('year') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </td>
          </tr>

          <!-- Company Input -->
          <tr class="hover:bg-gray-600">
            <td class="px-6 py-4"><label for="company" class="text-gray-300">Company:</label></td>
            <td class="px-6 py-4">
              <input type="text" id="company" name="company" value="{{ old('company') }}" 
                     class="w-full p-3 border border-gray-600 bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
              @error('company') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </td>
          </tr>

          <!-- Description Input -->
          <tr class="hover:bg-gray-600">
            <td class="px-6 py-4"><label for="description" class="text-gray-300">Description:</label></td>
            <td class="px-6 py-4">
              <textarea id="description" name="description" rows="5" 
                        class="w-full p-3 border border-gray-600 bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
              @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!--Submit Button -->
    <div class="mt-6">
      <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg shadow-lg hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 transform transition-all duration-300">
        Save the Game!!!
      </button>
    </div>
  </form>
</x-layout>
