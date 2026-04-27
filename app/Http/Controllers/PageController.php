<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function dashboard(Request $request)
    {
        $username = $request->input('username', 'Petugas Perpustakaan');

        $ringkasan = [
            'total_buku' => 5,
            'kategori' => 4,
            'buku_tersedia' => 3,
            'buku_dipinjam' => 2,
        ];

        return view('dashboard', compact('username', 'ringkasan'));
    }

    public function pengelolaan()
    {
        $buku = [
            [
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'kategori' => 'Novel',
                'tahun' => 2005,
                'status' => 'Tersedia',
            ],
            [
                'judul' => 'Bumi Manusia',
                'penulis' => 'Pramoedya Ananta Toer',
                'kategori' => 'Sastra',
                'tahun' => 1980,
                'status' => 'Dipinjam',
            ],
            [
                'judul' => 'Pemrograman Web Laravel',
                'penulis' => 'Abdul Kadir',
                'kategori' => 'Teknologi',
                'tahun' => 2021,
                'status' => 'Tersedia',
            ],
            [
                'judul' => 'Negeri 5 Menara',
                'penulis' => 'Ahmad Fuadi',
                'kategori' => 'Novel',
                'tahun' => 2009,
                'status' => 'Tersedia',
            ],
            [
                'judul' => 'Dasar-Dasar Komputer',
                'penulis' => 'Jogiyanto',
                'kategori' => 'Teknologi',
                'tahun' => 2018,
                'status' => 'Dipinjam',
            ],
        ];

        return view('pengelolaan', compact('buku'));
    }

    public function profile()
    {
        $profile = [
            'nama' => 'Admin Perpustakaan',
            'jabatan' => 'Petugas Pengelola Buku',
            'email' => 'admin@perpusweb.test',
            'alamat' => 'Perpustakaan Kampus',
        ];

        return view('profile', compact('profile'));
    }
}
