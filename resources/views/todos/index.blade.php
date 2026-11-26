<x-layout>
    <form method="POST" action="{{ route('todos.store') }}" class="flex gap-2 mb-2">
        @csrf

        <input type="text" name="title" value="{{ old('title') }}"
               placeholder="What needs doing?"
               class="flex-1 border rounded px-3 py-2">

        <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-500">
            Add
        </button>
    </form>

    @error('title')
        <p class="text-red-600 text-sm mb-4">{{ $message }}</p>
    @enderror

    <div class="mt-4 space-y-2">

        <p class="text-sm text-gray-600">{{ $remaining }} remaining</p>

        <div class="flex gap-4 text-sm">

            <a href="{{ route('todos.index') }}"
                class="{{ $filter === 'all' ? 'font-bold text-gray-800' : 'text-gray-500' }}">All</a>

            <a href="{{ route('todos.index', ['filter' => 'active']) }}"
                class="{{ $filter === 'active' ? 'font-bold text-gray-800' : 'text-gray-500' }}">Active</a>

            <a href="{{ route('todos.index', ['filter' => 'done']) }}"
                class="{{ $filter === 'done' ? 'font-bold text-gray-800' : 'text-gray-500' }}">Done</a>

        </div>

        @if ($total > 0 && $remaining === 0)
            <p class="text-green-600 text-sm">All tasks completed!</p>
        @endif   

    </div>

    <ul class="space-y-2 mt-4">
        @forelse ($todos as $todo)
            <x-todo-item :todo="$todo" />
        @empty
            <li class="text-gray-500">Nothing to do yet. Add your first task.</li>
        @endforelse
    </ul>

    @if ($doneCount > 0)

    <form method="POST" action="{{ route('todos.clear-completed') }}" class="mt-4">
        @csrf

        @method('DELETE')

        <button class="text-sm text-red-600 hover:underline">
            Clear completed ({{ $doneCount }})
        </button>
    @endif

    </form>
</x-layout>
