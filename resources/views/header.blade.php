
<div>
  @if (!Auth::check())
    <a href="/login">Login</a>
  @endif
  @if (!Auth::check())
    <a href="/register">Register</a>
  @endif
  <a href="/introduction">Mainpage</a>
  <a href="/articles/create">Contact</a>
  <a href="/notebooks">Notebooks</a>
  @if (Auth::check())
    <a href="/user">User</a>
    <a href="/articles">Messages</a>
    @if (Auth::User()->role==1)
      <a href='/admin'>Admin</a>
    @endif
    <form method="post" action="/logout" style="display:inline;">
      @csrf
      <input type="submit" value="Logout">
    </form>
  @endif





</div>
