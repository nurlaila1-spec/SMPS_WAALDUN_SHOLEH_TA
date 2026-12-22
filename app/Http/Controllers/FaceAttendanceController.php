<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\FaceProfile;
use App\Services\TelegramService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FaceAttendanceController extends Controller
{
    private function faceService(): string
    {
        return rtrim(
            config('services.face.url', 'http://127.0.0.1:5001'),
            '/'
        );
    }

    private function sendFaceImage(
        Request $request,
        string $endpoint,
        array $data = []
    ) {
        $request->validate([
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $file = $request->file('image');

        return Http::timeout(60)
            ->acceptJson()
            ->attach(
                'image',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            )
            ->post($this->faceService() . $endpoint, $data);
    }

    private function responseMessage(
        string $message,
        bool $success,
        int $status = 200
    ) {
        if (request()->expectsJson()) {
            return response()->json([
                'success' => $success,
                'message' => $message,
            ], $status);
        }

        return back()->with(
            $success ? 'success' : 'error',
            $message
        );
    }

    private function requireAuthenticatedUser()
    {
        $user = Auth::user();

        if (!$user) {
            return [
                'user' => null,
                'response' => $this->responseMessage(
                    'Silakan login terlebih dahulu untuk menggunakan fitur presensi.',
                    false,
                    401
                ),
            ];
        }

        return [
            'user' => $user,
            'response' => null,
        ];
    }

    private function recognizeFace(
        Request $request,
        int $currentUserId
    ) {
        $response = $this->sendFaceImage(
            $request,
            '/recognize'
        );

        if (!$response->successful()) {
            return [
                'error' => $response->json('message')
                    ?? 'Wajah tidak berhasil dikenali.',
                'status' => 422,
            ];
        }

        $recognizedUserId = $response->json('user_id');
        $confidence = $response->json('confidence');

        if (
            !is_numeric($recognizedUserId) ||
            !is_numeric($confidence)
        ) {
            return [
                'error' => 'Respons pengenalan wajah tidak valid.',
                'status' => 502,
            ];
        }

        $recognizedUserId = (int) $recognizedUserId;

        if ($recognizedUserId !== $currentUserId) {
            return [
                'error' => 'Wajah yang dikenali bukan milik akun yang sedang login.',
                'status' => 403,
            ];
        }

        $profile = FaceProfile::where(
            'user_id',
            $recognizedUserId
        )
            ->where('is_active', true)
            ->first();

        if (!$profile) {
            return [
                'error' => 'Profil wajah tidak ditemukan atau tidak aktif.',
                'status' => 404,
            ];
        }

        return [
            'user_id' => $recognizedUserId,
            'confidence' => (float) $confidence,
            'profile' => $profile,
        ];
    }

    public function index()
    {
        $user = Auth::user();

        $faceProfile = null;
        $todayAttendance = null;
        $recentAttendances = collect();

        if ($user) {
            $faceProfile = FaceProfile::where(
                'user_id',
                $user->id
            )->first();

            $today = Carbon::now('Asia/Makassar')
                ->toDateString();

            $todayAttendance = Attendance::where(
                'user_id',
                $user->id
            )
                ->whereDate('attendance_date', $today)
                ->first();

            $recentAttendances = Attendance::where(
                'user_id',
                $user->id
            )
                ->latest('attendance_date')
                ->limit(10)
                ->get();
        }

        return view('guru.presensi-wajah', compact(
            'faceProfile',
            'todayAttendance',
            'recentAttendances'
        ));
    }

    public function enroll(Request $request)
    {
        $auth = $this->requireAuthenticatedUser();

        if ($auth['response']) {
            return $auth['response'];
        }

        $user = $auth['user'];

        try {
            $response = $this->sendFaceImage(
                $request,
                '/enroll',
                [
                    'user_id' => (string) $user->id,
                ]
            );

            if (!$response->successful()) {
                return $this->responseMessage(
                    $response->json('message')
                        ?? 'Pendaftaran wajah gagal.',
                    false,
                    422
                );
            }

            $sampleCount = (int) $response->json(
                'sample_count',
                0
            );

            FaceProfile::updateOrCreate(
                [
                    'user_id' => $user->id,
                ],
                [
                    'sample_count' => $sampleCount,
                    'is_active' => true,
                ]
            );

            return $this->responseMessage(
                'Sampel wajah berhasil disimpan. Jumlah sampel: '
                    . $sampleCount,
                true
            );

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Throwable $e) {
            Log::error('Face enrollment error: ' . $e->getMessage());

            return $this->responseMessage(
                'Layanan pengenalan wajah tidak dapat dihubungi. Pastikan server Python berjalan.',
                false,
                503
            );
        }
    }

    public function checkIn(Request $request)
    {
        $auth = $this->requireAuthenticatedUser();

        if ($auth['response']) {
            return $auth['response'];
        }

        $user = $auth['user'];

        try {
            $identity = $this->recognizeFace(
                $request,
                (int) $user->id
            );

            if (isset($identity['error'])) {
                return $this->responseMessage(
                    $identity['error'],
                    false,
                    $identity['status']
                );
            }

            $now = Carbon::now('Asia/Makassar');
            $date = $now->toDateString();

            $existingAttendance = Attendance::where(
                'user_id',
                $user->id
            )
                ->whereDate('attendance_date', $date)
                ->first();

            if ($existingAttendance) {
                return $this->responseMessage(
                    'Presensi masuk hari ini sudah tercatat.',
                    false,
                    409
                );
            }

            $lateAfter = config(
                'services.attendance.late_after',
                '07:30'
            );

            $status = $now->format('H:i') > $lateAfter
                ? 'Terlambat'
                : 'Hadir';

            DB::transaction(function () use (
                $user,
                $date,
                $now,
                $status,
                $identity
            ) {
                Attendance::create([
                    'user_id' => $user->id,
                    'attendance_date' => $date,
                    'check_in' => $now->format('H:i:s'),
                    'status' => $status,
                    'confidence' => $identity['confidence'],
                ]);
            });

            // Kirim notifikasi kepada Admin TU
            // setelah presensi Guru berhasil tersimpan.
            $this->kirimNotifikasiAdmin(
                $user,
                $date,
                $now,
                $status
            );

            return $this->responseMessage(
                'Presensi masuk berhasil. Status: ' . $status,
                true
            );

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Illuminate\Database\QueryException $e) {
            Log::warning('Check-in database error: ' . $e->getMessage());

            return $this->responseMessage(
                'Presensi masuk hari ini sudah tercatat atau terjadi kesalahan database.',
                false,
                409
            );

        } catch (\Throwable $e) {
            Log::error('Check-in error: ' . $e->getMessage());

            return $this->responseMessage(
                'Terjadi kesalahan saat memproses presensi masuk.',
                false,
                500
            );
        }
    }

    /**
     * Mengirim notifikasi Telegram ketika Guru melakukan presensi masuk.
     */
    private function kirimNotifikasiAdmin(
        $guru,
        string $date,
        Carbon $now,
        string $status
    ): void {
        try {
            $admin = DB::table('users')
                ->where('role', 'Kepala TU')
                ->first();

            if (!$admin) {
                Log::warning('Akun Admin TU tidak ditemukan.');
                return;
            }

            $namaGuru = htmlspecialchars(
                $guru->name,
                ENT_QUOTES,
                'UTF-8'
            );

            $jam = $now->format('H:i:s');

            $pesan = "🔔 <b>NOTIFIKASI PRESENSI GURU</b>\n\n"
                . "Guru: {$namaGuru}\n"
                . "Tanggal: {$now->locale('id')->translatedFormat('d F Y')}\n"
                . "Jam masuk: {$jam} WITA\n"
                . "Status: {$status}\n\n"
                . "Presensi berhasil tercatat di sistem.";

            // Jenis notifikasi dibedakan berdasarkan ID Guru.
            $type = 'admin_teacher_checkin_' . $guru->id;

            // Cegah notifikasi presensi Guru yang sama
            // tersimpan lebih dari satu kali dalam sehari.
            $sudahAda = DB::table('teacher_notifications')
                ->where('user_id', $admin->id)
                ->where('type', $type)
                ->whereDate('related_date', $date)
                ->exists();

            if ($sudahAda) {
                return;
            }

            $telegram = app(TelegramService::class);

            // Kirim pesan ke Telegram Admin TU.
            $terkirim = $telegram->sendAdminMessage($pesan);

            // Simpan notifikasi untuk Admin TU.
            DB::table('teacher_notifications')->insert([
                'user_id' => $admin->id,
                'sender_id' => $guru->id,
                'type' => $type,
                'title' => 'Guru Melakukan Presensi',
                'message' => strip_tags($pesan),
                'related_date' => $date,
                'telegram_sent_at' => $terkirim ? $now : null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if (!$terkirim) {
                Log::error(
                    'Notifikasi presensi ke Admin TU gagal dikirim.'
                );
            }

        } catch (\Throwable $e) {
            Log::error(
                'Gagal mengirim notifikasi presensi Admin TU.',
                [
                    'error' => $e->getMessage(),
                ]
            );
        }
    }

    public function checkOut(Request $request)
    {
        $auth = $this->requireAuthenticatedUser();

        if ($auth['response']) {
            return $auth['response'];
        }

        $user = $auth['user'];

        try {
            $identity = $this->recognizeFace(
                $request,
                (int) $user->id
            );

            if (isset($identity['error'])) {
                return $this->responseMessage(
                    $identity['error'],
                    false,
                    $identity['status']
                );
            }

            $now = Carbon::now('Asia/Makassar');

            $attendance = Attendance::where(
                'user_id',
                $user->id
            )
                ->whereDate(
                    'attendance_date',
                    $now->toDateString()
                )
                ->first();

            if (!$attendance) {
                return $this->responseMessage(
                    'Kamu belum melakukan presensi masuk.',
                    false,
                    404
                );
            }

            if ($attendance->check_out) {
                return $this->responseMessage(
                    'Presensi pulang hari ini sudah tercatat.',
                    false,
                    409
                );
            }

            $attendance->update([
                'check_out' => $now->format('H:i:s'),
            ]);

            return $this->responseMessage(
                'Presensi pulang berhasil dicatat.',
                true
            );

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Throwable $e) {
            Log::error('Check-out error: ' . $e->getMessage());

            return $this->responseMessage(
                'Terjadi kesalahan saat memproses presensi pulang.',
                false,
                500
            );
        }
    }

    public function history(Request $request)
    {
        $query = Attendance::query();

        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->whereRaw('1 = 0');
        }

        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['nullable', 'in:Hadir,Terlambat,Izin,Tidak Hadir'],
        ]);

        if ($request->filled('start_date')) {
            $query->whereDate(
                'attendance_date',
                '>=',
                $request->start_date
            );
        }

        if ($request->filled('end_date')) {
            $query->whereDate(
                'attendance_date',
                '<=',
                $request->end_date
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        $attendances = $query
            ->orderByDesc('attendance_date')
            ->orderByDesc('check_in')
            ->paginate(10)
            ->withQueryString();

        return view(
            'guru.riwayat-presensi',
            compact('attendances')
        );
    }
}