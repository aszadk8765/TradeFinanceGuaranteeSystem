<?php

namespace App\Http\Controllers;

use App\Models\UploadedFile;
use App\Models\Guarantee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;


class GuaranteeController extends Controller
{   
    

    // Show all guarantees
    public function index()
    {
        $guarantees = Guarantee::all();
        return view('guarantees.index', compact('guarantees'));
    }

    // Show form to create a new guarantee
    public function create()
    {
        return view('guarantees.create');
    }

    // Store the newly created guarantee
    public function store(Request $request)
    {
        $request->validate([
            'reference_id' => 'required|unique:guarantees',
            'type' => 'required|in:Bank,Bid Bond,Insurance,Surety',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'valid_until' => 'required|date|after_or_equal:today',
            'applicant_name' => 'required|string',
            'applicant_address' => 'required|string',
            'beneficiary_name' => 'required|string',
            'beneficiary_address' => 'required|string',
        ]);

        Guarantee::create($request->all());

        return redirect()->route('guarantees.index')->with('success', 'Guarantee created successfully!');
    }

    // Show a specific guarantee
    public function show(Guarantee $guarantee)
    {
        return view('guarantees.show', compact('guarantee'));
    }

    // Show the form to edit a guarantee
    public function edit(Guarantee $guarantee)
    {
        return view('guarantees.edit', compact('guarantee'));
    }

    // Update a guarantee
    public function update(Request $request, Guarantee $guarantee)
    {
        if ($request->reference_id !== $guarantee->reference_id) {
            return back()->withErrors(['reference_id' => 'Reference ID cannot be changed']);
        }

        $request->validate([
            'type' => 'required|in:Bank,Bid Bond,Insurance,Surety',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'valid_until' => 'required|date|after_or_equal:today',
            'applicant_name' => 'required|string',
            'applicant_address' => 'required|string',
            'beneficiary_name' => 'required|string',
            'beneficiary_address' => 'required|string',
        ]);

        $guarantee->update($request->except('reference_id'));

        return redirect()->route('guarantees.index')->with('success', 'Guarantee updated successfully!');
    }

    // Delete a guarantee
    public function destroy(Guarantee $guarantee)
    {
        $guarantee->delete();

        return redirect()->route('guarantees.index')->with('success', 'Guarantee deleted successfully!');
    }

    // Show file upload form
    public function uploadForm()
    {
        return view('guarantees.upload');
    }

    // Handle file upload and bulk insert
  public function handleUpload(Request $request)
{
    $request->validate([
        'file' => 'required|file|mimes:csv,txt,json,xml|max:2048',
    ]);

    $file = $request->file('file');
    $ext = $file->getClientOriginalExtension();
    $content = file_get_contents($file->getRealPath());

    // ✅ 1. STORE UPLOADED FILE AS BLOB in uploaded_files table
    UploadedFile::create([
        'filename' => $file->getClientOriginalName(),
        'extension' => $ext,
        'mime_type' => $file->getMimeType(),
        'content' => $content,
        'uploaded_by' => auth()->check() ? auth()->id() : null,
    ]);

    // ✅ 2. Proceed with parsing and inserting into guarantees table...
    $records = [];

    if ($ext === 'csv' || $ext === 'txt') {
        $lines = explode("\n", $content);
        $headers = str_getcsv(array_shift($lines));
        foreach ($lines as $line) {
            if (trim($line) === '') continue;
            $records[] = array_combine($headers, str_getcsv($line));
        }
    } elseif ($ext === 'json') {
        $records = json_decode($content, true);
    } elseif ($ext === 'xml') {
        $xml = simplexml_load_string($content, "SimpleXMLElement", LIBXML_NOCDATA);
        $json = json_encode($xml);
        $records = json_decode($json, true);
        $records = isset($records['record']) ? (array) $records['record'] : $records;
        $records = array_values($records); // normalize
    }

    // Insert into DB
    foreach ($records as $data) {
        $validator = Validator::make($data, [
            'reference_id' => 'required|unique:guarantees',
            'type' => 'required|in:Bank,Bid Bond,Insurance,Surety',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'valid_until' => 'required|date|after_or_equal:today',
            'applicant_name' => 'required|string',
            'applicant_address' => 'required|string',
            'beneficiary_name' => 'required|string',
            'beneficiary_address' => 'required|string',
        ]);

        if ($validator->fails()) continue;

        Guarantee::create($data);
    }

    return back()->with('success', 'File processed and valid records inserted.');
}

public function listUploads()
{
    $files = \App\Models\UploadedFile::latest()->get();
    return view('guarantees.upload_list', compact('files'));
}

public function deleteUpload($id)
{
    $file = \App\Models\UploadedFile::findOrFail($id);
    $file->delete();

    return redirect()->route('guarantees.upload.list')->with('success', 'File deleted successfully.');
}

public function downloadUpload($id)
{
    $file = \App\Models\UploadedFile::findOrFail($id);

    return response($file->content)
        ->header('Content-Type', $file->mime_type)
        ->header('Content-Disposition', 'attachment; filename="' . $file->filename . '"');
}

}
