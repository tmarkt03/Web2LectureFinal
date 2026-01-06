@extends("mainpage")
@section("content")
    <a href="/articles"> Back to Articles </a>
    <form action="/articles/update/{{$article->id}}" method="POST">
        @csrf
        <h4> Update Article </h4>
        <label for="title"> Title </label>
        <input type="text" name="title" id="title" value="@if(!empty($article)) {{$article->title}} @endif">
        <br/><br/>
        <label for="description"> Description </label>
        <textarea name="description" id="description">@if(!empty($article)){{$article->description}}@endif</textarea>
        <br/><br/>
        <button type="submit"> Update </button>
    </form>
@stop
