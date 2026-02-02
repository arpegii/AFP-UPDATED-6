<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    // ==================================
    // MAIN DOCUMENT LIST + SEARCH + UNIT + DATE FILTER
    // ==================================
    public function index(Request $request)
    {
        $unit     = Auth::user()->unit; // Only show documents related to user's unit
        $search   = $request->search;
        $dateFrom = $request->date_from;
        $dateTo   = $request->date_to;

        $documents = Document::with('user')
            ->where(function($q) use ($unit) {
                $q->where('sender_unit', $unit)
                  ->orWhere('receiver_unit', $unit);
            })
            ->when($search, function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            })
            ->when($dateFrom && $dateTo, function ($q) use ($dateFrom, $dateTo) {
                $q->whereBetween('created_at', [
                    $dateFrom . ' 00:00:00',
                    $dateTo . ' 23:59:59'
                ]);
            })
            ->when($dateFrom && !$dateTo, function ($q) use ($dateFrom) {
                $q->whereDate('created_at', '>=', $dateFrom);
            })
            ->when(!$dateFrom && $dateTo, function ($q) use ($dateTo) {
                $q->whereDate('created_at', '<=', $dateTo);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        if ($request->ajax()) {
            return view('documents.partials.rows', compact('documents'))->render();
        }

        return view('documents.index', compact('documents'));
    }

    // ==================================
    // CREATE PAGE
    // ==================================
    public function create()
    {
        return view('documents.create');
    }

    // ==================================
    // MODULE LIST (REUSED BY RECEIVED / OUTGOING / HOLD / COMPLETE)
    // ==================================
    private function moduleList(Request $request, $type, $view)
    {
        $unit     = Auth::user()->unit;
        $search   = $request->search;
        $dateFrom = $request->date_from;
        $dateTo   = $request->date_to;

        $documents = Document::with('user')
            ->where('type', $type)
            ->where(function($q) use ($unit) {
                $q->where('sender_unit', $unit)
                  ->orWhere('receiver_unit', $unit);
            })
            ->when($search, function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            })
            ->when($dateFrom && $dateTo, function ($q) use ($dateFrom, $dateTo) {
                $q->whereBetween('created_at', [
                    $dateFrom . ' 00:00:00',
                    $dateTo . ' 23:59:59'
                ]);
            })
            ->when($dateFrom && !$dateTo, function ($q) use ($dateFrom) {
                $q->whereDate('created_at', '>=', $dateFrom);
            })
            ->when(!$dateFrom && $dateTo, function ($q) use ($dateTo) {
                $q->whereDate('created_at', '<=', $dateTo);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        if ($request->ajax()) {
            return view('documents.partials.rows', compact('documents'))->render();
        }

        return view($view, compact('documents'));
    }

    // ==================================
    // MODULE ROUTES
    // ==================================
    public function received(Request $request)
    {
        return $this->moduleList($request, 'Received', 'received.index');
    }

    public function outgoing(Request $request)
    {
        return $this->moduleList($request, 'Outgoing', 'outgoing.index');
    }

    public function hold(Request $request)
    {
        return $this->moduleList($request, 'Hold', 'hold.index');
    }

    public function complete(Request $request)
    {
        return $this->moduleList($request, 'Complete', 'complete.index');
    }

    // ==================================
    // STORE DOCUMENT
    // ==================================
    public function store(Request $request)
{
    $request->validate([
        'title'   => 'required|string|max:255',
        'content' => 'required|string',
        'unit'    => 'required|string|different:' . Auth::user()->unit,
        'type'    => 'required|in:Received,Outgoing,Hold,Complete',
        'file'    => 'nullable|file|max:2048',
    ]);

    // Handle file upload
    $filePath = $request->hasFile('file')
        ? $request->file('file')->store('documents', 'public')
        : null;

    // Generate document number
    $last = Document::latest()->first();
    $documentNumber = $last
        ? 'DOC-' . str_pad(((int) substr($last->document_number, 4)) + 1, 4, '0', STR_PAD_LEFT)
        : 'DOC-0001';

    // Create document
Document::create([
    'document_number' => $documentNumber,
    'title'           => $request->title,
    'content'         => $request->content,
    'type'            => $request->type,
    'sender_unit'     => Auth::user()->unit, // logged-in user's unit
'receiver_unit' => $request->unit,
    'unit'            => $request->unit,     // if still used
    'file_path'       => $filePath,
    'user_id' => auth()->id(),
]);



    return redirect()
        ->route($this->moduleRoute($request->type))
        ->with('success', 'Document added successfully!');
}


    // ==================================
    // UPDATE DOCUMENT
    // ==================================
    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'content'       => 'required|string',
            'unit'          => 'required|string|different:' . Auth::user()->unit,
            'type'          => 'required|in:Received,Outgoing,Hold,Complete',
            'file'          => 'nullable|file|max:2048',
        ]);

        if ($request->hasFile('file')) {
            if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }
            $document->file_path = $request->file('file')->store('documents', 'public');
        }

        $document->update([
            'title'         => $request->title,
            'content'       => $request->content,
            'type'          => $request->type,
            'receiver_unit' => $request->unit,
            'file_path'     => $document->file_path,
        ]);

        return redirect()
            ->route($this->moduleRoute($document->type))
            ->with('success', 'Document updated successfully!');
    }

    // ==================================
    // VIEW FILE
    // ==================================
    public function view(Document $document)
    {
        $unit = Auth::user()->unit;

        if ($document->sender_unit !== $unit && $document->receiver_unit !== $unit) {
            abort(403, 'Unauthorized access to this document.');
        }

        if (!$document->file_path || !Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'File not found.');
        }

        return response()->file(storage_path('app/public/' . $document->file_path));
    }

    // ==================================
    // DELETE DOCUMENT
    // ==================================
    public function destroy(Document $document)
    {
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('success', 'Document deleted!');
    }

    // ==================================
    // ROUTE HELPER
    // ==================================
    private function moduleRoute($type)
    {
        return match ($type) {
            'Received' => 'received.index',
            'Outgoing' => 'outgoing.index',
            'Hold'     => 'hold.index',
            'Complete' => 'complete.index',
        };
    }
}
