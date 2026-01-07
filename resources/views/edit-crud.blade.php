<x-mainpage>
<br/><br/>
<a href="/crud"> Back to CRUD</a>
    <form action="/crud/update/{{$notebook->id}}" method="POST">
        @csrf
        <h4> Update CRUD</h4>
        <label for="manufacturer"> manufacturer </label>
        <input type="text" name="manufacturer" id="manufacturer" value="@if(!empty($notebook)) {{$notebook->manufacturer}} @endif">
    <br>
        <label for="type"> type</label>
        <input type="text" name="type" id="type" value="@if(!empty($notebook)) {{$notebook->type}} @endif">
    <br>
        <label for="display"> display</label>
        <input type="text" name="display" id="display" value="@if(!empty($notebook)) {{$notebook->display}} @endif">
    <br>
        <label for="memory"> memory</label>
        <input type="text" name="memory" id="memory" value="@if(!empty($notebook)) {{$notebook->memory}} @endif">
    <br>
        <label for="harddisk"> harddisk</label>
        <input type="text" name="harddisk" id="harddisk" value="@if(!empty($notebook)) {{$notebook->harddisk}} @endif">
    <br>
        <label for="videocontroller"> videocontroller</label>
        <input type="text" name="videocontroller" id="videocontroller" value="@if(!empty($notebook)) {{$notebook->videocontroller}} @endif">
    <br>
        <label for="price"> price</label>
        <input type="text" name="price" id="price" value="@if(!empty($notebook)) {{$notebook->price}} @endif">
    <br>
        <label for="processorid">processorid </label>
        <input type="text" name="processorid" id="processorid" value="@if(!empty($notebook)) {{$notebook->processorid}} @endif">
    <br>
        <label for="opsystemid"> opsystemid</label>
        <input type="text" name="opsystemid" id="opsystemid" value="@if(!empty($notebook)) {{$notebook->opsystemid}} @endif">
    <br>
        <label for="pieces"> pieces</label>
        <input type="text" name="pieces" id="pieces" value="@if(!empty($notebook)) {{$notebook->pieces}} @endif">

        <br/><br/>
        <button type="submit"> Update </button>
    </form>
</x-mainpage>
