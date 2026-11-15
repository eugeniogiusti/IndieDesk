{{-- Table Row --}}
<tr x-data="taskToggle({{ $task->id }}, {{ $task->project_id }}, '{{ $task->status }}')"
    class="hover:bg-gray-50 dark:hover:bg-gray-700 transition"
    :class="{ 'opacity-60': isDone }">
    @include('tasks.index.task-table._row-project')
    @include('tasks.index.task-table._row-title')
    @include('tasks.index.task-table._row-priority')
    @include('tasks.index.task-table._row-due-date')
    @include('tasks.index.task-table._row-actions')
</tr>
