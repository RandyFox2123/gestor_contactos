<?php
namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\Tipo_Contacto;
use Illuminate\Http\Request;

class contactos_controlador extends Controller
{
    public function login(){
        return view('login');
    }

    public function crear_perfil(){
        return view('crear_usuario');
    }

    public function index(){
        return view('index');
    }

    public function panel_contactos(Request $request)
    {
        $tipos = Tipo_Contacto::all();
    
        $query = Contacto::with('tipo_contacto');
    
        if ($request->filled('buscar')) {
            $query->where(function ($q) use ($request) {
                $q->where('nombre', 'like', '%'.$request->buscar.'%')
                ->orWhere('apellido', 'like', '%'.$request->buscar.'%');
            });
        }
    
        if ($request->filled('tipo')) {
            $query->where('fk_tipo_contacto', $request->tipo);
        }
    
        $contactos = $query->paginate(10)->withQueryString();
        #contactos = $query->simplePaginate(10)->withQueryString();

        return view('panel', compact('contactos', 'tipos'));
    }


    public function crear_contacto(){
        $tipos = Tipo_Contacto::all();
        return view('crear_contacto', compact('tipos'));
    }

    public function guardar_contacto(Request $request){
        $request->validate([
            'nombre' => 'required|string|max:250',
            'telefono1' => 'required|string|max:15',
            'fk_tipo_contacto' => 'required|exists:tipo_contacto,id_tipo_contacto',
            'apellido' => 'nullable|string|max:250',
            'telefono2' => 'nullable|string|max:15',
            'telefono3' => 'nullable|string|max:15',
            'correo' => 'nullable|email',
            'detalles' => 'nullable'
        ]);

        Contacto::create($request->all());

        return redirect()->route('panel_contactos')->with('success', 'Contacto creado correctamente.');
    }

    public function editar_contacto($id){
        $contacto = Contacto::with('tipo_contacto')->findOrFail($id);
        $tipos = Tipo_Contacto::all();
        return view('actualizar_contacto', compact('contacto', 'tipos'));
    }


    public function consultar_contacto($id){
        $contacto = Contacto::with('tipo_contacto')->findOrFail($id);
        $tipos = Tipo_Contacto::all();
        return view('consultar_contacto', compact('contacto', 'tipos'));
    }


    public function actualizar_contacto(Request $request, $id){
        $request->validate([
            'nombre' => 'required|string|max:250',
            'telefono1' => 'required|string|max:15',
            'fk_tipo_contacto' => 'required|exists:tipo_contacto,id_tipo_contacto',
            'apellido' => 'nullable|string|max:250',
            'telefono2' => 'nullable|string|max:15',
            'telefono3' => 'nullable|string|max:15',
            'correo' => 'nullable|email',
            'detalles' => 'nullable'
        ]);

        $contacto = Contacto::findOrFail($id);
        $contacto->update($request->all());

        return redirect()->route('panel_contactos')->with('success', 'Contacto actualizado correctamente.');
    }

    public function eliminar_contacto($id) {
        $contacto = Contacto::findOrFail($id);
        $contacto->delete();
        return redirect()->route('panel_contactos')->with('success', 'Contacto eliminado correctamente.');
    }
}
