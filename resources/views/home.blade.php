<h1>home page</h1><br>


<a href="/about">about</a>
<a href="{{ route('mypost') }}">post</a>

<table border="1px" cellspacing="0">
	<tr>
		<td>sr no</td>
		<td>name</td>
		<td>email</td>
		<td>mobile</td>
	</tr>
	@foreach($display as $key => $row)
	<tr>
		<td>{{$key+1}}</td>
		<td>{{$row->name}}</td>
		<td>{{$row->email}}</td>
		<td>{{$row->mobile}}</td>
	</tr>
	@endforeach
</table>