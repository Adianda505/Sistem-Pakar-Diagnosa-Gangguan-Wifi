<?php
/**
 * Mesin inferensi Certainty Factor.
 *
 * Rumus:
 *   CF pakar        = MB - MD
 *   CF[H,E]         = CF pakar x CF user
 *   CF kombinasi    = CF lama + CF baru x (1 - CF lama)   (untuk CF positif)
 *
 * @param array $basis   Basis pengetahuan, tiap elemen:
 *                       ['gangguan' => 'P01', 'gejala' => 'G01', 'cf_pakar' => 0.7]
 * @param array $jawaban Jawaban pengguna: ['G01' => 0.8, 'G02' => 1.0, ...] (nilai 0..1)
 * @return array Daftar hasil per gangguan, terurut dari CF tertinggi:
 *               [['gangguan' => 'P01', 'cf' => 0.92, 'langkah' => [...]], ...]
 */
function certaintyFactor(array $basis, array $jawaban)
{
    $hasil = [];

    foreach ($basis as $b) {
        $cfUser = (float) ($jawaban[$b['gejala']] ?? 0);
        if ($cfUser <= 0) {
            continue; // gejala tidak dialami, tidak ikut dihitung
        }

        $cfHE = round($b['cf_pakar'] * $cfUser, 4);
        $kode = $b['gangguan'];

        if (!isset($hasil[$kode])) {
            $hasil[$kode] = ['gangguan' => $kode, 'cf' => $cfHE, 'langkah' => []];
            $hasil[$kode]['langkah'][] = [
                'gejala' => $b['gejala'], 'cf_pakar' => $b['cf_pakar'], 'cf_user' => $cfUser,
                'cf_he' => $cfHE, 'cf_lama' => null, 'cf_kombinasi' => $cfHE,
            ];
        } else {
            $cfLama = $hasil[$kode]['cf'];
            $cfBaru = round($cfLama + $cfHE * (1 - $cfLama), 4);
            $hasil[$kode]['cf'] = $cfBaru;
            $hasil[$kode]['langkah'][] = [
                'gejala' => $b['gejala'], 'cf_pakar' => $b['cf_pakar'], 'cf_user' => $cfUser,
                'cf_he' => $cfHE, 'cf_lama' => $cfLama, 'cf_kombinasi' => $cfBaru,
            ];
        }
    }

    usort($hasil, fn($a, $b) => $b['cf'] <=> $a['cf']);
    return $hasil;
}

/**
 * Mengambil basis pengetahuan CF dari database.
 */
function ambilBasisPengetahuan($conn)
{
    $sql = "SELECT p.kode_gangguan, g.kode_gejala, (b.mb - b.md) AS cf_pakar
            FROM basis_pengetahuan b
            JOIN gangguan p ON p.id_gangguan = b.id_gangguan
            JOIN gejala g ON g.id_gejala = b.id_gejala
            ORDER BY p.kode_gangguan, g.kode_gejala";
    $q = mysqli_query($conn, $sql);
    $basis = [];
    while ($r = mysqli_fetch_assoc($q)) {
        $basis[] = [
            'gangguan' => $r['kode_gangguan'],
            'gejala'   => $r['kode_gejala'],
            'cf_pakar' => round((float) $r['cf_pakar'], 2),
        ];
    }
    return $basis;
}

/**
 * Pilihan jawaban pengguna beserta nilai CF user.
 */
function pilihanKeyakinan()
{
    return [
        '0'   => 'Tidak',
        '0.2' => 'Tidak Tahu',
        '0.3' => 'Tidak Yakin',
        '0.4' => 'Sedikit Yakin',
        '0.6' => 'Cukup Yakin',
        '0.8' => 'Yakin',
        '1'   => 'Sangat Yakin',
    ];
}
