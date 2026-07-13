<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $movies = [
            [
                'title' => 'Dune: Part Two',
                'description' => 'Paul Atreides unites with Chani and the Fremen while on a warpath of revenge against the conspirators who destroyed his family.',
                'release_date' => '2024-03-01',
                'duration' => 166,
                'poster' => 'posters/4KfDpwjrrzkuNjgZf4lrW92ReY4tAXFrReylVIX3.jpg',
                'trailer' => 'https://www.youtube.com/embed/Way9Dexny3w',
                'genres' => ['Action', 'Sci-Fi'],
            ],
            [
                'title' => 'Oppenheimer',
                'description' => 'The story of American scientist J. Robert Oppenheimer and his role in the development of the atomic bomb.',
                'release_date' => '2023-07-21',
                'duration' => 180,
                'poster' => 'posters/q1iT0tiyPf6a373KbcXzAfw4eVr6fpJkV8Wq1zFu.jpg',
                'trailer' => 'https://www.youtube.com/embed/uYPbbksJxIg',
                'genres' => ['Drama'],
            ],
            [
                'title' => 'Interstellar',
                'description' => 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.',
                'release_date' => '2014-11-07',
                'duration' => 169,
                'poster' => 'posters/7ACJ6M3N1sBqF3QsCnElCuJRDyyaG6PJ0HCPTm0x.jpg',
                'trailer' => 'https://www.youtube.com/embed/zSWdZVtXT7E',
                'genres' => ['Sci-Fi', 'Drama'],
            ],
            [
                'title' => 'The Dark Knight',
                'description' => 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.',
                'release_date' => '2008-07-18',
                'duration' => 152,
                'poster' => 'posters/Hq2ybNdLnIi3UOeeoFZIOctRJTmvcg69MrbpAQJD.jpg',
                'trailer' => 'https://www.youtube.com/embed/EXeTwQWrcwY',
                'genres' => ['Action', 'Drama'],
            ],
            [
                'title' => 'Spider-Man: Across the Spider-Verse',
                'description' => 'Miles Morales catapults across the Multiverse, where he encounters a team of Spider-People charged with protecting its very existence.',
                'release_date' => '2023-06-02',
                'duration' => 140,
                'poster' => 'posters/12CMPjnSZFb1UiW3UQdEeo0OlqENjHv1DuhVTijd.png',
                'trailer' => 'https://www.youtube.com/embed/shW9i6k8cB0',
                'genres' => ['Action', 'Sci-Fi'],
            ],
            [
                'title' => 'Avatar: The Way of Water',
                'description' => 'Jake Sully leads the Omaticaya clan against the destructive colonization of Pandora.',
                'release_date' => '2022-12-16',
                'duration' => 192,
                'poster' => 'posters/eFNmZD5qplXaOYWOvinxMsqSZGYvA2aZsiJwx9Lx.png',
                'trailer' => 'https://www.youtube.com/embed/d9MyW72EsYw',
                'genres' => ['Action', 'Sci-Fi'],
            ],
            [
                'title' => 'Inception',
                'description' => 'A skilled thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.',
                'release_date' => '2010-07-16',
                'duration' => 148,
                'poster' => 'posters/itngFfbW2BpSoOkdd7o0RuHaYaU8bk4JKoC0HeqQ.jpg',
                'trailer' => 'https://www.youtube.com/embed/YoHD_XwrzKc',
                'genres' => ['Action', 'Sci-Fi', 'Drama'],
            ],
            [
                'title' => 'The Shawshank Redemption',
                'description' => 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.',
                'release_date' => '1994-10-14',
                'duration' => 142,
                'poster' => 'posters/sv0Vk47tnNsqfOe4grnDwPxNHbB2GdbUqVDZ5Mpy.png',
                'trailer' => 'https://www.youtube.com/embed/6hB3S9bIaco',
                'genres' => ['Drama'],
            ],
            [
                'title' => 'Ready Player One',
                'description' => 'When the creator of a virtual reality world called the OASIS dies, he releases a video in which he talks about hiding his wealth inside the OASIS and leaving it to the winner of a contest.',
                'release_date' => '2018-03-29',
                'duration' => 140,
                'poster' => 'posters/8UfS6kD3mP1AWfupuOLCYnfruX1I72Prh6k8vWsh.jpg',
                'trailer' => 'https://www.youtube.com/embed/cSp1dM2Vj48',
                'genres' => ['Action', 'Sci-Fi'],
            ],
        ];

        foreach ($movies as $movieData) {
            $genres = $movieData['genres'];
            unset($movieData['genres']);

            $movie = Movie::updateOrCreate(
                ['title' => $movieData['title']],
                array_merge($movieData, [
                    'updated_at' => now(),
                ])
            );

            Movie::where('title', $movieData['title'])
                ->update(array_merge($movieData, [
                    'updated_at' => now(),
                ]));

            $genreIds = Genre::whereIn('name', $genres)->pluck('id')->toArray();
            $movie->genres()->sync($genreIds);
        }
    }
}
