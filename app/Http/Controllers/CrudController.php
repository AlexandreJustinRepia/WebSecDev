<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Item;
use Illuminate\Support\Str;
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

        $name = $request->name;
        $description = $request->description;

        // 🔐 encrypted fields
        $encryptedName = Crypt::encryptString($name);
        $encryptedDescription = $description ? Crypt::encryptString($description) : null;

        // 🔎 hashed / tokenized index
        $nameIndex = hash('sha256', strtolower($name));

        // tokenize description (array of words)
        $descriptionIndex = $description
            ? json_encode(
                collect(str_word_count(strtolower($description), 1)) // split words
                    ->unique() // remove duplicates
                    ->values()
            )
            : null;

        $item = Item::create([
            'name' => $encryptedName,
            'description' => $encryptedDescription,
            'name_index' => $nameIndex,
            'description_index' => $descriptionIndex,
        ]);

        // 🔓 decrypt before returning to frontend
        $item->name = $name;
        $item->description = $description;

        return response()->json($item);
    }

    public function addItem(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $name = $request->name;
        $description = $request->description;

        // ❌ NO encryption (plaintext storage)
        $plainName = $name;
        $plainDescription = $description;

        // 🔎 hashed / tokenized index (still useful)
        $nameIndex = hash('sha256', strtolower($name));

        $descriptionIndex = $description
            ? json_encode(
                collect(str_word_count(strtolower($description), 1))
                    ->unique()
                    ->values()
            )
            : null;

        $item = Item::create([
            'name' => $plainName,                 // ❌ plaintext
            'description' => $plainDescription,   // ❌ plaintext
            'name_index' => $nameIndex,
            'description_index' => $descriptionIndex,
        ]);

        return response()->json($item);
    }
    public function getItems(Request $request)
    {
        $query = Item::orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $searchHash = hash('sha256', $search); // exact match for name
            $searchTokens = str_word_count($search, 1); // tokenize search text

            $query->where(function ($q) use ($searchHash, $searchTokens) {
                // exact match for name using hash
                $q->where('name_index', $searchHash);

                // tokenized search for description
                foreach ($searchTokens as $token) {
                    $q->orWhereJsonContains('description_index', $token);
                }
            });
        }

        $items = $query->get();

        // 🔓 decrypt before sending to frontend
        $items->transform(function ($item) {
            $item->name = Crypt::decryptString($item->name);
            $item->description = $item->description
                ? Crypt::decryptString($item->description)
                : null;
            return $item;
        });

        return response()->json($items);
    }
}
