<?php

namespace Database\Seeders;

use App\Models\{Event, Speaker};
use Illuminate\Database\Seeder;

class AdditionalEventsSeeder extends Seeder
{
    public function run(): void
    {
        $speakers = [];
        foreach ([
            ['Mina Villanueva', 'Community design researcher'],
            ['Theo Ramirez', 'Climate and cities'],
            ['Samira de la Cruz', 'Creative technology'],
            ['Luis Navarro', 'Public interest design'],
        ] as [$name, $specialty]) {
            $speakers[$name] = Speaker::firstOrCreate(
                ['name' => $name],
                ['specialization' => $specialty, 'biography' => 'A curious practitioner bringing research and lived experience into the room.'],
            );
        }

        $events = [
            [
                'title' => 'A City That Welcomes Everyone',
                'category' => 'Seminar',
                'description' => 'Explore how thoughtful streets, accessible public spaces, and local voices can make Cebu a more welcoming city for everyone.',
                'venue' => 'The Foundry, Cebu City', 'days' => 10, 'capacity' => 80, 'price' => 0, 'color' => '#bfd5ee',
                'speakers' => ['Theo Ramirez', 'Mina Villanueva'], 'session' => 'Designing for everyday belonging',
            ],
            [
                'title' => 'Build a Better Digital Tool',
                'category' => 'Workshop',
                'description' => 'A practical, beginner-friendly workshop on shaping useful digital tools around real community needs.',
                'venue' => 'Common Ground, Mandaue', 'days' => 17, 'capacity' => 36, 'price' => 250, 'color' => '#c9c5f0',
                'speakers' => ['Samira de la Cruz', 'Luis Navarro'], 'session' => 'From community need to first prototype',
            ],
            [
                'title' => 'Cebu Ideas & Innovation Forum',
                'category' => 'Conference',
                'description' => 'A day of conversations connecting local creativity, technology, and the people building a more inclusive future.',
                'venue' => 'Harborview Conference Hall, Cebu City', 'days' => 24, 'capacity' => 140, 'price' => 650, 'color' => '#b8d9d4',
                'speakers' => ['Mina Villanueva', 'Samira de la Cruz'], 'session' => 'Ideas with room to grow',
            ],
            [
                'title' => 'Stories That Move Communities',
                'category' => 'Seminar',
                'description' => 'Learn how clear, honest storytelling can bring people together and help community-led work reach the people it serves.',
                'venue' => 'The Reading Room, Cebu City', 'days' => 31, 'capacity' => 60, 'price' => 200, 'color' => '#e0c5cf',
                'speakers' => ['Luis Navarro', 'Theo Ramirez'], 'session' => 'Telling stories with care',
            ],
            [
                'title' => 'Climate-Ready Neighborhoods Lab',
                'category' => 'Workshop',
                'description' => 'Work through practical ideas for safer, cooler neighborhoods that are ready for a changing climate.',
                'venue' => 'Civic Commons, Cebu City', 'days' => 38, 'capacity' => 32, 'price' => 300, 'color' => '#c6dfcb',
                'speakers' => ['Theo Ramirez', 'Mina Villanueva'], 'session' => 'Mapping local climate strengths',
            ],
            [
                'title' => 'The Future of Work & Creativity',
                'category' => 'Conference',
                'description' => 'Meet creative teams and independent thinkers exploring healthier, more collaborative ways to work and make things.',
                'venue' => 'Studio 14, Cebu City', 'days' => 45, 'capacity' => 120, 'price' => 750, 'color' => '#d5c8ee',
                'speakers' => ['Samira de la Cruz', 'Luis Navarro'], 'session' => 'Making meaningful work together',
            ],
        ];

        foreach ($events as $details) {
            $start = now()->addDays($details['days'])->setTime(9, 30);
            $event = Event::updateOrCreate(
                ['title' => $details['title']],
                [
                    'description' => $details['description'],
                    'category' => $details['category'],
                    'venue' => $details['venue'],
                    'start_date' => $start,
                    'end_date' => $start->copy()->addHours(7),
                    'registration_deadline' => $start->copy()->subDays(2)->toDateString(),
                    'capacity' => $details['capacity'],
                    'status' => 'published',
                    'cover_color' => $details['color'],
                ],
            );

            $event->speakers()->sync(collect($details['speakers'])->map(fn ($name) => $speakers[$name]->id)->all());

            if (! $event->ticketTypes()->exists()) {
                $event->ticketTypes()->create([
                    'name' => 'General admission',
                    'price' => $details['price'],
                    'quantity' => $details['capacity'],
                ]);
            }

            if (! $event->schedules()->exists()) {
                $event->schedules()->createMany([
                    ['session_title' => 'Doors open & welcome', 'start_time' => $start, 'end_time' => $start->copy()->addMinutes(30), 'room' => $details['venue']],
                    ['session_title' => $details['session'], 'start_time' => $start->copy()->addMinutes(45), 'end_time' => $start->copy()->addHours(2), 'room' => 'Main room'],
                ]);
            }
        }
    }
}
