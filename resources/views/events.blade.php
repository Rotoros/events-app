<!DOCTYPE html>
<html>
<head>
    <title>EventFlow</title>
</head>
<body>

    <h1>Próximos eventos</h1>

    @foreach($events as $event)
        <div>
            <h3>{{ $event->name }}</h3>
            <p>Fecha: {{ $event->date }}</p>
        </div>
        <hr>
    @endforeach

</body>
</html>