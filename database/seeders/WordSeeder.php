<?php
namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Word;


class WordSeeder extends Seeder
{
public function run(): void
{
$url = 'https://www-cs-faculty.stanford.edu/~knuth/sgb-words.txt';


// Try to fetch; allow local fallback if remote fails
$content = @file_get_contents($url);
if (! $content) {
// fallback: korte lijst als remote niet bereikbaar
$words = ['apple','table','chair','water','plane'];
} else {
$lines = preg_split('/\r?\n/', $content);
$words = [];
foreach ($lines as $line) {
$w = trim($line);
if (strlen($w) === 5) {
$words[] = strtolower($w);
}
}
$words = array_unique($words);
}


foreach ($words as $w) {
Word::firstOrCreate(['word' => $w]);
}
}
}