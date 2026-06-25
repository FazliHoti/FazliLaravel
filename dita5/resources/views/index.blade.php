<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    {{-- Variable --}}
    <?php echo $name; ?>
    <p>Hello, {{ $name }}!</p>

    {{-- Script --}}
    <p>Hello, {{ $script }}!</p>
    <p>Hello, <?php echo $script; ?>!</p>

    {{-- HTML --}}
    <p>Hello, {{ $html }}!</p>
    <p>Hello, <?php echo $html; ?>!</p>

    {{-- Array --}}
    <p>Hello, {{ $array[0] }}!</p>

    {{-- Object --}}
    <p>Hello, {{ $object->name }}!</p>

    {{--Direktivat ne Blade--}}
    <hr>
    <hr>
    {{-- Kushtet if, else if, switch --}}
        @if ($name == 'Fazli')
            <p>Hello, {{ $name }}!</p>
        @else
            <p>Hello, Guest!</p>
        @endif

    {{-- Switch --}}
    @switch ($name)
        @case('Fazli')
            <p>Hello, {{ $name }}!</p>
            @break
        @case('John')
            <p>Hello, {{ $name }}!</p>
            @break
        @default
            <p>Hello, Guest!</p>
    @endswitch

    {{-- Loop --}}
    @for ($i = 0; $i < count($array); $i++)
        <p>{{ $array[$i] }}</p>
    @endfor

    @foreach ($array as $item)
        <p>{{ $item }}</p>
    @endforeach

    @while ($name != 'Fazli')
        <p>Hello, {{ $name }}!</p>
        @break
    @endwhile

    @php
        $count = 0;
    @endphp
    @while ($count < 5)
        <p>Count: {{ $count }}</p>
        <?php $count++; ?>
    @endwhile

    {{--Do while--}}
   @foreach ($array as $item)
        @if ($item == 'Fazli')
            <p>Found, {{ $item }}!</p>
            @break
        @endif
    @endforeach

    @foreach ($subject as $x)
    {{$x}}
    @endforeach

    @forelse ($subject as $sub)
    {{$sub}}
    @empty
    <p>No subjects found.</p>
    @endforelse

    @auth
        <p>Welcome, authenticated user!</p>
    @endauth

    @guest
        <p>I am a guest!</p>
    @endguest

    @sayHello
    {{ $username }}
    <br>
    @sayHello('Fazli')
    @toUppercase(Fazli)
