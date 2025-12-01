<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;
use App\Models\Movie;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        // Create Genres
        $action = Genre::create([
            'name' => 'Action',
            'description' => 'High-octane movies with intense sequences'
        ]);

        $comedy = Genre::create([
            'name' => 'Comedy',
            'description' => 'Humorous and entertaining films'
        ]);

        $drama = Genre::create([
            'name' => 'Drama',
            'description' => 'Serious narratives focused on character development'
        ]);

        $scifi = Genre::create([
            'name' => 'Science Fiction',
            'description' => 'Futuristic and imaginative stories'
        ]);

        $horror = Genre::create([
            'name' => 'Horror',
            'description' => 'Scary and suspenseful films'
        ]);

        // Create Sample Movies
        Movie::create([
            'title' => 'The Dark Knight',
            'description' => 'Batman faces the Joker in Gotham City',
            'release_year' => 2008,
            'director' => 'Christopher Nolan',
            'rating' => 9.0,
            'genre_id' => $action->id
        ]);

        Movie::create([
            'title' => 'Inception',
            'description' => 'A thief enters dreams to plant ideas',
            'release_year' => 2010,
            'director' => 'Christopher Nolan',
            'rating' => 8.8,
            'genre_id' => $scifi->id
        ]);

        Movie::create([
            'title' => 'The Shawshank Redemption',
            'description' => 'Two imprisoned men bond over years',
            'release_year' => 1994,
            'director' => 'Frank Darabont',
            'rating' => 9.3,
            'genre_id' => $drama->id
        ]);

        Movie::create([
            'title' => 'Superbad',
            'description' => 'Two teens try to enjoy their last days of high school',
            'release_year' => 2007,
            'director' => 'Greg Mottola',
            'rating' => 7.6,
            'genre_id' => $comedy->id
        ]);

        Movie::create([
            'title' => 'The Conjuring',
            'description' => 'Paranormal investigators help a family',
            'release_year' => 2013,
            'director' => 'James Wan',
            'rating' => 7.5,
            'genre_id' => $horror->id
        ]);

        Movie::create([
            'title' => 'Interstellar',
            'description' => 'Astronauts travel through a wormhole',
            'release_year' => 2014,
            'director' => 'Christopher Nolan',
            'rating' => 8.7,
            'genre_id' => $scifi->id
        ]);
    }
}