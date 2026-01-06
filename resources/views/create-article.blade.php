@extends("mainpage")
@section("content")
    <a href="/articles"> Back to Articles </a>
    <h4> Create Article </h4>
    <form action="/articles/store" method="POST"> 
        @csrf                      
        <label for="title"> Title </label>
        <input type="text" name="title" id="title">
        <br/><br/>        
        <label for="description"> Description </label>
        <textarea name="description" id="description"></textarea>
        <br/><br/>
        <button type="submit"> Save </button>
    </form>
@stop