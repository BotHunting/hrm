<?php
// Menu navigasi per jabatan — sumber tunggal untuk sidebar/menu.
// Mengembalikan array ['route' => ..., 'label' => ...]
function nav_menu(string $jabatan): array
{
    $map = [
        'karyawan' => [
            ['route' => 'absensi', 'label' => 'Absensi'],
            ['route' => 'kinerja', 'label' => 'Kinerja'],
            ['route' => 'pelatihan', 'label' => 'Pelatihan'],
            ['route' => 'slip-gaji', 'label' => 'Slip Gaji Saya'],
            ['route' => 'profil', 'label' => 'Profil'],
        ],
        'admin' => [
            ['route' => 'karyawan', 'label' => 'Karyawan'],
            ['route' => 'absensi', 'label' => 'Absensi'],
            ['route' => 'kinerja', 'label' => 'Kinerja'],
            ['route' => 'pelatihan', 'label' => 'Pelatihan'],
            ['route' => 'gaji', 'label' => 'Penggajian'],
            ['route' => 'pengguna', 'label' => 'Pengguna'],
            ['route' => 'laporan', 'label' => 'Pelaporan'],
            ['route' => 'kelola-blog', 'label' => 'Kelola Blog'],
            ['route' => 'kelola-galery', 'label' => 'Kelola Galery'],
            ['route' => 'kelola-testimoni', 'label' => 'Kelola Testimoni'],
            ['route' => 'kelola-tim', 'label' => 'Kelola Tim'],
            ['route' => 'profil', 'label' => 'Profil'],
        ],
        // CEO sesuai header.php lama: karyawan, gaji, laporan, pengguna, profil
        'ceo' => [
            ['route' => 'karyawan', 'label' => 'Karyawan'],
            ['route' => 'gaji', 'label' => 'Penggajian'],
            ['route' => 'laporan', 'label' => 'Pelaporan'],
            ['route' => 'pengguna', 'label' => 'Pengguna'],
            ['route' => 'kelola-blog', 'label' => 'Kelola Blog'],
            ['route' => 'kelola-galery', 'label' => 'Kelola Galery'],
            ['route' => 'kelola-testimoni', 'label' => 'Kelola Testimoni'],
            ['route' => 'kelola-tim', 'label' => 'Kelola Tim'],
            ['route' => 'profil', 'label' => 'Profil'],
        ],
    ];
    return $map[$jabatan] ?? [];
}
