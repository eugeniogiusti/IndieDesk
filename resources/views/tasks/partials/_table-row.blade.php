{{-- Task table row for project show page --}}
<tr x-data="taskToggle({{ $task->id }}, {{ $project->id }}, '{{ $task->status }}')"
    class="hover:bg-gray-50 dark:hover:bg-gray-700 transition"
    :class="{ 'opacity-60': isDone }">
    {{-- Title & Description --}}
    <td class="px-4 py-3">
        <div class="flex items-start gap-3">
            {{-- Toggle Circle --}}
            @include('tasks.partials._toggle-button')

            {{-- Title --}}
            <div class="flex-1 min-w-0">
                <div class="font-medium text-gray-900 dark:text-white"
                     :class="{ 'line-through': isDone }">
                    {{ $task->title }}
                </div>
                @if($task->description)
                    <div class="text-sm text-gray-500 dark:text-gray-400 truncate max-w-md"
                         :class="{ 'line-through': isDone }">
                        {{ Str::limit($task->description, 100) }}
                    </div>
                @endif
                <div class="mt-1">
                    <x-tasks.type-badge :type="$task->type" />
                </div>
            </div>
        </div>
    </td>

    {{-- Status Badge (reactive to toggle) & Priority Badge --}}
    <td class="px-4 py-3">
        <div class="space-y-1">
            @include('tasks.partials._status-badge-reactive')

            <div>
                <x-tasks.priority-badge :priority="$task->priority" />
            </div>
        </div>
    </td>

    {{-- Due Date --}}
    <td class="px-4 py-3">
        <x-tasks.due-date :date="$task->due_date" />
    </td>

    {{-- Actions --}}
    <td class="px-4 py-4 text-right">
        @include('tasks.partials._table-row-actions', ['task' => $task, 'project' => $project])
    </td>
</tr>
