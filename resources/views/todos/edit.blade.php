<x-layout title="Edit todo">
    <form method="POST" action="{{ route('todos.update', $todo) }}"
          class="bg-white p-4 rounded shadow space-y-4">
        @csrf
        @method('PUT')

        <input type="text" name="title" value="{{ old('title', $todo->title) }}"
               class="w-full border rounded px-3 py-2">

        @error('title')
            <p class="text-red-600 text-sm">{{ $message }}</p>
        @enderror

        <div class="flex items-center gap-3">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-500">Save</button>
            <a href="{{ route('todos.index') }}" class="text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>
</x-layout>
