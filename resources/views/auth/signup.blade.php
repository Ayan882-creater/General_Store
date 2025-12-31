@extends("layout")

@section("content")

<center>

<br><br>
<h1>Register</h1>
<br><br>
<form action="/register" method="post" >
@csrf

<label for="">Name</label>
<input type="text" name="name">
<br><br>
<label for="">Email</label>
<input type="email" name="email">
<br><br>
<label for="">Password</label>
<input type="password" name="password">
<br><br>
<label for="">Conform Password</label >
<input type="password" name="password_confirmation" >
<br><br>
<button type="submit">Register</button>



</form>
</center>
@endsection