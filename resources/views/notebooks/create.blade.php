<h1>Create Notebook</h1>

<form method="POST" action="{{ route('notebooks.store') }}">
    @csrf

    <input name="manufacturer" placeholder="Manufacturer">
    <input name="type" placeholder="Type">
    <input name="display" placeholder="Display">
    <input name="memory" placeholder="Memory">
    <input name="harddisk" placeholder="Harddisk">
    <input name="videocontroller" placeholder="Video Controller">
    <input name="price" placeholder="Price">
    <input name="pieces" placeholder="Pieces">

    <select name="processorid">
        @foreach($processors as $p)
            <option value="{{ $p->id }}">{{ $p->name }}</option>
        @endforeach
    </select>

    <select name="opsystemid">
        @foreach($opsystems as $o)
            <option value="{{ $o->id }}">{{ $o->name }}</option>
        @endforeach
    </select>

    <button type="submit">Save</button>
</form>
