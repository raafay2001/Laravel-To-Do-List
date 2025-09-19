<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            /*! tailwindcss fallback from welcome */
        </style>
    @endif
    <style>
        body { background: linear-gradient(135deg, #0ea5e9 0%, #8b5cf6 100%); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-2xl">
        <div class="bg-white/15 backdrop-blur-xl rounded-2xl shadow-2xl p-6 border border-white/25">
            <h1 class="text-3xl font-bold text-white text-center mb-6 tracking-tight">My Todo List</h1>

            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-rose-200/80 text-rose-900 px-4 py-3">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="todo-main-form" action="{{ route('todos.store') }}" method="POST" class="flex gap-2 mb-6">
                @csrf
                <input id="todo-title" type="text" name="title" placeholder="Add a new task..."
                       class="flex-1 px-4 py-3 rounded-xl bg-white/90 focus:bg-white outline-none focus:ring-2 focus:ring-sky-400/80"
                       required>
                <input id="todo-editing-id" type="hidden" name="editing_id" value="">
                <button type="submit"
                        id="todo-submit"
                        class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold shadow">
                    Add
                </button>
            </form>

            <div class="space-y-3">
                @forelse ($todos as $todo)
                    <div class="flex items-center gap-3 bg-white/90 rounded-xl p-3 shadow">
                        <form action="{{ route('todos.update.post', $todo) }}" method="POST" class="flex items-center gap-3 flex-1">
                            @csrf
                            @method('PUT')
                            <input type="checkbox" name="is_completed" value="1" onchange="this.form.submit()"
                                   {{ $todo->is_completed ? 'checked' : '' }}
                                   class="h-5 w-5 accent-emerald-600">
                            <div class="flex-1 px-3 py-2 rounded-lg border border-gray-300 bg-white/70 {{ $todo->is_completed ? 'line-through text-gray-500' : '' }}">
                                {{ $todo->title }}
                            </div>
                            <button type="button" onclick="startEdit({{ $todo->id }}, '{{ addslashes($todo->title) }}')" class="px-4 py-2 rounded-lg bg-violet-600 hover:bg-violet-700 text-white font-medium">Edit</button>
                        </form>
                        <form action="{{ route('todos.destroy', $todo) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-medium">Delete</button>
                        </form>
                    </div>
                @empty
                    <div class="text-center text-white/90">No tasks yet. Add your first task above!</div>
                @endforelse
            </div>
        </div>
    </div>
<script>
    const titleInput = document.getElementById('todo-title');
    const editingInput = document.getElementById('todo-editing-id');
    const submitBtn = document.getElementById('todo-submit');

    function startEdit(id, title) {
        editingInput.value = id;
        titleInput.value = title;
        titleInput.focus();
        submitBtn.textContent = 'Save';
        submitBtn.classList.remove('bg-emerald-600','hover:bg-emerald-700');
        submitBtn.classList.add('bg-violet-600','hover:bg-violet-700');
    }

    document.getElementById('todo-main-form').addEventListener('submit', function() {
        // After submit, reset button text after a short delay (page will redirect)
        setTimeout(() => {
            submitBtn.textContent = 'Add';
            submitBtn.classList.remove('bg-violet-600','hover:bg-violet-700');
            submitBtn.classList.add('bg-emerald-600','hover:bg-emerald-700');
            editingInput.value = '';
        }, 100);
    });
</script>
</body>
</html>


