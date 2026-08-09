<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Show Task') }}
        </h2>
    </x-slot>
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1>{{ $task->title }}</h1>
                    <p>{{ $task->priority }}</p>
                    <p>{{ $task->status }}</p>
                    <p>{{ $task->created_at }}</p>
                    <p>{{ $task->updated_at }}</p>
                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn-primary text-white bg-blue-500 hover:bg-blue-700">Edit</a>
                    <form action="{{ route('tasks.destroy', $task->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger text-white bg-red-500 hover:bg-red-700">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>