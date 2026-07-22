<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function Kontak()
    {
        return view('Main.Kontak');
    }

    public function data()
    {
        return Contact::orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'tag' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $contact = Contact::create($validated);

        return response()->json($contact, 201);
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'tag' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $contact->update($validated);

        return response()->json($contact);
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return response()->json(['message' => 'Kontak berhasil dihapus']);
    }

    public function destroyBulk(Request $request)
{
    $validated = $request->validate([
        'ids'   => 'required|array|min:1',
        'ids.*' => 'integer|exists:contacts,id',
    ]);

    Contact::whereIn('id', $validated['ids'])->delete();

    return response()->json(['message' => 'Kontak terpilih berhasil dihapus']);
}
}