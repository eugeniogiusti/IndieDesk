{{-- Quick status actions for scheduled meetings: mark completed / cancelled --}}
@if($meeting->status === 'scheduled')
    <div class="inline-flex items-center gap-1.5">
        {{-- Mark completed --}}
        <form method="POST" action="{{ route('meetings.complete', [$meeting->project_id, $meeting]) }}">
            @csrf
            <button type="submit"
                    title="{{ __('meetings.mark_completed') }}"
                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-green-100 text-green-700 hover:bg-green-200 dark:bg-green-900/30 dark:text-green-300 dark:hover:bg-green-800/50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </button>
        </form>

        {{-- Mark cancelled --}}
        <form method="POST" action="{{ route('meetings.cancel', [$meeting->project_id, $meeting]) }}"
              data-confirm="{{ __('meetings.confirm_cancel') }}">
            @csrf
            <button type="submit"
                    title="{{ __('meetings.mark_cancelled') }}"
                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-800/50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </form>
    </div>
@endif
