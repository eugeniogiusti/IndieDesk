{{-- Name Cell --}}
<td class="px-4 py-4">
    <div class="flex flex-wrap items-center gap-2">
        <span class="font-medium text-gray-900 dark:text-white">
            {{ $document->name }}
        </span>
        @if($document->file_extension)
            <span class="rounded bg-gray-100 px-1.5 py-0.5 text-xs font-medium uppercase text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                {{ $document->file_extension }}
            </span>
        @endif
    </div>
    @if($document->notes)
        <div class="text-xs text-gray-500 dark:text-gray-400 truncate max-w-xs mt-1">
            {{ Str::limit($document->notes, 50) }}
        </div>
    @endif
</td>
