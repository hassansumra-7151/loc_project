<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
	<h1>Product Page:{{$mobile}}</h1>
	<hr>
	@foreach($arry as $row)
	<h1>{{$row}}</h1>
	@endforeach
@includeWhen($usertype , 'mobile',['total'=>4] )
<!-- @includeUnless($usertype , 'mobile',['total'=>4] ) -->
<!-- <hr>
@include('mobile',['total'=>4]) -->


</body>
</html>