<?php

namespace App\Http\Controllers;

use App\Models\Alerta;
use App\Models\Estado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class AlertaController extends Controller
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
        session()->flashInput($request->input());
        $alertas = Alerta::where("descripcion", "like", "%$request->descripcion%")
            ->where("direccion", "like", "%$request->direccion%");
        if ($request->estado_id)
            $alertas = $alertas->where("estado_id", "=", "$request->estado_id");
        $alertas = $alertas->orderBy("estado_id")
            ->orderBy("fecha", "desc")
            ->paginate(3);
        $estados = Estado::all();
        return view("alerta_index", ["alertas" => $alertas, "estados" => $estados]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $estados = Estado::all();
        return view("alerta_create", ["estados" => $estados]);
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
            Alerta::create($input);
        } else
            Alerta::create($request->all());
        return redirect()->route("alertas.index")->with(["mensaje" => "Alerta creada"]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Alerta::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $estados = Estado::all();
        $alerta = Alerta::findOrFail($id);
        $this->authorize("update", $alerta);
        return view("alerta_edit", ["estados" => $estados, "alerta" => $alerta]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request["user_id"] = Auth::id();
        $this->validarForm($request, false);
        $alerta = Alerta::findOrFail($id);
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
        return redirect()->route("alertas.index")->with(["mensaje" => "Alerta editada"]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $alerta = Alerta::findOrFail($id);
        $this->authorize("delete", $alerta);//ver la policy respectiva, ctrl+click
        $archivoAEliminar = "imagenes/$alerta->foto";
        if (file_exists($archivoAEliminar))
            unlink($archivoAEliminar);
        $alerta->delete();
        return redirect()->route("alertas.index")->with(["mensaje" => "Alerta eliminada"]);
    }

    public function reporte()
    {
        $alertas = Alerta::all();
        //return view("alerta_reporte", ["alertas" => $alertas]);
        $pdf = App::make("dompdf.wrapper");
        $pdf->loadView("alerta_reporte", ["alertas" => $alertas]);
        $pdf->setPaper("letter", "portrait")->setWarnings(false);
        return $pdf->stream();
    }

    public function index_misalertas(Request $request)
    {
        session()->flashInput($request->input());
        $alertas = Alerta::where("descripcion", "like", "%$request->descripcion%")
            ->where("direccion", "like", "%$request->direccion%");
        if ($request->estado_id)
            $alertas = $alertas->where("estado_id", "=", "$request->estado_id");
        $alertas = $alertas->where("alertas.user_id", Auth::id());
        $alertas = $alertas->orderBy("estado_id")
            ->orderBy("fecha", "desc")
            ->paginate(3);
        $estados = Estado::all();
        return view("alerta_misalertas", ["alertas" => $alertas, "estados" => $estados]);
    }
}
