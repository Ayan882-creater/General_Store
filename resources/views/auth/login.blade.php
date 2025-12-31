@extends("layout")

@section("content")

<center>

<br><br>
<h1>Login</h1>
<br><br>
<form action="/login" method="post" >
@csrf

<label for="">Email</label>
<input type="email" name="email">
<br><br>
<label for="">Password</label>
<input type="password" name="password">

<br><br>
<button type="submit">Login</button>



</form>
</center>
@endsection