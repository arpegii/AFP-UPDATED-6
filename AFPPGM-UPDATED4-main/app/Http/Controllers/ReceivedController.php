<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;

class ReceivedController extends Controller
{
    /**
     * Display a list of Received documents
     */
    public function index()
    {
        // Fetch all documents with type 'Received' and eager load the user
        $documents = Document::where('type', 'Received')->with('user')->get();

        // Generate next document number for Add Document modal
        $latest = Document::latest('id')->first();
        $documentNumber = $latest ? 'DOC-' . ($latest->id + 1) : 'DOC-1';

        return view('received.index', compact('documents', 'documentNumber'));
    }
}
