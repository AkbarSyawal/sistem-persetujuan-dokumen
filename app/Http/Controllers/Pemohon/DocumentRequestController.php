<?php

namespace App\Http\Controllers\Pemohon;

use App\Http\Controllers\Controller;
use App\Models\DocumentFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\DocumentRequest;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;

class DocumentRequestController extends Controller
{
    /**
     * List permohonan milik pemohon.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $requests = DocumentRequest::with('project')
            ->where('pemohon_id', Auth::id())
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                    ->orWhere('request_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Pemohon/DocumentRequest/Index', [
            'requests' => $requests,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    /**
     * Form tambah permohonan.
     */
    public function create()
    {
        return Inertia::render('Pemohon/DocumentRequest/Create', [
            'projects' => Project::where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    /**
     * Simpan draft.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],

            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'files' => [
                'required',
                'array',
                'min:1'
            ],

            'files.*' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
                'max:10240'
            ],
        ]);

        DB::transaction(function () use ($request, $validated) {

            /*
            |--------------------------------------------------------------------------
            | Buat Document Request
            |--------------------------------------------------------------------------
            */

            $documentRequest = DocumentRequest::create([
                'project_id' => $validated['project_id'],

                'pemohon_id' => Auth::id(),

                'request_number' =>
                    'REQ-' .
                    now()->format('YmdHis') .
                    '-' .
                    Str::upper(Str::random(4)),

                'title' => $validated['title'],

                'description' => $validated['description'] ?? null,

                'status' => DocumentRequest::STATUS_DRAFT,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Upload Document
            |--------------------------------------------------------------------------
            */

            foreach ($request->file('files', []) as $file) {

                $path = $file->store(
                    'document-requests/' . $documentRequest->id,
                    'public'
                );

                DocumentFile::create([
                    'document_request_id' => $documentRequest->id,

                    'original_name' => $file->getClientOriginalName(),

                    'file_name' => basename($path),

                    'file_path' => $path,

                    'mime_type' => $file->getClientMimeType(),

                    'file_size' => $file->getSize(),

                    'uploaded_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('document-requests.index')
            ->with('success', 'Draft dan dokumen berhasil disimpan.');
    }

    /**
     * Form edit draft.
     */
    public function edit(DocumentRequest $documentRequest)
    {
        abort_if($documentRequest->pemohon_id != Auth::id(), 403);

        abort_if(
            !in_array($documentRequest->status, [
                DocumentRequest::STATUS_DRAFT,
                DocumentRequest::STATUS_REVISION,
                DocumentRequest::STATUS_REJECTED,

            ]),
            403
        );

        $documentRequest->load('files');

        $documentRequest->files->each(function ($file) {
            $file->file_url = \Illuminate\Support\Facades\Storage::disk('public')
                ->url($file->file_path);
        });

        return Inertia::render('Pemohon/DocumentRequest/Edit', [
            'request' => $documentRequest,

            'projects' => Project::where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    /**
     * Update draft.
     */
    public function update(
        Request $request,
        DocumentRequest $documentRequest
    ) {
        abort_if(
            $documentRequest->pemohon_id != Auth::id(),
            403
        );

        abort_if(
            !in_array($documentRequest->status, [
                DocumentRequest::STATUS_DRAFT,
                DocumentRequest::STATUS_REVISION,
                DocumentRequest::STATUS_REJECTED,

            ]),
            403
        );

        $validated = $request->validate([

            'project_id' => [
                'required',
                'exists:projects,id'
            ],

            'title' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'files' => [
                'nullable',
                'array'
            ],

            'files.*' => [
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
                'max:10240'
            ],
        ]);

        DB::transaction(function () use (
            $request,
            $documentRequest,
            $validated
        ) {

            /*
            |--------------------------------------------------------------------------
            | Update data permohonan
            |--------------------------------------------------------------------------
            */

            $documentRequest->update([
                'project_id' => $validated['project_id'],

                'title' => $validated['title'],

                'description' => $validated['description'] ?? null,

                'status' => DocumentRequest::STATUS_DRAFT,
            ]);


            /*
            |--------------------------------------------------------------------------
            | Upload file baru
            |--------------------------------------------------------------------------
            */

            foreach ($request->file('files', []) as $file) {

                $path = $file->store(
                    'document-requests/' . $documentRequest->id,
                    'public'
                );

                DocumentFile::create([

                    'document_request_id' =>
                        $documentRequest->id,

                    'original_name' =>
                        $file->getClientOriginalName(),

                    'file_name' =>
                        basename($path),

                    'file_path' =>
                        $path,

                    'mime_type' =>
                        $file->getClientMimeType(),

                    'file_size' =>
                        $file->getSize(),

                    'uploaded_at' =>
                        now(),
                ]);
            }

        });

        return redirect()
            ->route('document-requests.index')
            ->with(
                'success',
                'Permohonan berhasil diperbarui.'
            );
    }

    /**
     * Hapus draft.
     */
    public function destroyFile(DocumentFile $documentFile)
    {
        abort_if(
            $documentFile->documentRequest->pemohon_id != Auth::id(),
            403
        );

        abort_if(
            !in_array($documentFile->documentRequest->status, [
                DocumentRequest::STATUS_DRAFT,
                DocumentRequest::STATUS_REVISION,
                DocumentRequest::STATUS_REJECTED,
            ]),
            403
        );

        if (
            \Illuminate\Support\Facades\Storage::disk('public')
                ->exists($documentFile->file_path)
        ) {

            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($documentFile->file_path);
        }

        $documentFile->delete();

        return back()->with(
            'success',
            'Dokumen berhasil dihapus.'
        );
    }

    /**
     * Submit ke penilai.
     */
    public function submit(DocumentRequest $documentRequest)
    {
        abort_if(
            $documentRequest->pemohon_id != Auth::id(),
            403
        );

        abort_if(
            !in_array($documentRequest->status, [
                DocumentRequest::STATUS_DRAFT,
                DocumentRequest::STATUS_REVISION,
            ]),
            403
        );

        $documentRequest->update([
            'status' => DocumentRequest::STATUS_SUBMITTED,
            'submitted_at' => now(),
        ]);

        return back()->with(
            'success',
            'Permohonan berhasil dikirim untuk penilaian.'
        );
    }

    public function history(DocumentRequest $documentRequest)
    {
        abort_if(
            $documentRequest->pemohon_id != Auth::id(),
            403
        );

        $documentRequest->load([
            'project',
            'files',
            'approvals.penilai',
            'logs.user',
        ]);

        return Inertia::render(
            'Pemohon/DocumentRequest/History',
            [
                'request' => $documentRequest,
            ]
        );
    }    

    /**
     * Hapus permohonan.
     */
    public function destroy(DocumentRequest $documentRequest)
    {
        abort_if(
            $documentRequest->pemohon_id != Auth::id(),
            403
        );

        // Hanya draft yang boleh dihapus
        abort_if(
            !in_array($documentRequest->status, [
                DocumentRequest::STATUS_DRAFT,
                DocumentRequest::STATUS_REJECTED,
            ]),
            403
        );

        DB::transaction(function () use ($documentRequest) {

            /*
            |--------------------------------------------------------------------------
            | Hapus seluruh folder dokumen
            |--------------------------------------------------------------------------
            */

            $folder = 'document-requests/' . $documentRequest->id;

            if (Storage::disk('public')->exists($folder)) {
                Storage::disk('public')->deleteDirectory($folder);
            }


            /*
            |--------------------------------------------------------------------------
            | Hapus record document_files
            |--------------------------------------------------------------------------
            */

            $documentRequest->files()->delete();


            /*
            |--------------------------------------------------------------------------
            | Hapus document request
            |--------------------------------------------------------------------------
            */

            $documentRequest->delete();
        });

        return back()->with(
            'success',
            'Permohonan dan seluruh dokumen berhasil dihapus.'
        );
    }
}