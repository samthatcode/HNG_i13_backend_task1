<?php

namespace App\Http\Controllers;

use App\StringAnalyzer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StringController extends Controller
{
    // POST /strings
    public function store(Request $request)
    {
        $request->validate([
            'value' => 'required|string',
        ]);

        $value = $request->input('value');
        $sha256 = hash('sha256', $value);

        // Check if string already exists
        if (StringAnalyzer::where('id', $sha256)->exists()) {
            return response()->json(['error' => 'String already exists'], 409);
        }

        $properties = $this->computeProperties($value);

        $string = StringAnalyzer::create([
            'id' => $sha256,
            'value' => $value,
            'length' => $properties['length'],
            'is_palindrome' => $properties['is_palindrome'],
            'unique_characters' => $properties['unique_characters'],
            'word_count' => $properties['word_count'],
            'sha256_hash' => $sha256,
            'character_frequency_map' => $properties['character_frequency_map'],
        ]);

        return response()->json([
            'id' => $string->id,
            'value' => $string->value,
            'properties' => [
                'length' => $string->length,
                'is_palindrome' => $string->is_palindrome,
                'unique_characters' => $string->unique_characters,
                'word_count' => $string->word_count,
                'sha256_hash' => $string->sha256_hash,
                'character_frequency_map' => $string->character_frequency_map,
            ],
            'created_at' => $string->created_at->toIso8601String(),
        ], 201);
    }

    // GET /strings/{string_value}
    public function show($string_value)
    {
        $sha256 = hash('sha256', $string_value);
        $string = StringAnalyzer::find($sha256);

        if (!$string) {
            return response()->json(['error' => 'String not found'], 404);
        }

        return response()->json([
            'id' => $string->id,
            'value' => $string->value,
            'properties' => [
                'length' => $string->length,
                'is_palindrome' => $string->is_palindrome,
                'unique_characters' => $string->unique_characters,
                'word_count' => $string->word_count,
                'sha256_hash' => $string->sha256_hash,
                'character_frequency_map' => $string->character_frequency_map,
            ],
            'created_at' => $string->created_at->toIso8601String(),
        ]);
    }

    // GET /strings
    public function index(Request $request)
    {
        $query = StringAnalyzer::query();

        if ($request->has('is_palindrome')) {
            $query->where('is_palindrome', filter_var($request->is_palindrome, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->has('min_length')) {
            $query->where('length', '>=', $request->min_length);
        }

        if ($request->has('max_length')) {
            $query->where('length', '<=', $request->max_length);
        }

        if ($request->has('word_count')) {
            $query->where('word_count', $request->word_count);
        }

        if ($request->has('contains_character')) {
            $query->where('value', 'like', '%' . $request->contains_character . '%');
        }

        $strings = $query->get();

        return response()->json([
            'data' => $strings->map(function ($string) {
                return [
                    'id' => $string->id,
                    'value' => $string->value,
                    'properties' => [
                        'length' => $string->length,
                        'is_palindrome' => $string->is_palindrome,
                        'unique_characters' => $string->unique_characters,
                        'word_count' => $string->word_count,
                        'sha256_hash' => $string->sha256_hash,
                        'character_frequency_map' => $string->character_frequency_map,
                    ],
                    'created_at' => $string->created_at->toIso8601String(),
                ];
            }),
            'count' => $strings->count(),
            'filters_applied' => $request->only([
                'is_palindrome',
                'min_length',
                'max_length',
                'word_count',
                'contains_character',
            ]),
        ]);
    }

    // GET /strings/filter-by-natural-language
    public function filterByNaturalLanguage(Request $request)
    {
        $query = $request->query('query');
        // dd($query);
        if (!$query) {
            return response()->json(['error' => 'Query parameter is required'], 400);
        }

        $filters = $this->parseNaturalLanguageQuery($query);

        if (empty($filters)) {
            return response()->json(['error' => 'Unable to parse natural language query'], 400);
        }

        $dbQuery = StringAnalyzer::query();

        if (isset($filters['word_count'])) {
            $dbQuery->where('word_count', $filters['word_count']);
        }

        if (isset($filters['is_palindrome'])) {
            $dbQuery->where('is_palindrome', $filters['is_palindrome']);
        }

        if (isset($filters['min_length'])) {
            $dbQuery->where('length', '>=', $filters['min_length']);
        }

        if (isset($filters['contains_character'])) {
            $dbQuery->where('value', 'like', '%' . $filters['contains_character'] . '%');
        }

        $strings = $dbQuery->get();

        return response()->json([
            'data' => $strings->map(function ($string) {
                return [
                    'id' => $string->id,
                    'value' => $string->value,
                    'properties' => [
                        'length' => $string->length,
                        'is_palindrome' => $string->is_palindrome,
                        'unique_characters' => $string->unique_characters,
                        'word_count' => $string->word_count,
                        'sha256_hash' => $string->sha256_hash,
                        'character_frequency_map' => $string->character_frequency_map,
                    ],
                    'created_at' => $string->created_at->toIso8601String(),
                ];
            }),
            'count' => $strings->count(),
            'interpreted_query' => [
                'original' => $query,
                'parsed_filters' => $filters,
            ],
        ]);
    }

    // DELETE /strings/{string_value}
    public function destroy($string_value)
    {
        $sha256 = hash('sha256', $string_value);
        $string = StringAnalyzer::find($sha256);

        if (!$string) {
            return response()->json(['error' => 'String not found'], 404);
        }

        $string->delete();
        return response()->json(null, 204);
    }

    private function computeProperties($value)
    {
        $length = strlen($value);
        $is_palindrome = strtolower($value) === strrev(strtolower($value));
        $unique_characters = count(array_unique(str_split($value)));
        $word_count = count(preg_split('/\s+/', trim($value)));
        $character_frequency_map = array_count_values(str_split($value));

        return [
            'length' => $length,
            'is_palindrome' => $is_palindrome,
            'unique_characters' => $unique_characters,
            'word_count' => $word_count,
            'character_frequency_map' => $character_frequency_map,
        ];
    }

    private function parseNaturalLanguageQuery($query)
    {
        $filters = [];

        $query = strtolower($query);

        // Example: "all single word palindromic strings"
        if (str_contains($query, 'single word') && str_contains($query, 'palindromic')) {
            $filters['word_count'] = 1;
            $filters['is_palindrome'] = true;
        }

        // Example: "strings longer than 10 characters"
        if (preg_match('/longer than (\d+)/', $query, $matches)) {
            $filters['min_length'] = (int)$matches[1] + 1;
        }

        // Example: "palindromic strings that contain the first vowel"
        if (str_contains($query, 'palindromic') && str_contains($query, 'first vowel')) {
            $filters['is_palindrome'] = true;
            $filters['contains_character'] = 'a'; // Heuristic: first vowel is 'a'
        }

        // Example: "strings containing the letter z"
        if (preg_match('/containing the letter (\w)/', $query, $matches)) {
            $filters['contains_character'] = $matches[1];
        }

        return $filters;
    }
}
