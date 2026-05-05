<!DOCTYPE html>
<html>
<head>
    <title>Task App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


<body class="bg-gradient-to-br from-gray-100 to-gray-200 min-h-screen flex items-start justify-center">

<div class="w-full flex justify-end p-6 absolute top-0 left-0">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="bg-purple-400 hover:bg-purple-500 transition text-white px-5 py-2 rounded-xl shadow-md">
            Logout
        </button>
    </form>
</div>

<div class="w-full max-w-xl mx-auto mt-40 bg-white p-10 rounded-2xl shadow-xl border border-gray-100">

    <h1 class="text-3xl font-bold mb-6 text-gray-800 text-center">
        Task Manager
    </h1>

    <!-- Add Task -->
    <form method="POST" action="/tasks" class="flex gap-3 mb-6">
        @csrf
        <input type="text" name="title"
            class="border border-gray-300 p-3 flex-1 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 transition"
            placeholder="New Task" required>
        <button class="bg-purple-400 hover:bg-purple-500 transition text-white px-5 rounded-xl shadow-md">
            Add
        </button>
    </form>

    <!-- Task List -->
    <div class="space-y-3">
        @foreach($tasks as $task)
        <div class="flex items-center justify-between p-4 border border-gray-200 rounded-xl bg-gray-50 hover:bg-gray-100 transition">

            <form method="POST" action="/tasks/{{ $task->id }}">
                @csrf
                @method('PATCH')
                <button class="mr-3 text-xl">
                    {{ $task->is_done ? '✔' : '❌' }}
                </button>
            </form>

            <span class="flex-1 text-gray-800 {{ $task->is_done ? 'line-through text-gray-400' : '' }}">
                {{ $task->title }}
            </span>

            <form method="POST" action="/tasks/{{ $task->id }}">
                @csrf
                @method('DELETE')
                <button class="text-red-500 hover:text-red-700 transition ml-4 font-medium">
                    Delete
                </button>
            </form>

        </div>
        @endforeach
    </div>

</div>

</body>
</html>