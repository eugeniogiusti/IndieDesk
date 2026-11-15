{{-- Status Cell --}}
<td class="px-6 py-4 whitespace-nowrap">
    <div class="flex flex-col items-start gap-1.5">
        <x-meetings.status-badge :status="$meeting->status" />
        @include('meetings.partials._status-actions')
    </div>
</td>
