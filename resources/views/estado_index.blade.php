@extends("layouts.app")

@section("content")

    <div class="container col-md-10">
        <div class="card">
            <div class="card-header">
                Estados
            </div>
            <div class="card-body">

                @if(session("mensaje"))
                    <div class="alert alert-{{session("danger")?"danger":"success"}}">
                        {{session("mensaje")}}
                    </div>
                @endif

                <form action="{{route("estados.index")}}" method="get">
                    <div class="row g-1 align-items-center justify-content-end">
                        <div class="col-md-3">
                            <input type="text" id="descripcion" name="descripcion" value="{{old("descripcion")}}"
                                   class="form-control" placeholder="Buscar por descripción">
                        </div>
                        <div class="col-md-auto text-center">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped table-hover text-center align-middle">
                        <thead>
                        <tr>
                            <th>Id</th>
                            <th>Descripción</th>
                            <th>Color</th>
                            <th>
                                @can("estado.create")
                                    <a href="{{route("estados.create")}}" class="btn btn-primary">Nuevo</a>
                                @endcan
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($estados as $estado)
                            <tr>
                                <td class="text-end">{{$estado->id}}</td>
                                <td>{{$estado->descripcion}}</td>
                                <td><input type="color" value="{{$estado->color}}"></td>
                                <td>
                                    <div class="btn-group">
                                        @can("estado.edit")
                                            <a href="{{route("estados.edit", $estado)}}"
                                               class="btn btn-primary">Editar</a>
                                        @endcan
                                        @can("estado.delete")
                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal{{$estado->id}}">
                                                Borrar
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            <div class="modal fade" id="deleteModal{{$estado->id}}" tabindex="-1"
                                 aria-labelledby="deleteModalLabel"
                                 aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Borrar estado</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            ¿Desea eliminar el registro seleccionado? Esta acción no puede deshacerse.
                                        </div>
                                        <div class="modal-footer">
                                            <form action="{{route("estados.destroy", $estado)}}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Borrar</button>
                                            </form>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                Cancelar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

@endsection
