<?php

namespace App\Services;

class TopsisService
{
    /**
     * Calculate TOPSIS rank for given specifications and weights.
     * 
     * @param \Illuminate\Support\Collection $specifications
     * @param array $criteriaWeights [criteria_id => weight]
     * @param \Illuminate\Support\Collection $criterias
     * @return \Illuminate\Support\Collection
     */
    public function calculate($specifications, $criteriaWeights, $criterias)
    {
        if ($specifications->isEmpty()) {
            return collect();
        }

        // 1. Prepare Decision Matrix (X)
        $matrix = [];
        $criteriaMapping = [];
        
        // Explicit mapping based on known columns in product_specifications table
        $map = [
            'Harga' => 'harga',
            'Kualitas Warna' => 'kualitas_warna',
            'Daya Tahan' => 'daya_tahan',
            'Tekstur Bahan' => 'tekstur_bahan',
            'Ukuran Cetak' => 'ukuran_cetak'
        ];

        foreach ($criterias as $criteria) {
            $criteriaMapping[$criteria->id] = $map[$criteria->name] ?? null;
        }

        foreach ($specifications as $spec) {
            $row = [];
            foreach ($criterias as $criteria) {
                $column = $criteriaMapping[$criteria->id];
                $row[$criteria->id] = ($column && isset($spec->$column)) ? (float) $spec->$column : 0;
            }
            $matrix[$spec->id] = $row;
        }

        // 2. Normalization Matrix (R)
        $normalizedMatrix = [];
        foreach ($criterias as $criteria) {
            $sumSquares = 0;
            foreach ($matrix as $row) {
                $sumSquares += pow($row[$criteria->id], 2);
            }
            $sqrtSumSquares = sqrt($sumSquares);

            foreach ($matrix as $specId => $row) {
                $normalizedMatrix[$specId][$criteria->id] = $sqrtSumSquares > 0 
                    ? $row[$criteria->id] / $sqrtSumSquares 
                    : 0;
            }
        }

        // 3. Weighted Normalized Decision Matrix (Y)
        $weightedMatrix = [];
        foreach ($matrix as $specId => $row) {
            foreach ($criterias as $criteria) {
                $weight = isset($criteriaWeights[$criteria->id]) ? (float)$criteriaWeights[$criteria->id] : 1.0;
                $weightedMatrix[$specId][$criteria->id] = $normalizedMatrix[$specId][$criteria->id] * $weight;
            }
        }

        // 4. Determine Ideal Solutions (A+ and A-)
        $idealPositive = [];
        $idealNegative = [];
        foreach ($criterias as $criteria) {
            $values = [];
            foreach ($weightedMatrix as $row) {
                if (isset($row[$criteria->id])) {
                    $values[] = $row[$criteria->id];
                }
            }

            if (empty($values)) {
                $idealPositive[$criteria->id] = 0;
                $idealNegative[$criteria->id] = 0;
                continue;
            }

            // Benefit: higher is better, Cost: lower is better
            // In our case, 'Harga' is usually a cost (unless we want 'value for money' but usually cheaper is better)
            // However, our Criteria table should have a 'type' column
            $type = isset($criteria->type) ? $criteria->type : 'benefit';
            
            // SPECIAL CASE: In this app, if the user picks "Cari Termurah" (Weight 5), 
            // the TOPSIS should treat low price as better. 
            // We assume Criteria model has 'type' (benefit/cost)
            
            if ($type === 'benefit') {
                $idealPositive[$criteria->id] = max($values);
                $idealNegative[$criteria->id] = min($values);
            } else { // cost
                $idealPositive[$criteria->id] = min($values);
                $idealNegative[$criteria->id] = max($values);
            }
        }

        // 5. Calculate Separation Measures (D+ and D-)
        $results = collect();
        foreach ($weightedMatrix as $specId => $row) {
            $distPositive = 0;
            $distNegative = 0;
            foreach ($criterias as $criteria) {
                $distPositive += pow($row[$criteria->id] - $idealPositive[$criteria->id], 2);
                $distNegative += pow($row[$criteria->id] - $idealNegative[$criteria->id], 2);
            }
            
            $dPlus = sqrt($distPositive);
            $dMinus = sqrt($distNegative);
            
            // 6. Calculate Preference Value (V)
            $v = ($dPlus + $dMinus) > 0 ? $dMinus / ($dPlus + $dMinus) : 0;
            
            $results->push([
                'specification_id' => $specId,
                'preference_value' => $v,
                'specification' => $specifications->firstWhere('id', $specId)
            ]);
        }

        return $results->sortByDesc('preference_value')->values();
    }
}
