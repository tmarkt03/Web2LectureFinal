<x-mainpage>
<br><br>
<a href="/crud"> Back to CRUD</a>
    <h4> Show CRUD</h4>
    <label for="manufacturer"> manufacturer </label>
    <textarea readonly name="manufacturer"id="manufacturer"> @if(!empty($notebook)) {{$notebook->pieces}} @endif</textarea>
    <br>
    <label for="type"> type</label>
    <textarea readonly name="type" id="type">@if(!empty($notebook)) {{$notebook->type}} @endif</textarea>
    <br>
    <label for="display"> display</label>
    <textarea readonly name="display" id="display">@if(!empty($notebook)) {{$notebook->display}} @endif</textarea>
    <br>
    <label for="memory"> memory</label>
    <textarea readonly name="memory" id="memory">@if(!empty($notebook)) {{$notebook->memory}} @endif</textarea>
    <br>
    <label for="harddisk"> harddisk</label>
    <textarea readonly name="harddisk" id="harddisk">@if(!empty($notebook)) {{$notebook->harddisk}} @endif</textarea>

    <br>
    <label for="videocontroller"> videocontroller</label>
    <textarea readonly name="videocontroller" id="videocontroller">@if(!empty($notebook)) {{$notebook->videocontroller}} @endif</textarea>
    <br>
    <label for="price"> price</label>
    <textarea readonly name="price" id="price">@if(!empty($notebook)) {{$notebook->price}} @endif</textarea>
    <br>
    <label for="processorid">processorid </label>
    <textarea readonly name="processorid" id="processorid">@if(!empty($notebook)) {{$notebook->processorid}} @endif</textarea>
    <br>
    <label for="opsystemid"> opsystemid</label>
    <textarea readonly name="opsystemid" id="opsystemid">@if(!empty($notebook)){{$notebook->opsystemid}}@endif</textarea>
    <br>
    <label for="pieces"> pieces</label>
    <textarea readonly name="pieces" id="pieces">@if(!empty($notebook)){{$notebook->pieces}}@endif</textarea>

    </x-mainpage>
