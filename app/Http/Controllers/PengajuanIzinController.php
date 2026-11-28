<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengajuanIzinController extends Controller
{
    private function user()
    {
        abort_unless(Auth::check(), 401, 'Silakan login terlebih dahulu.');

        return Auth::user();
    }

    private function role(): string
    {
        $user = $this->user();

        return strtolower(trim((string) ($user->role ?? '')));
    }

    private function requireRole(array $roles): void
    {
        abort_unless(
            in_array($this->role(), array_map('strtolower', $roles), true),
            403,
            'Kamu tidak memiliki akses ke halaman ini.'
        );
    }

    public function index()
    {
        $user = $this->user();

        $requests = LeaveRequest::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $summary = [
            'total' => LeaveRequest::where('user_id', $user->id)->count(),

            'pending' => LeaveRequest::where('user_id', $user->id)
                ->whereIn('status', ['pending_tu', 'pending_principal'])
                ->count(),

            'approved' => LeaveRequest::where('user_id', $user->id)
                ->where('status', 'approved')
                ->count(),

            'rejected' => LeaveRequest::where('user_id', $user->id)
                ->where('status', 'rejected')
                ->count(),
        ];

        return view('guru.pengajuan-izin.index', compact(
            'requests',
            'summary'
        ));
    }

    public function store(Request $request)
    {
        $user = $this->user();

        $validated = $request->validate([
            'leave_type' => [
                'required',
                Rule::in([
                    'Sakit',
                    'Izin Pribadi',
                    'Dinas',
                    'Keperluan Keluarga',
                    'Lainnya'
                ])
            ],
            'start_date' => [
                'required',
                'date',
                'after_or_equal:today'
            ],
            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date'
            ],
            'reason' => [
                'required',
                'string',
                'min:10',
                'max:2000'
            ],
            'attachment' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120'
            ],
        ]);

        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);

        if ($start->diffInDays($end) > 30) {
            return back()
                ->withInput()
                ->withErrors([
                    'end_date' => 'Rentang izin maksimal 31 hari.'
                ]);
        }

        $attachmentPath = null;

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')
                ->store('leave-attachments', 'private');
        }

        LeaveRequest::create([
            'user_id' => $user->id,
            'leave_type' => $validated['leave_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'attachment' => $attachmentPath,
            'status' => 'pending_tu',
        ]);

        return redirect()
            ->route('guru.pengajuan-izin.index')
            ->with(
                'success',
                'Pengajuan izin berhasil dikirim kepada Kepala TU.'
            );
    }

    public function tuQueue()
    {
        $this->requireRole(['kepala tu']);

        $pengajuanIzin = LeaveRequest::with('user')
            ->where('status', 'pending_tu')
            ->latest()
            ->paginate(10);

        return view('admin-tu.pengajuan-izin', compact(
            'pengajuanIzin'
        ));
    }

    public function tuApprove(Request $request, LeaveRequest $leaveRequest)
    {
        $this->requireRole(['kepala tu']);

        $validated = $request->validate([
            'tu_note' => [
                'nullable',
                'string',
                'max:1000'
            ],
            'note' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ]);

        abort_unless(
            $leaveRequest->status === 'pending_tu',
            409,
            'Pengajuan ini sudah diproses atau tidak lagi menunggu pemeriksaan TU.'
        );

        $catatan = $validated['tu_note'] ?? $validated['note'] ?? null;

        DB::transaction(function () use ($leaveRequest, $catatan) {
            $leaveRequest->update([
                'status' => 'pending_principal',
                'tu_approved_by' => Auth::id(),
                'tu_approved_at' => now('Asia/Makassar'),
                'tu_note' => $catatan,
            ]);
        });

        return redirect()
            ->route('admin-tu.pengajuan-izin.index')
            ->with(
                'success',
                'Pengajuan izin berhasil disetujui dan diteruskan kepada Kepala Sekolah.'
            );
    }

    public function tuReject(Request $request, LeaveRequest $leaveRequest)
    {
        $this->requireRole(['kepala tu']);

        $validated = $request->validate([
            'tu_note' => [
                'nullable',
                'string',
                'min:5',
                'max:1000'
            ],
            'note' => [
                'nullable',
                'string',
                'min:5',
                'max:1000'
            ],
        ]);

        $catatan = $validated['tu_note'] ?? $validated['note'] ?? null;

        if (!$catatan) {
            return back()
                ->withInput()
                ->withErrors([
                    'tu_note' => 'Alasan penolakan wajib diisi minimal 5 karakter.'
                ]);
        }

        abort_unless(
            $leaveRequest->status === 'pending_tu',
            409,
            'Pengajuan ini sudah diproses atau tidak lagi menunggu pemeriksaan TU.'
        );

        DB::transaction(function () use ($leaveRequest, $catatan) {
            $leaveRequest->update([
                'status' => 'rejected',
                'tu_approved_by' => Auth::id(),
                'tu_approved_at' => now('Asia/Makassar'),
                'tu_note' => $catatan,
            ]);
        });

        return redirect()
            ->route('admin-tu.pengajuan-izin.index')
            ->with(
                'success',
                'Pengajuan izin berhasil ditolak.'
            );
    }

    public function principalQueue()
    {
        $this->requireRole(['kepala sekolah']);

        $requests = LeaveRequest::with(['user', 'tuApprover'])
            ->where('status', 'pending_principal')
            ->latest()
            ->paginate(15);

        return view('guru.pengajuan-izin.review', [
            'requests' => $requests,
            'pageTitle' => 'Pemeriksaan Pengajuan Izin oleh Kepala Sekolah',
            'stage' => 'principal',
        ]);
    }

    public function principalApprove(Request $request, LeaveRequest $leaveRequest)
    {
        $this->requireRole(['kepala sekolah']);

        $validated = $request->validate([
            'note' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ]);

        abort_unless(
            $leaveRequest->status === 'pending_principal',
            409,
            'Pengajuan ini sudah diproses atau tidak lagi menunggu pemeriksaan Kepala Sekolah.'
        );

        DB::transaction(function () use ($leaveRequest, $validated) {
            $leaveRequest->update([
                'status' => 'approved',
                'principal_approved_by' => Auth::id(),
                'principal_approved_at' => now('Asia/Makassar'),
                'principal_note' => $validated['note'] ?? null,
            ]);
        });

        return back()->with(
            'success',
            'Pengajuan izin berhasil disetujui.'
        );
    }

    public function principalReject(Request $request, LeaveRequest $leaveRequest)
    {
        $this->requireRole(['kepala sekolah']);

        $validated = $request->validate([
            'note' => [
                'required',
                'string',
                'min:5',
                'max:1000'
            ],
        ]);

        abort_unless(
            $leaveRequest->status === 'pending_principal',
            409,
            'Pengajuan ini sudah diproses atau tidak lagi menunggu pemeriksaan Kepala Sekolah.'
        );

        DB::transaction(function () use ($leaveRequest, $validated) {
            $leaveRequest->update([
                'status' => 'rejected',
                'principal_approved_by' => Auth::id(),
                'principal_approved_at' => now('Asia/Makassar'),
                'principal_note' => $validated['note'],
            ]);
        });

        return back()->with(
            'success',
            'Pengajuan izin berhasil ditolak.'
        );
    }

    public function downloadAttachment(LeaveRequest $leaveRequest)
    {
        $user = $this->user();

        $isOwner = (int) $leaveRequest->user_id === (int) $user->id;

        $isApprover = in_array(
            $this->role(),
            ['kepala tu', 'kepala sekolah'],
            true
        );

        abort_unless($isOwner || $isApprover, 403);

        abort_unless($leaveRequest->attachment, 404);

        abort_unless(
            Storage::disk('private')->exists($leaveRequest->attachment),
            404
        );

        return Storage::disk('private')->download(
            $leaveRequest->attachment
        );
    }
}