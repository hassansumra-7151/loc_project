<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
	<style>
		.myclass{
			color: red;
		}
	</style>
	<h1>title page</h1>
	<hr>
	@php
      $data ='Card description';
	@endphp
	<x-card title='card title 1' subTitle='card subtitle 1' :description=$data class='myclass'   />
	
	<x-card title='card title 2' subTitle='card subtitle 2' :description=$data   />
	
	<x-card title='card title 3' subTitle='card subtitle 3' :description=$data   />
	
</body>
</html>