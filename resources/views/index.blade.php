@extends("mainpage")
@section("content")
        <br/><br/>
        <a href="articles/create"> Add New </a>
        <br/><br/>
        <table>
            <tr>
                <th> Id </th>
                <th> Title </th>
                <th> Description </th>
                <th> Action </th>
            </tr>
            @foreach($articles as $article)
                <tr>
                    <td> {{$article->id}} </td>
                    <td> {{$article->title}} </td>
                    <td> {{$article->description}} </td>
                    <td>
                        <a href="articles/show/{{$article->id}}">View</a>
                        <a href="articles/edit/{{$article->id}}">Edit</a>
                        <a href="articles/delete/{{$article->id}}">Delete</a>
                    </td>
                </tr>
            @endforeach
        </table>
@stop



