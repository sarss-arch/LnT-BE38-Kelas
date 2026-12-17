<?php

namespace App\Http\Controllers;

use App\Models\ItemCategories;
use App\Models\Items;
use Illuminate\Http\Request;

class ItemsController extends Controller
{
    public function create(){
        return view("create");
    }

    public function createItemHandler(Request $request){
        $request->validate([
            "name" => "required|string|min:5|unique:items,name",
            "description" => "nullable|string",
            "stock" => "required|integer|min:0"
        ]);

        Items::create([
            "name" => $request->name,
            "description" => $request->description,
            "stock" => $request->stock
        ]);

        return redirect("/items");
    }

    public function index(){
        $itemsList = Items::all();
        return view("index", compact("itemsList"));
    }

    public function update($id){
        $item = Items::findOrFail($id);
        return view("update", compact("item"));
    }

    public function updateItemHandler(Request $request, $id){
        $request->validate([
            "name" => "required|string|min:5|unique:items,name,$id",
            "description" => "nullable|string",
            "stock" => "required|integer|min:0"
        ]);

        $item = Items::findOrFail($id);
        $item->name = $request->name;
        $item->description = $request->description;
        $item->stock = $request->stock;
        $item->save();

        return redirect("/items");
    }

    public function deleteItemHandler($id){
        $item = Items::findOrFail($id);
        $item->delete();

        return redirect("/items");
    }

    // Sesi 6: One-to-Many (kategori punya banyak barang)
    public function categories(){
        $categoryList = ItemCategories::all();
        return view("categories", compact("categoryList"));
    }

    // Sesi 6: One-to-One (barang punya satu detail)
    public function detail($id){
        $item = Items::findOrFail($id);
        return view("detail", compact("item"));
    }
}
