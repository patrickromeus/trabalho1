<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class ItemController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function buscar(Request $request)
    {
        $query = Item::query();

        if ($request->categoria) {
            $query->where('categoria', $request->categoria);
        }

        if ($request->raridade) {
            $query->where('raridade', $request->raridade);
        }

        if ($request->busca) {
            $query->where('nome', 'like', '%' . $request->busca . '%');
        }

        $items = $query->get();

        return view('partials.lista', compact('items'));
    }

    public function salvar(Request $request)
    {
        Item::create($request->all());

        return redirect('/');
    }
}
