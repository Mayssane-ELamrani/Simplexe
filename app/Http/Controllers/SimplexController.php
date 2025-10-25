<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SimplexController extends Controller
{
    /**
     * Affiche le formulaire de saisie (simplex.index)
     */
    public function index()
    {
        return view('simplex.index');
    }

    /**
     * Traite les données du formulaire et lance la résolution
     */
    public function solve(Request $request)
    {
        
        // 🔹 Récupération des données saisies
        $type = $request->input('type', 'max'); // 'max' par défaut
        $c = $request->input('c', []);
        $A = $request->input('A', []);
        $b = $request->input('b', []);

        // 🔹 Conversion en valeurs numériques
        $c = array_map('floatval', $c);
        $A = array_map(fn($row) => array_map('floatval', $row), $A);
        $b = array_map('floatval', $b);

        // 🔹 Si c’est un problème de minimisation, on inverse les coefficients
        if ($type === 'min') {
            $c = array_map(fn($v) => -1 * $v, $c);
        }

        // 🔹 Appel de l’algorithme du simplexe
        list($x, $z) = $this->simplex($c, $A, $b);

        // 🔹 Si c’était une minimisation, on remet le signe de Z
        if ($type === 'min') {
            $z = -$z;
        }

        // 🔹 Affichage du résultat
        return view('simplex.result', compact('x', 'z', 'type'));
    }

    /**
     * Algorithme du simplexe (cas général maximisation)
     */
    private function simplex($c, $A, $b)
    {
        $m = count($A);
        $n = count($A[0]);

        // Création du tableau du simplexe (m+1 lignes, n+m+1 colonnes)
        $tableau = array_fill(0, $m + 1, array_fill(0, $n + $m + 1, 0.0));

        // 🔹 Remplir le tableau avec les contraintes
        for ($i = 0; $i < $m; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $tableau[$i][$j] = $A[$i][$j];
            }
            // Variables d’écart
            $tableau[$i][$n + $i] = 1.0;
            // Valeur du second membre (b)
            $tableau[$i][$n + $m] = $b[$i];
        }

        // 🔹 Ligne de la fonction objectif
        for ($j = 0; $j < $n; $j++) {
            $tableau[$m][$j] = $c[$j];
        }

        // Indices des variables de base (slacks)
        $idxBase = range($n, $n + $m - 1);

        $count = 0;
        $maxIterations = 100;

        // 🔁 Boucle principale du simplexe
        while ($count < $maxIterations) {
            $ligne_obj = array_slice($tableau[$m], 0, $n + $m);

            // ✅ Condition d'arrêt : plus de valeurs positives (optimum atteint)
            if (max($ligne_obj) <= 0) break;

            // 🔸 1. Choix de la colonne pivot (valeur max dans la ligne objectif)
            $colPivot = array_search(max($ligne_obj), $ligne_obj);

            // 🔸 2. Calcul des rapports (b / a_pivot)
            $col = array_column($tableau, $colPivot);
            array_pop($col); // retirer la dernière (ligne Z)
            $rhs = array_column($tableau, $n + $m);
            array_pop($rhs);

            $ratios = array_fill(0, $m, INF);
            for ($i = 0; $i < $m; $i++) {
                if ($col[$i] > 0) {
                    $ratios[$i] = $rhs[$i] / $col[$i];
                }
            }

            // Si tous les coefficients de la colonne pivot sont ≤ 0 → solution non bornée
            if (min($ratios) === INF) return [null, null];

            // 🔸 3. Détermination de la ligne pivot
            $lignePivot = array_search(min($ratios), $ratios);
            $pivot = $tableau[$lignePivot][$colPivot];

            // 🔸 4. Normalisation de la ligne pivot
            for ($j = 0; $j < $n + $m + 1; $j++) {
                $tableau[$lignePivot][$j] /= $pivot;
            }

            // 🔸 5. Élimination des autres valeurs de la colonne pivot
            for ($i = 0; $i <= $m; $i++) {
                if ($i != $lignePivot) {
                    $coef = $tableau[$i][$colPivot];
                    for ($j = 0; $j < $n + $m + 1; $j++) {
                        $tableau[$i][$j] -= $coef * $tableau[$lignePivot][$j];
                    }
                }
            }

            // 🔸 6. Mettre à jour la base
            $idxBase[$lignePivot] = $colPivot;
            $count++;
        }

        // 🔹 Extraction de la solution finale
        $x = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $m; $i++) {
            if ($idxBase[$i] < $n) {
                $x[$idxBase[$i]] = $tableau[$i][$n + $m];
            }
        }

        // 🔹 Valeur optimale de Z
        $z = abs($tableau[$m][$n + $m]);

        return [$x, $z];
    }
}
