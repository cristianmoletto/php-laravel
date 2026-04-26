<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prova Laravel</title>
</head>
<body>
    <nav>
        <ul>
            
            <li><a href="{{ route("home") }}">Home</a></li>  
            <li><a href="{{ route("profilo") }}">Profilo</a></li>  
            <li><a href="{{route("carrello")}}">Carrello</a></li> 
        </ul>
    </nav>
    <h1>Ciao Laravel!</h1>
    <p>
        {{ $informazioni }}
    </p>
</body>
</html>