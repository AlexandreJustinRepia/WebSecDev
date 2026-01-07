<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Item;
use Illuminate\Support\Facades\Crypt;

class CrudController extends Controller
{
    public function crudPage()
    {
        // Get all items
        $items = Item::orderBy('id', 'desc')->get();

        // Decrypt each item
        $items->transform(function ($item) {
            $item->name = Crypt::decryptString($item->name);
            $item->description = $item->description ? Crypt::decryptString($item->description) : null;
            return $item;
        });

        return Inertia::render('Crud', [
            'items' => $items
        ]);
    }

    public function addEncryptedItem(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $encryptedName = Crypt::encryptString($request->name);
        $encryptedDescription = $request->description ? Crypt::encryptString($request->description) : null;

        $item = Item::create([
            'name' => $encryptedName,
            'description' => $encryptedDescription,
        ]);

        // Decrypt before sending back
        $item->name = Crypt::decryptString($item->name);
        $item->description = $item->description ? Crypt::decryptString($item->description) : null;

        return response()->json($item);
    }

    public function getItems()
    {
        $items = Item::orderBy('id', 'desc')->get();

        $items->transform(function ($item) {
            $item->name = Crypt::decryptString($item->name);
            $item->description = $item->description ? Crypt::decryptString($item->description) : null;
            return $item;
        });

        return response()->json($items);
    }
}
