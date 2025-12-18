@extends("layouts.app")

@section("content")

    <div class="container col-md-10">
        <div class="card">
            <div class="card-header">
                Editar alerta
            </div>
            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{$error}}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{route("alertas.update", $alerta)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3" style="display: none">
                        <div class="row">
                            <div class="col-6">
                                <label for="latitud" class="form-label">Latitud</label>
                                <input type="text" id="latitud" name="latitud"
                                       value="{{old("latitud", $alerta->latitud)}}"
                                       class="form-control" readonly>
                            </div>
                            <div class="col-6">
                                <label for="longitud" class="form-label">Longitud</label>
                                <input type="text" id="longitud" name="longitud"
                                       value="{{old("longitud", $alerta->longitud)}}"
                                       class="form-control" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea id="descripcion" name="descripcion"
                                  class="form-control">{{old("descripcion", $alerta->descripcion)}}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input type="text" id="direccion" name="direccion"
                                   value="{{old("direccion", $alerta->direccion)}}"
                                   class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="foto" class="form-label">Foto</label>
                            <input type="file" id="foto" name="foto" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="estado_id" class="form-label">Estado</label>
                            <select name="estado_id" id="estado_id" class="form-select">
                                @foreach($estados as $estado)
                                    <option value="{{$estado->id}}"
                                        {{$estado->id==old("estado_id", $alerta->estado_id)?"selected":""}}>
                                        {{$estado->descripcion}}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="fecha" class="form-label">Fecha</label>
                            <input type="date" id="fecha" name="fecha" value="{{old("fecha", $alerta->fecha)}}"
                                   class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="map" class="form-label">Ubicación</label>
                        <div id="map" style="height: 400px"></div>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="{{route("alertas.index")}}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>

            </div>
        </div>
    </div>

@endsection

@section("script")
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        var map = L.map('map').setView([{{old("latitud","$alerta->latitud")}}, {{old("longitud","$alerta->longitud")}}], 17);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(map);
        var marker = L.marker([{{old("latitud","$alerta->latitud")}}, {{old("longitud","$alerta->longitud")}}]).addTo(map);
        map.on('move', function () {
            var center = map.getCenter(); // Obtiene el centro del mapa
            marker.setLatLng(center); // Establece la posición del marcador en el centro
            let markerCoordinate = marker._latlng;
            document.getElementById("latitud").value = markerCoordinate.lat;
            document.getElementById("longitud").value = markerCoordinate.lng;
        });
        map.fire('move');
    </script>
@endsection
