@extends("layouts.app")

@section("content")

    <div class="container col-md-10">
        <div class="card">
            <div class="card-header">
                Nuevo rol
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

                <form action="{{route("roles.store")}}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" id="name" name="name" value="{{old("name")}}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Permissions</label>
                        <div class="row mx-0">
                            @foreach($permissions as $permission)
                                <div class="col-md-3 form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           id="{{$permission->id}}"
                                           name="permissions[]" value="{{$permission->name}}">
                                    <label class="form-check-label"
                                           for="{{$permission->id}}">{{$permission->name}}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Nuevo</button>
                        <a href="{{route("roles.index")}}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>

            </div>
        </div>
    </div>

@endsection
