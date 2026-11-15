{{-- Task Title Cell --}}
<td class="px-6 py-4">
    <div class="flex items-start gap-3">
        {{-- Toggle Circle --}}
        @include('tasks.partials._toggle-button')

        <div class="flex-1 min-w-0">
            <div class="font-medium text-gray-900 dark:text-white"
                 :class="{ 'line-through': isDone }">
                {{ $task->title }}
            </div>
            @if($task->description)
                <div class="text-sm text-gray-500 dark:text-gray-400 truncate max-w-xs mt-1"
                     :class="{ 'line-through': isDone }">
                    {{ Str::limit($task->description, 80) }}
                </div>
            @endif
            <div class="mt-1 flex items-center gap-1.5">
                @include('tasks.partials._status-badge-reactive')
                <x-tasks.type-badge :type="$task->type" />
            </div>
        </div>
    </div>
</td>
