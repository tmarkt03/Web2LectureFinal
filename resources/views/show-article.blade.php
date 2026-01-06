@extends("mainpage")
@section("content")
    <a href="/articles"> Back to Articles </a>
    <h4> Show Article </h4>
    <label for="title"> Title </label>
    <input type="text" readonly name="title" id="title" value="@if(!empty($article)) {{$article->title}} @endif">
    <br/><br/>
    <label for="description"> Description </label>
    <textarea readonly name="description" id="description">@if(!empty($article)) {{$article->description}} @endif</textarea>
@stop
