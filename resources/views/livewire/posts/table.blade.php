<div>
    <h2 class="text-xl font-bold mb-4">Posts</h2>
    <table border="1" cellpadding="8" class="w-full">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Content</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
                @livewire('posts.table-row', ['post' => $post], key($post->id))
            @endforeach
        </tbody>
    </table>
</div>
