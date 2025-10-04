<tr class="{{ $post->is_archived ? 'opacity-50 text-gray-400' : '' }}">
    <td class="border p-2">{{ $post->id }}</td>
    <td class="border p-2">{{ $post->title }}</td>
    <td class="border p-2">{{ $post->content }}</td>
    <td class="border p-2">
        <div class="flex space-x-2">
            @if(!$post->is_archived)
                <button
                    wire:click="archive"
                    onclick="return confirm('Do you want to archive this post?')"
                    class="bg-blue-500 text-white px-2 py-1 rounded">
                    Archive
                </button>
            @else
                <span class="text-gray-500 self-center">Archived</span>
            @endif

            <button
                wire:click="delete"
                onclick="return confirm('Are you sure you want to delete this post?')"
                class="bg-red-600 text-white px-2 py-1 rounded">
                Delete
            </button>
        </div>
    </td>
</tr>
