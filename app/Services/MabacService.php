<?php

namespace App\Services;

use App\Models\Kriteria;

class MabacService
{
    /**
     * Mengambil bobot dan jenis kriteria secara dinamis dari tabel kriterias.
     */
    private function getCriteriaConfig(): array
    {
        $kriterias = Kriteria::orderBy('kode')->get();

        $weights = [];
        $types = [];

        foreach ($kriterias as $item) {
            $key = strtolower(trim($item->kode)); // C1 -> c1
            $weights[$key] = ((float) $item->bobot) / 100;
            $types[$key] = strtolower(trim($item->jenis ?? 'benefit'));
        }

        return [
            'weights' => $weights,
            'types'   => $types,
        ];
    }

    public function calculate($penilaian): array
    {
        if ($penilaian->isEmpty()) {
            return [];
        }

        $config = $this->getCriteriaConfig();
        $weights = $config['weights'];
        $types = $config['types'];
        $criteria = array_keys($weights);

        if (empty($criteria)) {
            return [];
        }

        // 1. Matriks keputusan
        $matrix = $penilaian->map(function ($item) use ($criteria) {
            $row = [];
            foreach ($criteria as $criterion) {
                $row[$criterion] = (float) ($item->$criterion ?? 0);
            }
            return $row;
        })->values()->all();

        $count = count($matrix);

        // 2. Normalisasi (Mendukung Benefit & Cost)
        $normalized = [];
        foreach ($criteria as $criterion) {
            $values = array_column($matrix, $criterion);
            $min = min($values);
            $max = max($values);
            $isCost = ($types[$criterion] ?? 'benefit') === 'cost';

            foreach ($matrix as $i => $row) {
                if ($max == $min) {
                    $normalized[$i][$criterion] = 1.0;
                } else {
                    $normalized[$i][$criterion] = $isCost
                        ? ($row[$criterion] - $max) / ($min - $max)
                        : ($row[$criterion] - $min) / ($max - $min);
                }
            }
        }

        // 3. Matriks tertimbang (V)
        $weighted = [];
        foreach ($matrix as $i => $row) {
            foreach ($criteria as $criterion) {
                $weighted[$i][$criterion] =
                    $weights[$criterion] * ($normalized[$i][$criterion] + 1);
            }
        }

        // 4. Matriks perbatasan: rata-rata geometrik (G)
        $border = [];
        foreach ($criteria as $criterion) {
            $product = 1.0;
            foreach ($weighted as $row) {
                $product *= $row[$criterion];
            }
            $border[$criterion] = $product ** (1 / $count);
        }

        // 5. Jarak alternatif terhadap area perbatasan (S)
        $results = [];
        foreach ($penilaian->values() as $i => $item) {
            $score = 0.0;
            foreach ($criteria as $criterion) {
                $score += $weighted[$i][$criterion] - $border[$criterion];
            }

            $results[] = [
                'penilaian_id'  => $item->id,
                'karyawan_id'   => $item->karyawan_id,
                'nama_karyawan' => $item->karyawan->nama_karyawan,
                'periode'       => $item->periode,
                'nilai_akhir'   => $score,
            ];
        }

        // 6. Perankingan
        usort($results, function ($a, $b) {
            return $b['nilai_akhir'] <=> $a['nilai_akhir'];
        });

        foreach ($results as $index => &$result) {
            $result['peringkat'] = $index + 1;
        }
        unset($result);

        return $results;
    }

    public function calculateDetail($penilaian): array
    {
        if ($penilaian->isEmpty()) {
            return [];
        }

        $config = $this->getCriteriaConfig();
        $weights = $config['weights'];
        $types = $config['types'];
        $criteria = array_keys($weights);

        if (empty($criteria)) {
            return [];
        }

        // 1. Matriks Keputusan (X)
        $matrix = $penilaian->map(function ($item) use ($criteria) {
            $row = [
                'nama' => $item->karyawan->nama_karyawan,
            ];
            foreach ($criteria as $criterion) {
                $row[$criterion] = (float) ($item->$criterion ?? 0);
            }
            return $row;
        })->values()->all();

        $count = count($matrix);

        // Min & Max untuk setiap kriteria
        $minValues = [];
        $maxValues = [];
        foreach ($criteria as $criterion) {
            $values = array_column($matrix, $criterion);
            $minValues[$criterion] = min($values);
            $maxValues[$criterion] = max($values);
        }

        // 2. Matriks Normalisasi (N)
        $normalized = [];
        foreach ($matrix as $i => $row) {
            $normalized[$i] = ['nama' => $row['nama']];
            foreach ($criteria as $criterion) {
                $min = $minValues[$criterion];
                $max = $maxValues[$criterion];
                $isCost = ($types[$criterion] ?? 'benefit') === 'cost';

                if ($max == $min) {
                    $normalized[$i][$criterion] = 1.0;
                } else {
                    $normalized[$i][$criterion] = $isCost
                        ? ($row[$criterion] - $max) / ($min - $max)
                        : ($row[$criterion] - $min) / ($max - $min);
                }
            }
        }

        // 3. Matriks Tertimbang (V)
        $weighted = [];
        foreach ($matrix as $i => $row) {
            $weighted[$i] = ['nama' => $row['nama']];
            foreach ($criteria as $criterion) {
                $weighted[$i][$criterion] =
                    $weights[$criterion] * ($normalized[$i][$criterion] + 1);
            }
        }

        // 4. Matriks Area Batas Perkiraan / Border (G)
        $border = [];
        foreach ($criteria as $criterion) {
            $product = 1.0;
            foreach ($weighted as $row) {
                $product *= $row[$criterion];
            }
            $border[$criterion] = $product ** (1 / $count);
        }

        // 5. Matriks Jarak ke Area Perbatasan (Q) & Skor Akhir (S)
        $distance = [];
        $ranking = [];

        foreach ($penilaian->values() as $i => $item) {
            $score = 0.0;
            $rowQ = ['nama' => $item->karyawan->nama_karyawan];

            foreach ($criteria as $criterion) {
                $qVal = $weighted[$i][$criterion] - $border[$criterion];
                $rowQ[$criterion] = $qVal;
                $score += $qVal;
            }

            $distance[] = $rowQ;

            $ranking[] = [
                'nama_karyawan' => $item->karyawan->nama_karyawan,
                'periode'       => $item->periode,
                'nilai_akhir'   => $score,
            ];
        }

        // 6. Perankingan
        usort($ranking, function ($a, $b) {
            return $b['nilai_akhir'] <=> $a['nilai_akhir'];
        });

        foreach ($ranking as $index => &$res) {
            $res['peringkat'] = $index + 1;
        }
        unset($res);

        return [
            'criteria'   => $criteria,
            'weights'    => $weights,
            'minValues'  => $minValues,
            'maxValues'  => $maxValues,
            'matrixX'    => $matrix,
            'matrixN'    => $normalized,
            'matrixV'    => $weighted,
            'matrixG'    => $border,
            'matrixQ'    => $distance,
            'ranking'    => $ranking,
        ];
    }
}