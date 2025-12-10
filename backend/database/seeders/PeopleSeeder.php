<?php

namespace Database\Seeders;

use App\Models\Person;
use App\Models\Picture;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PeopleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $peopleData = [
            [
                'name' => 'Alice Johnson',
                'age' => 25,
                'location' => 'New York',
                'pictures' => [
                    'https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60',
                ]
            ],
            [
                'name' => 'Sarah Williams',
                'age' => 23,
                'location' => 'Los Angeles',
                'pictures' => [
                    'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60',
                ]
            ],
            [
                'name' => 'Emma Davis',
                'age' => 26,
                'location' => 'Chicago',
                'pictures' => [
                    'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60',
                ]
            ],
            [
                'name' => 'Jessica Brown',
                'age' => 24,
                'location' => 'Houston',
                'pictures' => [
                    'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60',
                ]
            ],
            [
                'name' => 'Olivia Martinez',
                'age' => 27,
                'location' => 'Phoenix',
                'pictures' => [
                    'https://images.unsplash.com/photo-1517849845537-1d51a20414de?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60',
                ]
            ],
            [
                'name' => 'Sophia Anderson',
                'age' => 25,
                'location' => 'Miami',
                'pictures' => [
                    'https://images.unsplash.com/photo-1513519325949-59a43b04987b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60',
                ]
            ],
            [
                'name' => 'Isabella Rodriguez',
                'age' => 26,
                'location' => 'San Francisco',
                'pictures' => [
                    'https://images.unsplash.com/photo-1520675540063-ee896906cbbb?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60',
                ]
            ],
            [
                'name' => 'Mia Taylor',
                'age' => 23,
                'location' => 'Boston',
                'pictures' => [
                    'https://images.unsplash.com/photo-1506126613408-eca07ce68773?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60',
                ]
            ],
        ];

        foreach ($peopleData as $person) {
            $pictures = $person['pictures'];
            unset($person['pictures']);

            $createdPerson = Person::create($person);

            foreach ($pictures as $index => $pictureUrl) {
                Picture::create([
                    'person_id' => $createdPerson->id,
                    'image_url' => $pictureUrl,
                    'image_path' => 'pictures/' . $createdPerson->id . '/' . ($index + 1) . '.jpg',
                    'order' => $index,
                ]);
            }
        }
    }
}
