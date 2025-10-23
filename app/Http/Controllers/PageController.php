<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class PageController extends Controller
{
    public function login(Request $request)
    {
        if ($request->session()->has('is_loggedin')) {
            $request->session()->forget('is_loggedin');
            $request->session()->forget('username_user');
        }

        return view('login');
    }

    private function getUsername(Request $request): string
    {
        return $request->query('username')
            ?? $request->session()->get('username_user')
            ?? 'Sobat DIAGRO';
    }

    public function loginProcess(Request $request)
    {
        // Validasi input dengan cara Laravel yang benar
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required|min:8',
        ], [
            'username.required' => 'Username tidak boleh kosong.',
            'password.required' => 'Password harus diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        // Simpan ke session
        session(['is_loggedin' => true, 'username_user' => $credentials['username']]);

        return to_route('dashboard', ['username' => $credentials['username']]);
    }

    public function dashboard(Request $request)
    {
        return view('dashboard', ['username' => $this->getUsername($request)]);
    }

    public function profile(Request $request)
    {
        $username = $this->getUsername($request);

        return view('profile', compact('username'));
    }

        public function pengelolaan(Request $request)
    {
        $rekomendasi_pengetahuan = RekomendasiPengetahuan::all();
        $username = $this->getUsername($request);
        return view('pengelolaan', compact('rekomendasi_pengetahuan', 'username'));
    }
}

class RekomendasiPengetahuan
{
    public static function all(): array
    {
        return [
                    [
                'id' => 'DA-001',
                'judul' => 'Manajemen Agroindustri',
                'penulis' => 'Rosminah dkk.',
                'tahun' => 2024,
                'jenis' => 'Buku Panduan',
                'link_akses' => 'https://politeknikaup.ac.id/assets/dokumen/publikasi/ilmiah/20241109073426.pdf'
            ],
            [
                'id' => 'DA-002',
                'judul' => 'Dasar-Dasar Perlindungan Tanaman terhadap Hama',
                'penulis' => 'Siti Herlinda',
                'tahun' => 2024,
                'jenis' => 'Buku Panduan',
                'link_akses' => 'https://repository.unsri.ac.id/151937/1/2.%20Buku%20DDPT%20Hama.pdf'
            ],
            [
                'id' => 'DA-003',
                'judul' => 'Strategi Manajemen Risiko Produksi Padi Varietas Ciherang dan Inpari 32',
                'penulis' => 'Uswatun Hasanah, Rena Y.Rahman, Joni M. M.Aji, Ratih A.Utami',
                'tahun' => 2025,
                'jenis' => 'Jurnal Ilmiah',
                'link_akses' => 'https://ojs3.unpatti.ac.id/index.php/bdp/article/view/14001/10480' // Simulasi link yang belum tersedia
            ],
            [
                'id' => 'DA-004',
                'judul' => 'HAMA-HAMA TANAMAN PANGAN DAN HORTIKULTURA',
                'penulis' => 'Tim Pengajar DIHT HPT FPN UGM',
                'tahun' => 2020,
                'jenis' => 'Buku Panduan',
                'link_akses' => 'https://hpt.faperta.ugm.ac.id/wp-content/uploads/sites/446/2020/04/Bahan-Ajar-12-13-DIHT-Hama-Hama-Tanaman-Pangan-Hortikultura-dan-Pascapanen.pdf'
            ],
            [
                'id' => 'DA-005',
                'judul' => 'Teknik Budidaya Tanaman Pangan',
                'penulis' => 'Titi Tricahyati dkk.',
                'tahun' => 2025,
                'jenis' => 'Buku Latihan',
                'link_akses' => 'https://repository.unsri.ac.id/176836/1/FullBook%20Teknik%20Budidaya%20Tanaman%20Pangan.pdf'
            ],
        ];
    }
}
