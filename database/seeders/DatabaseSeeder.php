<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Movie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Create or update Admin Account
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Cinema',
                'password' => bcrypt('password'),
                'is_admin' => true,
            ]
        );

        // Create or update Regular User Account
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Regular User',
                'password' => bcrypt('password'),
                'is_admin' => false,
            ]
        );

        $this->call([
            GenreSeeder::class,
            CinemaSeeder::class,
            RoomSeeder::class,
            SeatSeeder::class,
            MovieSeeder::class,
            ShowtimeSeeder::class,
            BookingSeeder::class,
            BookingDetailsSeeder::class,
            PaymentSeeder::class,
        ]);

        // Ensure movies have a poster (use placeholder if missing)
        Movie::whereNull('poster')
            ->orWhere('poster', '')
            ->get()
            ->each(function (Movie $movie) {
                $movie->poster = 'https://via.placeholder.com/600x900?text=' . urlencode($movie->title ?? 'Poster');
                $movie->save();
            });
    }
}
