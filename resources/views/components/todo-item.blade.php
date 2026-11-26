@props(['todo'])


<li class="bg-white p-4 rounded shadow flex items-center justify-between gap-3">

    <form method="POST" action="{{ route('todos.toggle', $todo) }}" class="flex items-center gap-3 flex-1">
        @csrf
        @method('PATCH')
        <input type="checkbox" onchange="this.form.submit()" @checked($todo->is_done)>
        <span class="{{ $todo->is_done ? 'line-through text-gray-400' : 'text-gray-800' }}">
            {{ $todo->title }}
        </span>
    </form>

    <a href="{{ route('todos.edit', $todo) }}" class="text-sm text-gray-600 hover:underline">Edit</a>

    <form method="POST" action="{{ route('todos.destroy', $todo) }}">
        @csrf
        @method('DELETE')
        <button class="text-sm text-red-600 hover:underline">Delete</button>
    </form>
</li>
