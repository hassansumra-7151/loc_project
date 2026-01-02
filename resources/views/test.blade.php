<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
	<h1>test page</h1>
	<hr>
	


	@if($name =='Hassan')
	<h3>name: {{$name}}</h3>
	@else()
	<h1>not found your name</h1>
	@endif

</body>
</html>