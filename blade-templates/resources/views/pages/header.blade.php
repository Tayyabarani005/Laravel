<h1>Header page</h1>
@foreach($names as $n)
<p>{{$n}}</p>
@endforeach


@forelse($names as $n)
<p>{{$n}}</p>
@empty
<p>No value found</p>
@endforelse