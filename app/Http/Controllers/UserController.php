<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware("can:user.index")->only("index");
        $this->middleware("can:user.create")->only("create", "store");
        $this->middleware("can:user.edit")->only("edit", "update");
        $this->middleware("can:user.delete")->only("destroy");
    }

    public function validarForm(Request $request, string $id = null)
    {
        $request->validate([
            "name" => "required|string|min:3|max:100",
            "email" => is_null($id) ? "required|email|unique:users,email" : "required|email|unique:users,email,$id",
            "password" => "sometimes|string|min:3|max:50",
        ]);
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::paginate(10);
        return view("user_index", ["users" => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view("user_create", ["roles" => $roles]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validarForm($request);
        $user = User::create($request->all());
        $user->syncRoles($request->roles);
        return redirect()->route("users.index")->with(["mensaje" => "Usuario creado"]);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        return view("user_edit", ["user" => $user, "roles" => $roles]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $this->validarForm($request, $user->id);
        $user->update($request->all());
        $user->syncRoles($request->roles);
        return redirect()->route("users.index")->with(["mensaje" => "Usuario actualizado"]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->relAlerta()->exists())
            return redirect()->route("users.index")
                ->with(["mensaje" => "El usuario no se puede borrar porque tiene alertas activas", "danger" => "danger"]);
        $user->delete();
        return redirect()->route("users.index")->with(["mensaje" => "Usuario eliminado"]);
    }

    public function password_edit(User $user)
    {
        return view("user_password", ["user" => $user]);
    }

    public function password_update(Request $request, User $user)
    {
        $request->validate([
            "password" => "required|string|min:3|max:50"
        ]);
        $user->update($request->all());
        return redirect()->route("users.index")->with(["mensaje" => "Password actualizado"]);
    }
}
