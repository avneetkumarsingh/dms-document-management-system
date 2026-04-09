<form method="POST" action="{{ route('projects.docs.store', $project) }}">
    @csrf

    <input type="text" name="title" placeholder="Doc Title">

    <textarea id="editor" name="content" rows="15">
        {{ old('content') }}
    </textarea>

    <button type="submit">Save</button>
</form>
