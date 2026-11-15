{{-- Done/todo toggle circle — requires a parent x-data="taskToggle(...)" scope --}}
<button type="button"
        @click="toggle()"
        :disabled="loading"
        class="mt-0.5 flex-shrink-0 w-5 h-5 rounded-full border-2 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
        :class="isDone
            ? 'bg-emerald-500 border-emerald-500 text-white'
            : 'border-gray-300 dark:border-gray-500 hover:border-emerald-400'"
        :title="isDone ? '{{ __('tasks.mark_incomplete') }}' : '{{ __('tasks.mark_complete') }}'">
    <svg x-show="isDone" class="w-full h-full p-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
    </svg>
    <svg x-show="loading" class="w-full h-full p-0.5 animate-spin" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
    </svg>
</button>
