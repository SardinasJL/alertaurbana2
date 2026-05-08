<?php

namespace App\Http\Controllers;

use App\Models\Alerta;
use App\Models\Estado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class APIAlertaController extends Controller
{
    public function __construct()
    {
        //$this->middleware("can:alerta.index")->only("index");
        $this->middleware("can:alerta.edit")->only("edit", "update");
        $this->middleware("can:alerta.create")->only("create", "store");
        $this->middleware("can:alerta.delete")->only("destroy");
    }

    public function validarForm(Request $request, bool $isStore)
    {
        $request->validate([
            "descripcion" => "required|string|min:3|max:200",
            "direccion" => "required|string|min:3|max:100",
            "latitud" => "required|numeric|min:-21.51722|max:-21.38030",
            "longitud" => "required|numeric|min:-65.7849|max:-65.64798",
            "foto" => $isStore ? "required|image|mime:jpg,jpeg,png|max:2048"
                : "image|mime:jpg,jpeg,png|max:2048",
            "fecha" => "required|date|before:2050-12-31|after:2025-01-01",
            "user_id" => "required|numeric|min:1",
            "estado_id" => "required|numeric|min:1"
        ], [
            "latitud.min" => "La ubicación debe estar dentro del radio urbano de la ciudad de Tupiza",
            "latitud.max" => "La ubicación debe estar dentro del radio urbano de la ciudad de Tupiza",
            "longitud.min" => "La ubicación debe estar dentro del radio urbano de la ciudad de Tupiza",
            "longitud.max" => "La ubicación debe estar dentro del radio urbano de la ciudad de Tupiza",
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $alertas = Alerta::where("descripcion", "like", "%$request->descripcion%")
            ->where("direccion", "like", "%$request->direccion%");
        if ($request->estado_id)
            $alertas = $alertas->where("estado_id", "=", "$request->estado_id");
        $alertas = $alertas->orderBy("estado_id")
            ->orderBy("fecha", "desc")->with(["relUser", "relEstado"])
            ->paginate(3);
        return response()->json($alertas, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request["user_id"] = Auth::id();
        $this->validarForm($request, true);
        if ($foto = $request->file("foto")) {
            $input = $request->all();
            $fotoNombre = date("YmdHis") . "." . $foto->getClientOriginalExtension();
            $fotoRuta = "imagenes";
            $foto->move($fotoRuta, $fotoNombre);
            $input["foto"] = $fotoNombre;
            $nuevaAlerta = Alerta::create($input);
        } else
            $nuevaAlerta = Alerta::create($request->all());
        return response()->json($nuevaAlerta->load(["relUser", "relEstado"]), 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Alerta $alerta)
    {
        return response()->json($alerta, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alerta $alerta)
    {
        $request["user_id"] = Auth::id();
        $this->validarForm($request, false);
        $this->authorize("update", $alerta);
        if ($foto = $request->file("foto")) {
            $archivoAEliminar = "imagenes/$alerta->foto";
            if (file_exists($archivoAEliminar))
                unlink($archivoAEliminar);
            $input = $request->all();
            $fotoNombre = date("YmdHis") . "." . $foto->getClientOriginalExtension();
            $fotoRuta = "imagenes";
            $foto->move($fotoRuta, $fotoNombre);
            $input["foto"] = $fotoNombre;
            $alerta->update($input);
        } else
            $alerta->update($request->all());
        return response()->json($alerta->load(["relUser", "relEstado"]), 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alerta $alerta)
    {
        $this->authorize("delete", $alerta);//ver la policy respectiva, ctrl+click
        $archivoAEliminar = "imagenes/$alerta->foto";
        if (file_exists($archivoAEliminar))
            unlink($archivoAEliminar);
        $alerta->delete();
        return response()->json($alerta, 200);
    }
}
