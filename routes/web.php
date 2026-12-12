<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('profil', [
        'profile' => [
            'name' => 'Andi Pratama',
            'role' => 'IT Support Rumah Sakit',
            'department' => 'Instalasi Teknologi Informasi',
            'email' => 'andi.pratama@rumahsakit.id',
            'experience' => '5+ tahun',
            'availability' => 'Siap membantu',
        ],
        'services' => [
            [
                'number' => '01',
                'title' => 'Dukungan pengguna',
                'description' => 'Membantu staf medis dan administrasi mengatasi kendala perangkat, aplikasi, dan akun.',
                'icon' => 'support',
            ],
            [
                'number' => '02',
                'title' => 'Jaringan & infrastruktur',
                'description' => 'Menjaga konektivitas, perangkat jaringan, dan sistem rumah sakit tetap andal.',
                'icon' => 'network',
            ],
            [
                'number' => '03',
                'title' => 'Sistem informasi',
                'description' => 'Mendukung penggunaan SIMRS dan memastikan alur kerja digital berjalan lancar.',
                'icon' => 'system',
            ],
        ],
        'skills' => ['IT Support', 'SIMRS', 'Jaringan', 'Windows & Linux', 'Keamanan Data', 'Helpdesk'],
    ]);
});
