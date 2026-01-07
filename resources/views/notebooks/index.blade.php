<h1>Notebooks</h1>

<a href="{{ route('notebooks.create') }}">Create New</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Manufacturer</th>
        <th>Type</th>
        <th>Price</th>
        <th>Actions</th>
    </tr>

    @foreach($notebooks as $notebook)
        <tr>
            <td>{{ $notebook->id }}</td>
            <td>{{ $notebook->manufacturer }}</td>
            <td>{{ $notebook->type }}</td>
            <td>{{ $notebook->price }}</td>
            <td>
                <a href="{{ route('notebooks.edit', $notebook) }}">Edit</a>
                <form action="{{ route('notebooks.destroy', $notebook) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
