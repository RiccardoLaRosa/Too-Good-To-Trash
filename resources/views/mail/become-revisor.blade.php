<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <div>
        <h2>Ciao! {{ $user->name }} vuole diventare revisore! </h2>
        <p> La sua mail è {{ $user->email }}</p>
        <p> Per accettare clicca il pulsante sotto</p>
        <div> <a href=""> Accetta la richiesta</a>
            <a href=""> Rifiuta la richiesta</a>
        </div>
    </div>
</body>

</html>
