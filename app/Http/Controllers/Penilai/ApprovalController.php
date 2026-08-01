<?php

namespace App\Http\Controllers\Penilai;

use App\Http\Controllers\Controller;
use App\Models\Approval;
use App\Models\ApprovalLog;
use App\Models\DocumentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
class ApprovalController extends Controller
{
    /**
     * Menampilkan daftar permohonan yang perlu dinilai.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $requests = DocumentRequest::with([
                'project',
                'pemohon',
            ])
            ->whereIn('status', [
                DocumentRequest::STATUS_SUBMITTED,
            ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                    ->orWhere('request_number', 'like', "%{$search}%");
                });
            })
            ->latest('submitted_at')
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Penilai/Approval/Index', [
            'requests' => $requests,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    /**
     * Menampilkan detail permohonan.
     */
    public function show(DocumentRequest $documentRequest)
    {
        $documentRequest->load([
            'project',
            'pemohon',
            'files',
            'approvals.penilai',
            'logs.user',
        ]);

        $documentRequest->files->each(function ($file) {
            $file->file_url = asset('storage/' . $file->file_path);
        });

        return Inertia::render('Penilai/Approval/Show', [
            'request' => $documentRequest,
        ]);
    }

    /**
     * Menyetujui permohonan.
     */
    public function approve(
        Request $request,
        DocumentRequest $documentRequest
    ) {
        return $this->processApproval(
            $request,
            $documentRequest,
            DocumentRequest::STATUS_APPROVED
        );
    }

    /**
     * Meminta revisi permohonan.
     */
    public function revision(
        Request $request,
        DocumentRequest $documentRequest
    ) {
        return $this->processApproval(
            $request,
            $documentRequest,
            DocumentRequest::STATUS_REVISION
        );
    }

    /**
     * Menolak permohonan.
     */
    public function reject(
        Request $request,
        DocumentRequest $documentRequest
    ) {
        return $this->processApproval(
            $request,
            $documentRequest,
            DocumentRequest::STATUS_REJECTED
        );
    }

    /**
     * Proses approval.
     */
    private function processApproval(
        Request $request,
        DocumentRequest $documentRequest,
        string $newStatus
    ) {
        /*
        |--------------------------------------------------------------------------
        | Validasi status
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $documentRequest->status === DocumentRequest::STATUS_SUBMITTED,
            403
        );

        /*
        |--------------------------------------------------------------------------
        | Validasi catatan
        |--------------------------------------------------------------------------
        */

        $rules = [
            'note' => ['nullable', 'string'],
        ];

        if ($newStatus === DocumentRequest::STATUS_REVISION) {
            $rules['note'] = ['required', 'string'];
        }

        if ($newStatus === DocumentRequest::STATUS_REJECTED) {
            $rules['note'] = ['required', 'string'];
        }

        $validated = $request->validate($rules);

        /*
        |--------------------------------------------------------------------------
        | Simpan Approval + Log
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $documentRequest,
            $newStatus,
            $validated
        ) {

            $oldStatus = $documentRequest->status;

            /*
            |--------------------------------------------------------------------------
            | Simpan approval
            |--------------------------------------------------------------------------
            */

            Approval::create([
                'document_request_id' => $documentRequest->id,
                'penilai_id' => Auth::id(),
                'status' => $newStatus,
                'note' => $validated['note'] ?? null,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Update Document Request
            |--------------------------------------------------------------------------
            */

            $updateData = [
                'status' => $newStatus,
            ];

            if ($newStatus === DocumentRequest::STATUS_REVISION) {
                $updateData['revision_count'] =
                    ($documentRequest->revision_count ?? 0) + 1;
            }

            if ($newStatus === DocumentRequest::STATUS_APPROVED) {
                $updateData['approved_at'] = now();
            }

            if ($newStatus === DocumentRequest::STATUS_REJECTED) {
                $updateData['rejected_at'] = now();
            }

            $documentRequest->update($updateData);

            /*
            |--------------------------------------------------------------------------
            | Approval Log
            |--------------------------------------------------------------------------
            */

            ApprovalLog::create([
                'document_request_id' => $documentRequest->id,
                'user_id' => Auth::id(),
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'note' => $validated['note'] ?? null,
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */

        $message = match ($newStatus) {

            DocumentRequest::STATUS_APPROVED =>
                'Permohonan berhasil disetujui.',

            DocumentRequest::STATUS_REVISION =>
                'Permohonan dikembalikan untuk revisi.',

            DocumentRequest::STATUS_REJECTED =>
                'Permohonan berhasil ditolak.',

            default =>
                'Status permohonan berhasil diperbarui.',
        };

        return redirect()
            ->route('approval.index')
            ->with('success', $message);
    }

    public function history(Request $request)
    {
        $search = $request->search;

        $approvals = Approval::with([
                'documentRequest.project',
                'documentRequest.pemohon',
                'penilai',
            ])
            ->when($search, function ($query) use ($search) {

                $query->whereHas('documentRequest', function ($q) use ($search) {

                    $q->where('title', 'like', "%{$search}%")
                    ->orWhere('request_number', 'like', "%{$search}%");

                });

            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Penilai/Approval/History', [
            'approvals' => $approvals,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }
}