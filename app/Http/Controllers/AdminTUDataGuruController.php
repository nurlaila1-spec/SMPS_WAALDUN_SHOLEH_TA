<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AdminTUDataGuruController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'Guru');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $guru = $query->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $totalGuru = User::where('role', 'Guru')->count();

        return view('admin-tu.data-guru.index', compact(
            'guru',
            'totalGuru'
        ));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ], [
            'file.required' => 'Pilih file CSV terlebih dahulu.',
            'file.mimes' => 'Format file harus CSV.',
            'file.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $kolomWajib = ['name', 'username', 'email', 'password'];

        foreach ($kolomWajib as $kolom) {
            if (!Schema::hasColumn('users', $kolom)) {
                return back()->with(
                    'error',
                    "Kolom {$kolom} tidak ditemukan pada tabel users."
                );
            }
        }

        $handle = fopen($request->file('file')->getRealPath(), 'r');

        if (!$handle) {
            return back()->with('error', 'File CSV tidak dapat dibaca.');
        }

        $headers = fgetcsv($handle, 0, ',');

        if (!$headers) {
            fclose($handle);
            return back()->with('error', 'File CSV kosong.');
        }

        $headers = array_map(function ($header) {
            return strtolower(trim(str_replace("\xEF\xBB\xBF", '', $header)));
        }, $headers);

        if (count($headers) !== count(array_unique($headers))) {
            fclose($handle);

            return back()->with(
                'error',
                'Terdapat nama kolom CSV yang sama atau duplikat.'
            );
        }

        foreach ($kolomWajib as $kolom) {
            if (!in_array($kolom, $headers, true)) {
                fclose($handle);

                return back()->with(
                    'error',
                    "Kolom {$kolom} tidak ditemukan dalam CSV."
                );
            }
        }

        $berhasil = 0;
        $dilewati = 0;
        $kesalahan = [];
        $baris = 1;

        while (($data = fgetcsv($handle, 0, ',')) !== false) {
            $baris++;

            if (count($data) !== count($headers)) {
                $dilewati++;
                $kesalahan[] = "Baris {$baris}: jumlah kolom tidak sesuai.";
                continue;
            }

            $row = array_combine($headers, array_map('trim', $data));

            $nama = $row['name'] ?? '';
            $username = $row['username'] ?? '';
            $email = $row['email'] ?? '';
            $password = $row['password'] ?? '';

            if (
                $nama === '' ||
                $username === '' ||
                $email === '' ||
                $password === '' ||
                !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                strlen($password) < 8
            ) {
                $dilewati++;
                $kesalahan[] = "Baris {$baris}: data tidak lengkap atau tidak valid.";
                continue;
            }

            $duplikat = User::where('username', $username)
                ->orWhere('email', $email)
                ->exists();

            if ($duplikat) {
                $dilewati++;
                $kesalahan[] = "Baris {$baris}: NIP/NUPTK atau email sudah terdaftar.";
                continue;
            }

            try {
                $user = new User();
                $user->name = $nama;
                $user->username = $username;
                $user->email = $email;
                $user->password = Hash::make($password);
                $user->role = 'Guru';

                if (
                    Schema::hasColumn('users', 'telegram_chat_id') &&
                    !empty($row['telegram_chat_id'])
                ) {
                    $user->telegram_chat_id = $row['telegram_chat_id'];
                }

                if (
                    Schema::hasColumn('users', 'schedule_group') &&
                    !empty($row['jenis_guru'])
                ) {
                    $jenis = strtolower(trim($row['jenis_guru']));

                    if (str_contains($jenis, 'piket')) {
                        $user->schedule_group = 'Piket';
                    } elseif (str_contains($jenis, 'reguler')) {
                        $user->schedule_group = 'Reguler';
                    }
                }

                $user->save();
                $berhasil++;
            } catch (\Throwable $e) {
                $dilewati++;
                $kesalahan[] = "Baris {$baris}: data gagal disimpan.";
            }
        }

        fclose($handle);

        $pesan = "Impor selesai. Berhasil: {$berhasil} guru. Dilewati: {$dilewati} data.";

        return redirect()
            ->route('admin-tu.data-guru.index')
            ->with('success', $pesan)
            ->with('import_errors', $kesalahan);
    }

    public function template()
    {
        $headers = [
            'name',
            'username',
            'email',
            'password',
            'telegram_chat_id',
            'jenis_guru',
        ];

        $contoh = [
            'Budi Santoso',
            '198701012010011000',
            'budi@gmail.com',
            'password123',
            '',
            'Reguler',
        ];

        return response()->streamDownload(function () use ($headers, $contoh) {
            $file = fopen('php://output', 'w');

            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, $headers);
            fputcsv($file, $contoh);

            fclose($file);
        }, 'template-data-guru.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function export()
    {
        $columns = Schema::getColumnListing('users');

        $getColumn = function (array $candidates) use ($columns) {
            foreach ($candidates as $column) {
                if (in_array($column, $columns, true)) {
                    return $column;
                }
            }

            return null;
        };

        $nipColumn = $getColumn([
            'nip_nuptk',
            'nip',
            'username',
        ]);

        $jenisColumn = $getColumn([
            'jenis_guru',
            'schedule_group',
        ]);

        $phoneColumn = $getColumn([
            'no_hp',
            'phone',
            'phone_number',
        ]);

        $statusColumn = $getColumn([
            'status_akun',
            'status',
            'is_active',
        ]);

        $teachers = User::where('role', 'Guru')
            ->orderBy('name')
            ->get();

        return response()->streamDownload(function () use (
            $teachers,
            $nipColumn,
            $jenisColumn,
            $phoneColumn,
            $statusColumn
        ) {
            $file = fopen('php://output', 'w');

            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'ID Guru',
                'NIP/NUPTK',
                'Nama Guru',
                'Jenis Guru',
                'Email',
                'No. HP',
                'Status Akun',
            ]);

            foreach ($teachers as $teacher) {
                $nip = $nipColumn
                    ? $teacher->getAttribute($nipColumn)
                    : '';

                $jenis = $jenisColumn
                    ? $teacher->getAttribute($jenisColumn)
                    : '';

                $phone = $phoneColumn
                    ? $teacher->getAttribute($phoneColumn)
                    : '';

                $status = $statusColumn
                    ? $teacher->getAttribute($statusColumn)
                    : '';

                if ($jenis) {
                    $jenis = strtolower(trim((string) $jenis));

                    if (str_contains($jenis, 'piket')) {
                        $jenis = 'Piket';
                    } elseif (str_contains($jenis, 'reguler')) {
                        $jenis = 'Reguler';
                    }
                }

                if ($statusColumn === 'is_active') {
                    $status = $status ? 'Aktif' : 'Nonaktif';
                } elseif ($status !== '') {
                    $status = ucfirst(strtolower((string) $status));
                }

                fputcsv($file, [
                    $teacher->id,
                    $nip,
                    $teacher->name,
                    $jenis,
                    $teacher->email,
                    $phone,
                    $status,
                ]);
            }

            fclose($file);
        }, 'data-guru-smps-waladun-sholeh.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}