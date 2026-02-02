<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;

class OutgoingController extends Controller
{
    // Display a listing of outgoing documents
    public function index()
    {
        // Get only documents with type 'Outgoing'
        $documents = Document::where('type', 'Outgoing')->with('user')->orderBy('created_at', 'asc')->get();

        return view('outgoing.index', compact('documents'));
    }

    // Show the form for editing a document
    public function edit(Document $outgoing)
    {
        return view('outgoing.edit', ['document' => $outgoing]);
    }

    // Update the specified document
    public function update(Request $request, Document $outgoing)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'unit' => 'nullable|string|max:255',
        ]);

        $outgoing->update([
            'title' => $request->title,
            'content' => $request->content,
            'unit' => $request->unit,
        ]);

        return redirect()->route('outgoing.index')->with('success', 'Outgoing document updated successfully.');
    }

    // Delete a document
    public function destroy(Document $outgoing)
    {
        $outgoing->delete();
        return redirect()->route('outgoing.index')->with('success', 'Outgoing document deleted successfully.');
    }
}
