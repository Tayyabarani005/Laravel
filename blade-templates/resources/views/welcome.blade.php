<h1>Firts Page : Wellcome</h1>
{{5+3}}

<br><br>

{{"Heloo Laravel YOu are intresting"}}
{!!"<h1>Tayyaba Rani</h1>"!!}
{!!"
<script>alert('Attention')</script>"!!}

@php
$user = 'tayyaba';
@endphp
{{$user}}

@php
$array = ["Tayyaba","Eelaf","Hina","Lubaba","Aimen"];
@endphp
<ul>
    @foreach($array as $a)
    <li>{{$a}}</li>
    @endforeach
</ul>


<ul>
    @foreach($array as $a)
    <li>{{$loop->index}} - {{$a}}</li>
    @endforeach
</ul>


<ul>
    @foreach($array as $a)
    <li>{{$loop->iteration}} - {{$a}}</li>
    @endforeach
</ul>

<ul>
    @foreach($array as $a)
    <li>{{$loop->count}} - {{$a}}</li>
    @endforeach
</ul>

<ul>
    @foreach($array as $a)
    @if($loop->first)
    <li style="color:red;"> - {{$a}}</li>
    @elseif($loop->last)
    <li style="color:green;"> - {{$a}}</li>
    @else
    <li> - {{$a}}</li>
    @endif
    @endforeach
</ul>


@php
$fruits = ["Apple","Banana","Mango","Orange","Melon"];
@endphp

@include('pages.header', ['names' => $fruits])
@include('pages.footer')

@includeIf('pages.content')
@includeWhen(true,'pages.header', ['names' => $fruits])