@extends("layouts.app")

@section("content")

    <div class="container col-md-10">
        <div class="card">
            <div class="card-header">
                Alertas en la ciudad de Tupiza
            </div>
            <div class="card-body">

                @if(session("mensaje"))
                    <div class="alert alert-{{session("danger")?"danger":"success"}}">
                        {{session("mensaje")}}
                    </div>
                @endif

                <form action="{{route("alertas.index")}}" method="get">
                    <div class="row g-1 align-items-center justify-content-end mb-3">
                        <div class="col-md-3">
                            <input type="text" id="descripcion" name="descripcion" value="{{old("descripcion")}}"
                                   placeholder="Buscar por descripción" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <input type="text" id="direccion" name="direccion" value="{{old("direccion")}}"
                                   placeholder="Buscar por dirección" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <select id="estado_id" name="estado_id" class="form-select">
                                <option value="">Todos</option>
                                @foreach($estados as $estado)
                                    <option value="{{$estado->id}}" {{$estado->id==old("estado_id")?"selected":""}}>
                                        {{$estado->descripcion}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-auto text-center">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                        </div>
                    </div>
                </form>

                <div class="btn-group mb-3">
                    <a href="{{route("alertas.create")}}" class="btn btn-primary">Nueva alerta</a>
                    <a href="{{route("alertas.reporte")}}" class="btn btn-info" target="_blank">Reporte de las
                        alertas</a>
                </div>
                <div class="row g-3 mb-3">
                    @foreach($alertas as $alerta)
                        <div class="col-md-4">
                            <div class="card h-100">
                                <div class="card-header text-white"
                                     style="background-color: {{$alerta->relEstado->color}}">
                                    {{$alerta->relEstado->descripcion}}
                                </div>
                                <img src="{{url("imagenes/$alerta->foto")}}" class="card-img-top object-fit-contain"
                                     height="200" style="background-color: #eeeeee">
                                <div class="card-body">
                                    <b>ID:</b> {{$alerta->id}}
                                    <h5 class="card-title">📍 {{$alerta->direccion}}</h5>
                                    <p class="card-text">{{$alerta->descripcion}}</p>
                                    <div class="text-center">
                                        <div class="btn-group">
                                            <a href="https://www.openstreetmap.org/export/embed.html?bbox={{$alerta->longitud-0.0034}}%2C{{$alerta->latitud-0.0016}}%2C{{$alerta->longitud+0.0034}}%2C{{$alerta->latitud+0.0016}}&layer=mapnik&marker={{$alerta->latitud}}%2C{{$alerta->longitud}}"
                                               class="btn btn-primary" target="_blank">Ubicación</a>
                                            @can('update', $alerta)
                                                <a href="{{route("alertas.edit", $alerta)}}"
                                                   class="btn btn-info">Editar</a>
                                            @endcan
                                            @can("delete", $alerta)
                                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                        data-bs-target="#deleteModal{{$alerta->id}}">
                                                    Eliminar
                                                </button>
                                            @endcan
                                        </div>
                                    </div>

                                </div>
                                <div class="card-footer text-center">
                                    Reportado por: {{$alerta->relUser->name}}
                                    el {{\Carbon\Carbon::parse($alerta->fecha)->format('d-m-Y')}}
                                </div>
                            </div>
                        </div>

                        <!-- Modal -->
                        <div class="modal fade" id="deleteModal{{$alerta->id}}" tabindex="-1"
                             aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Eliminar alerta</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        ¿Desea eliminar la alerta seleccionada? Esta acción no puede deshacerse.
                                    </div>
                                    <div class="modal-footer">
                                        <form action="{{route("alertas.destroy", $alerta)}}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Eliminar</button>
                                        </form>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @endforeach
                </div>

                {{$alertas->links("pagination::bootstrap-4")}}

            </div>
        </div>
    </div>

@endsection
