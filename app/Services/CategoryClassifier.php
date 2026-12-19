<?php
namespace App\Services;

/** Bayes naïf multinomial, classes équiprobables et lissage de Laplace. */
final class CategoryClassifier
{
    private const EXAMPLES = [
        'voirie' => [
            'Nid de poule sur la chaussée', 'Trou dans le bitume', 'Trottoir fissuré',
            'Route dégradée', 'Pavés cassés', 'Chaussée déformée', 'Trou sur la route',
            'Trottoir abîmé', 'Goudron fissuré', 'Bordure de trottoir cassée'
        ],
        'eclairage' => [
            'Lampadaire en panne', 'Éclairage public défectueux', 'Lampadaires éteints',
            'Lampe éteinte', 'Ampoule grillée', 'Lumière absente', 'Lampadaire cassé',
            'Éclairage en panne', 'Rue dans le noir sans lumière', 'Lampadaire qui clignote'
        ],
        'dechets' => [
            'Déchets sur le trottoir', 'Poubelle pleine', 'Ordures ménagères accumulées',
            'Dépôt sauvage de déchets', 'Poubelles débordantes', 'Sacs de déchets',
            'Conteneur à ordures plein', 'Décharge sauvage', 'Poubelle qui déborde', 'Détritus accumulés'
        ],
        'eau' => [
            'Fuite d’eau', 'Canalisation percée', 'Égout bouché', 'Inondation de la chaussée',
            'Fuite de canalisation', 'Égouts qui débordent', 'Eaux usées', 'Rue inondée',
            'Eau qui coule', 'Tuyau percé avec fuite'
        ]
    ];

    public static function normalize(string $text): string
    {
        return strtr(mb_strtolower($text), [
            'é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','à'=>'a','â'=>'a','ç'=>'c',
            'î'=>'i','ï'=>'i','ô'=>'o','ù'=>'u','û'=>'u','œ'=>'oe'
        ]);
    }

    private function tokens(string $text): array
    {
        preg_match_all('/[a-z]{3,}/', self::normalize($text), $matches);
        $words = array_diff($matches[0], explode(' ', 'les des une sur dans qui avec sans rue pour par est son aux'));
        return array_map(fn($w) => strlen($w)>4 ? rtrim($w, 's') : $w, $words);
    }

    public function predict(string $text): string
    {
        $vocabulary = [];
        foreach (self::EXAMPLES as $label => $examples) {
            $counts[$label] = array_count_values($this->tokens(implode(' ', $examples)));
            $vocabulary += $counts[$label];
        }
        $words = array_intersect($this->tokens($text), array_keys($vocabulary));
        if (!$words) return 'autre';

        foreach ($counts as $label => $freq) {
            $scores[$label] = 0;
            $total = array_sum($freq) + count($vocabulary);
            foreach ($words as $word) {
                $scores[$label] += log((1 + ($freq[$word] ?? 0)) / $total);
            }
        }
        arsort($scores);
        $rank = array_values($scores);
        return $rank[0] - $rank[1] < 0.1 ? 'autre' : array_key_first($scores);
    }
}
