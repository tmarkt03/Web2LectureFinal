<x-mainpage>
        <br/><br/>
        <a href="crud/create"> Add New </a>
        <br/><br/>
        <table>
            <tr>
                <th> Id </th>
                <th> Title </th>
                <th> Description </th>
                <th> Action </th>
            </tr>
            @foreach($notebooks as $notebook)
                <tr>
                    <td> {{$notebook->id}} </td>
                    <td> {{$notebook->manufacturer}} </td>
                    <td> {{$notebook->type}} </td>
                    <td> {{$notebook->display}} </td>
                    <td> {{$notebook->memory}} </td>
                    <td> {{$notebook->harddisk}} </td>
                    <td> {{$notebook->videocontroller}} </td>
                    <td> {{$notebook->price}} </td>
                    <td> {{$notebook->processorid}} </td>
                    <td> {{$notebook->opsystemid}} </td>
                    <td> {{$notebook->pieces}} </td>
                    <td>
                        <a href="crud/show/{{$notebook->id}}">View</a>
                        <a href="crud/edit/{{$notebook->id}}">Edit</a>
                        <a href="crud/delete/{{$notebook->id}}">Delete</a>
                    </td>
                </tr>
            @endforeach
        </table>
</x-mainpage>


