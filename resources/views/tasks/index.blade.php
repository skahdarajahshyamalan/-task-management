<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task Management</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- SortableJS for drag and drop -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    
    <style>
        .task-item {
            cursor: move;
            transition: all 0.2s;
        }
        .task-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .task-item.sortable-ghost {
            opacity: 0.4;
        }
        .priority-badge {
            display: inline-block;
            min-width: 24px;
            text-align: center;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Task Management</h1>
            
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif
            
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <!-- Project Filter Section -->
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <h2 class="text-xl font-semibold text-gray-700 mb-3">Filter by Project</h2>
                <form method="GET" action="{{ route('tasks.index') }}" class="flex gap-3">
                    <select name="project_id" id="project-filter" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" onchange="this.form.submit()">
                        <option value="">All Projects</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $projectId == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            
            <!-- Projects List -->
            @if($projects->count() > 0)
                <div class="mb-6 p-4 bg-purple-50 rounded-lg">
                    <h2 class="text-xl font-semibold text-gray-700 mb-3">Projects</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach($projects as $project)
                            <div class="bg-white border border-purple-200 rounded-lg px-4 py-2 flex items-center gap-2">
                                <span class="text-gray-800 font-medium">{{ $project->name }}</span>
                                <form action="{{ route('projects.destroy', $project) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this project? All associated tasks will also be deleted.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                        ×
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            
            <!-- Create Project Form -->
            <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                <h2 class="text-xl font-semibold text-gray-700 mb-3">Create New Project</h2>
                <form action="{{ route('projects.store') }}" method="POST" class="flex gap-3">
                    @csrf
                    <input type="text" name="name" placeholder="Project name" required class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Create Project</button>
                </form>
            </div>
            
            <!-- Create Task Form -->
            <div class="mb-6 p-4 bg-green-50 rounded-lg">
                <h2 class="text-xl font-semibold text-gray-700 mb-3">Create New Task</h2>
                <form action="{{ route('tasks.store') }}" method="POST" class="flex gap-3">
                    @csrf
                    <input type="hidden" name="project_id" value="{{ $projectId ?? '' }}">
                    <input type="text" name="name" placeholder="Task name" required class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <select name="project_id" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                        <option value="">No Project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ $projectId == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">Create Task</button>
                </form>
            </div>
            
            <!-- Tasks List -->
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-700 mb-3">Tasks</h2>
                @if($tasks->count() > 0)
                    <div id="tasks-list" class="space-y-3">
                        @foreach($tasks as $task)
                            <div class="task-item bg-white border border-gray-200 rounded-lg p-4 flex items-center justify-between" data-task-id="{{ $task->id }}">
                                <div class="flex items-center gap-4 flex-1">
                                    <span class="priority-badge bg-blue-100 text-blue-800 text-sm font-semibold px-2 py-1 rounded">
                                        #{{ $task->priority }}
                                    </span>
                                    <span class="text-gray-800 font-medium flex-1">{{ $task->name }}</span>
                                    @if($task->project)
                                        <span class="bg-purple-100 text-purple-800 text-xs font-semibold px-2 py-1 rounded">
                                            {{ $task->project->name }}
                                        </span>
                                    @endif
                                    <span class="text-gray-500 text-sm">
                                        {{ $task->created_at->format('M d, Y') }}
                                    </span>
                                </div>
                                <div class="flex gap-2 ml-4">
                                    <button onclick="editTask({{ $task->id }}, '{{ addslashes($task->name) }}', {{ $task->project_id ?? 'null' }})" class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition text-sm">
                                        Edit
                                    </button>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this task?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition text-sm">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <p>No tasks found. Create your first task above!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Edit Task Modal -->
    <div id="edit-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Edit Task</h2>
            <form id="edit-form" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Task Name</label>
                    <input type="text" name="name" id="edit-task-name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Project</label>
                    <select name="project_id" id="edit-project-id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">No Project</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Update Task
                    </button>
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Initialize SortableJS for drag and drop
        const tasksList = document.getElementById('tasks-list');
        if (tasksList) {
            new Sortable(tasksList, {
                animation: 150,
                ghostClass: 'sortable-ghost',
                onEnd: function(evt) {
                    const taskIds = Array.from(tasksList.children).map(item => item.dataset.taskId);
                    updateTaskOrder(taskIds);
                }
            });
        }
        
        // Update task order via AJAX
        function updateTaskOrder(taskIds) {
            fetch('{{ route("tasks.reorder") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ task_ids: taskIds })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update priority numbers in the UI
                    const items = tasksList.children;
                    for (let i = 0; i < items.length; i++) {
                        const priorityBadge = items[i].querySelector('.priority-badge');
                        if (priorityBadge) {
                            priorityBadge.textContent = '#' + (i + 1);
                        }
                    }
                }
            })
            .catch(error => {
                console.error('Error updating task order:', error);
                alert('Failed to update task order. Please refresh the page.');
            });
        }
        
        // Edit task modal functions
        function editTask(taskId, taskName, projectId) {
            document.getElementById('edit-task-name').value = taskName;
            document.getElementById('edit-project-id').value = projectId || '';
            document.getElementById('edit-form').action = `/tasks/${taskId}`;
            document.getElementById('edit-modal').classList.remove('hidden');
        }
        
        function closeEditModal() {
            document.getElementById('edit-modal').classList.add('hidden');
        }
        
        // Close modal when clicking outside
        document.getElementById('edit-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });
    </script>
</body>
</html>

