<?php
// Menu navigasi per jabatan — sumber tunggal untuk sidebar/menu.
// Mengembalikan array item ['group' => ..., 'route' => ..., 'label' => ...].
// Item dengan 'group' yang sama dirender berurutan di bawah satu label grup.
function nav_menu(string $jabatan): array
{
    $operasional = [
        ['group' => 'Operasional SDM', 'route' => 'karyawan', 'label' => 'Karyawan'],
        ['group' => 'Operasional SDM', 'route' => 'absensi', 'label' => 'Absensi'],
        ['group' => 'Operasional SDM', 'route' => 'kinerja', 'label' => 'Kinerja'],
        ['group' => 'Operasional SDM', 'route' => 'pelatihan', 'label' => 'Pelatihan'],
    ];
    $keuangan = [
        ['group' => 'Laporan & Keuangan', 'route' => 'gaji', 'label' => 'Penggajian'],
        ['group' => 'Laporan & Keuangan', 'route' => 'laporan', 'label' => 'Pelaporan'],
    ];
    $cms = [
        ['group' => 'CMS Konten Publik', 'route' => 'kelola-blog', 'label' => 'Kelola Blog'],
        ['group' => 'CMS Konten Publik', 'route' => 'kelola-galery', 'label' => 'Kelola Galery'],
        ['group' => 'CMS Konten Publik', 'route' => 'kelola-testimoni', 'label' => 'Kelola Testimoni'],
        ['group' => 'CMS Konten Publik', 'route' => 'kelola-tim', 'label' => 'Kelola Tim'],
    ];
    $akun = [
        ['group' => 'Akun & Pengaturan', 'route' => 'pengguna', 'label' => 'Pengguna'],
        ['group' => 'Akun & Pengaturan', 'route' => 'pengaturan', 'label' => 'Pengaturan'],
        ['group' => 'Akun & Pengaturan', 'route' => 'profil', 'label' => 'Profil'],
    ];

    $map = [
        'karyawan' => [
            ['group' => 'Menu Saya', 'route' => 'absensi', 'label' => 'Absensi Saya'],
            ['group' => 'Menu Saya', 'route' => 'kinerja', 'label' => 'Kinerja Saya'],
            ['group' => 'Menu Saya', 'route' => 'pelatihan', 'label' => 'Pelatihan Saya'],
            ['group' => 'Menu Saya', 'route' => 'slip-gaji', 'label' => 'Slip Gaji Saya'],
            ['group' => 'Akun', 'route' => 'profil', 'label' => 'Profil'],
        ],
        'admin' => array_merge($operasional, $keuangan, $cms, $akun),
        // CEO: operasional terbatas (karyawan) + keuangan + CMS + akun
        'ceo' => array_merge(
            [['group' => 'Operasional SDM', 'route' => 'karyawan', 'label' => 'Karyawan']],
            $keuangan, $cms, $akun
        ),
    ];
    return $map[$jabatan] ?? [];
}
