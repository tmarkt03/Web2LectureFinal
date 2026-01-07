
<x-mainpage>
<br/><br/>
<a href="/crud"> Back to CRUD</a>
    <h4> Create Record</h4>
    <form action="/crud/store" method="POST">
        @csrf
        <label for="manufacturer"> manufacturer </label>
        <input type="text" name="manufacturer" id="manufacturer">
        <br/>
        <label for="type"> type </label>
        <input type="text" name="type" id="type">
        <br/>
        <label for="display"> display</label>
        <input type="text" name="display" id="display">
        <br/>
        <label for="memory"> memory</label>
        <input type="text" name="memory" id="memory">
        <br/>
        <label for="harddisk"> harddisk</label>
        <input type="text" name="harddisk" id="harddisk">
        <br/>
        <label for="videocontroller"> videocontroller</label>
        <input type="text" name="videocontroller" id="videocontroller">
        <br/>
        <label for="price"> price</label>
        <input type="text" name="price" id="price">
        <br/>
        <label for="processorid"> processorid</label>
        <input type="text" name="processorid" id="processorid">
        <br/>
        <label for="opsystemid"> opsystemid</label>
        <input type="text" name="opsystemid" id="opsystemid">
        <br/>
        <label for="pieces"> pieces</label>
        <input type="text" name="pieces" id="pieces">
        <br/>

        <button type="submit"> Save </button>
    </form>
</x-mainpage>
