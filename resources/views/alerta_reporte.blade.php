<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte de alertas</title>
    <style>
        @page {
            margin: 1cm;
            font-family: Arial;
        }

        .contadorDePaginas::after {
            content: counter(page);
        }

        body {
            margin: 2.5cm 0cm;
            color: black;
        }

        header {
            position: fixed;
            top: 0cm;
            left: 0cm;
            right: 0cm;
            height: 2cm;
            background-color: #b6efe6;
            text-align: center;
        }

        footer {
            position: fixed;
            bottom: 0cm;
            left: 0cm;
            right: 0cm;
            height: 2cm;
            background-color: #b6efe6;
            text-align: center;
        }
        main {
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid;
        }

        footer table td {
            height: 1.9cm;
            text-align: center;
        }

        header table td {
            height: 1.9cm;
            text-align: center;
        }

        tfoot td {
            font-weight: bold;
        }
    </style>
</head>
<body>
<header>
    <table>
        <tr>
            <td width="33%"><img src="{{public_path("imagenes/tupiza.jpg")}}" height="50" alt=""></td>
            <td width="33%">ALERTAS URBANAS EN LA CIUDAD DE TUPIZA</td>
            <td width="33%"><p class="contadorDePaginas">Página </p></td>
        </tr>
    </table>
</header>
<main>
    <table>
        <thead>
        <tr>
            <th>Id</th>
            <th>Descripción</th>
            <th>Dirección</th>
            <th>Lat./Long.</th>
            <th>Foto</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Usuario</th>
        </tr>
        </thead>
        <tbody>
        @foreach($alertas as $alerta)
            <tr>
                <td>{{$alerta->id}}</td>
                <td>{{$alerta->descripcion}}</td>
                <td>{{$alerta->direccion}}</td>
                <td>{{$alerta->latitud}}<br>{{$alerta->longitud}}</td>
                <td style="text-align: center" ><img src="{{public_path("imagenes/$alerta->foto")}}" height="50" style="max-width: 100px;"></td>
                <td>{{\Carbon\Carbon::parse($alerta->fecha)->format("d-m-Y")}}</td>
                <td>{{$alerta->relEstado->descripcion}}</td>
                <td>{{$alerta->relUser->name}}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <td colspan="8">Cantidad de alertas del tipo "peligro": {{$alertas->where("estado_id",1)->count()}}</td>
        </tr>
        <tr>
            <td colspan="8">Cantidad de alertas del tipo "precaución": {{$alertas->where("estado_id",2)->count()}}</td>
        </tr>
        <tr>
            <td colspan="8">Cantidad de alertas del tipo "solucionado": {{$alertas->where("estado_id",3)->count()}}</td>
        </tr>
        <tr>
            <td colspan="8">CANTIDAD TOTAL DE ALERTAS: {{$alertas->count()}}</td>
        </tr>
        </tfoot>
    </table>
</main>
<footer>
    <table>
        <tr>
            <td>{{now()}}</td>
        </tr>
    </table>
</footer>

</body>
</html>
