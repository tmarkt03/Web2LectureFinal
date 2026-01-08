<x-mainpage>
<body>
    <h1>Notebook List</h1>
    <a href="/notebooks/crud">Go to CRUD</a>
    <table border="1" cellpadding="5">
        <tr>
            <th>Manufacturer</th>
            <th>Type</th>
            <th>Display</th>
            <th>Memory (MiB)</th>
            <th>Disk (GB)</th>
            <th>Graphics</th>
            <th>Price (£)</th>
            <th>Processor</th>
            <th>OS</th>
            <th>Stock</th>
        </tr>

        @foreach ($notebooks as $n)
        <tr>
            <td>{{ $n->manufacturer }}</td>
            <td>{{ $n->type }}</td>
            <td>{{ $n->display }}</td>
            <td>{{ $n->memory }}</td>
            <td>{{ $n->harddisk }}</td>
            <td>{{ $n->videocontroller }}</td>
            <td>{{ $n->price }}</td>
            <td>{{ $n->processor->manufacturer }} {{ $n->processor->type }}</td>
            <td>{{ $n->opsystem->osname }}</td>
            <td>{{ $n->pieces }}</td>
        </tr>
        @endforeach
    </table>
</body>
</x-mainpage>
