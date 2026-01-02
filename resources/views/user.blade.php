<h1>User Login</h1>
<form action="call" method="POST">
	@csrf
	{{method_field('delete')}}
	<input type="text" name="name" placeholder="name">
	<br><br>
	<input type="text" name="password" placeholder="password">
	<br><br>
	<button type="submit">submit</button>
</form>