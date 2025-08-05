<?php

namespace App\Http\Controller;

use App\Models\Bag;
use Illuminte\Http\Request;

class BagController extends Controller
{
    public function submit(Request $request){
        $bag = new Bag();

        $bag->brand $request->brand;
        $bag->bahan $request->bahan;

        $bag->save();
        
        return redirect()->route('bag');
    }

    public function tampil(){
        $bag = Bag::all();
        return view('semua', ['bag' => $bag]);
    }

    public function satuan($id){
        $bag = Bag::findOrFail($id);
        return view('satuan', ['bag' => $bag]);
    }

    public function update(Request $request, $id){
        $bag = Bag::findOrFail($id);

    }
}