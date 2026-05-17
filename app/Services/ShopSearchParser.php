<?php

namespace App\Services;

/**
 * Parses natural-style shop queries, e.g. "bed under 10000", "sofa below 15,000".
 */
class ShopSearchParser
{
    /**
     * @return array{
     *   tokens: list<string>,
     *   max_price: int|null,
     *   min_price: int|null,
     *   between_min: int|null,
     *   between_max: int|null,
     *   raw: string
     * }
     */
    public function parse(string $raw): array
    {
        $q = mb_strtolower(trim($raw));
        $maxPrice = null;
        $minPrice = null;
        $betweenMin = null;
        $betweenMax = null;

        // between / from X to Y
        if (preg_match('/\b(?:between|from)\s*([\d,]+(?:\.\d+)?)\s*(?:and|to|-|–)\s*([\d,]+(?:\.\d+)?)\b/u', $q, $m)) {
            $betweenMin = $this->normalizeAmount($m[1]);
            $betweenMax = $this->normalizeAmount($m[2]);
            $q = preg_replace('/\b(?:between|from)\s*[\d,]+(?:\.\d+)?\s*(?:and|to|-|–)\s*[\d,]+(?:\.\d+)?\b/u', ' ', $q);
        }

        // around / about / near (±15% band)
        if (preg_match('/\b(?:around|approx|approximately|about|near|nearby)\s*([\d,]+(?:\.\d+)?)\b/u', $q, $m)) {
            $mid = $this->normalizeAmount($m[1]);
            if ($mid > 0) {
                $betweenMin = (int) round($mid * 0.85);
                $betweenMax = (int) round($mid * 1.15);
            }
            $q = preg_replace('/\b(?:around|approx|approximately|about|near|nearby)\s*[\d,]+(?:\.\d+)?\b/u', ' ', $q);
        }

        // under / below / less than …
        if (preg_match('/\b(?:under|below|less\s+than|upto|up\s+to|max|maximum|underneath|within|cheaper\s+than)\s*([\d,]+(?:\.\d+)?)\b/u', $q, $m)) {
            $maxPrice = $this->normalizeAmount($m[1]);
            $q = preg_replace('/\b(?:under|below|less\s+than|upto|up\s+to|max|maximum|underneath|within|cheaper\s+than)\s*[\d,]+(?:\.\d+)?\b/u', ' ', $q);
        }

        // above / over / more than …
        if (preg_match('/\b(?:above|over|more\s+than|greater\s+than|minimum|min|at\s+least)\s*([\d,]+(?:\.\d+)?)\b/u', $q, $m)) {
            $minPrice = $this->normalizeAmount($m[1]);
            $q = preg_replace('/\b(?:above|over|more\s+than|greater\s+than|minimum|min|at\s+least)\s*[\d,]+(?:\.\d+)?\b/u', ' ', $q);
        }

        // Loose trailing number: "bed 10000" → treat as max budget
        if ($maxPrice === null && $betweenMin === null && preg_match('/\b([\d,]+(?:\.\d+)?)\s*$/u', trim($q), $m)) {
            $maxPrice = $this->normalizeAmount($m[1]);
            $q = preg_replace('/\b[\d,]+(?:\.\d+)?\s*$/u', '', $q);
        }

        $stopWords = [
            'the', 'a', 'an', 'for', 'with', 'and', 'or', 'in', 'on', 'at', 'to', 'of',
            'rs', 'rupees', 'inr', 'rupee', 'furniture', 'piece', 'pieces', 'set', 'pc',
            'get', 'me', 'show', 'buy', 'want', 'need', 'looking',
        ];

        $parts = preg_split('/\s+/u', trim($q)) ?: [];
        $tokens = [];
        foreach ($parts as $part) {
            $part = trim($part, ".,;:!?\"'()[]");
            if ($part === '' || mb_strlen($part) < 2) {
                continue;
            }
            if (in_array($part, $stopWords, true)) {
                continue;
            }
            if (preg_match('/^[\d,]+(?:\.\d+)?$/', $part)) {
                continue;
            }
            $tokens[] = $part;
        }

        return [
            'tokens' => array_values(array_unique($tokens)),
            'max_price' => $maxPrice,
            'min_price' => $minPrice,
            'between_min' => $betweenMin,
            'between_max' => $betweenMax,
            'raw' => $raw,
        ];
    }

    private function normalizeAmount(string $value): int
    {
        $n = (float) str_replace(',', '', $value);

        return (int) round(max(0, $n));
    }
}
