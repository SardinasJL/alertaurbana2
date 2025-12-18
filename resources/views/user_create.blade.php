@extends("layouts.app")

@section("content")

    <div class="container col-md-10">
        <div class="card">
            <div class="card-header">
                New user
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


                <form action="{{route("users.store")}}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" id="name" name="name" value="{{old("name")}}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" id="email" name="email" value="{{old("email")}}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="text" id="password" name="password" value="{{old("password")}}"
                               class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Roles</label>
                        <div class="row mx-0">
                            @foreach($roles as $role)
                                <div class="form-check form-switch col-md-3">
                                    <label for="{{$role->id}}" class="form-check-label">{{$role->name}}</label>
                                    <input id="{{$role->id}}" name="roles[]" value="{{$role->name}}"
                                           class="form-check-input" type="checkbox" role="switch">
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="{{route("users.index")}}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>

            </div>
        </div>
    </div>

@endsection
