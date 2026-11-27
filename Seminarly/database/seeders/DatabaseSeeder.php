<?php

namespace Database\Seeders;

use App\Models\{Event, Speaker, TicketType, User};
use App\Services\EventRegistrationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin=User::updateOrCreate(['email'=>'admin@seminarly.local'],['name'=>'Seminarly Admin','password'=>Hash::make('seminarly123'),'role'=>'admin','is_active'=>true,'email_verified_at'=>now()]);
        $attendee=User::updateOrCreate(['email'=>'attendee@seminarly.local'],['name'=>'Alex Morgan','password'=>Hash::make('seminarly123'),'role'=>'attendee','is_active'=>true,'email_verified_at'=>now()]);
        User::updateOrCreate(['email'=>'staff@seminarly.local'],['name'=>'Jordan Lee','password'=>Hash::make('seminarly123'),'role'=>'staff','is_active'=>true,'email_verified_at'=>now()]);

        $speakers=[];
        foreach ([
            ['Mina Villanueva','Community design researcher'],['Theo Ramirez','Climate and cities'],['Samira de la Cruz','Creative technology'],['Luis Navarro','Public interest design'],
        ] as [$name,$specialty]) $speakers[$name]=Speaker::firstOrCreate(['name'=>$name],['specialization'=>$specialty,'biography'=>'A curious practitioner bringing research and lived experience into the room.']);

        $events=[
            ['A Future We Can Share','Conference','Designing cities for people, not just the map. A day of practical ideas for more welcoming streets, calmer neighborhoods, and public spaces that bring us together.','The Foundry, Cebu City',12,90,'#dce9e4',0,'Theo Ramirez','Mina Villanueva'],
            ['Small Signals, Big Futures','Seminar','A warm, thoughtful look at the signals shaping our work and everyday lives. Bring a question you have been carrying and leave with a few better ones.','Studio 14, Cebu City',19,55,'#ebe3f0',350,'Samira de la Cruz'],
            ['The Useful Internet','Workshop','A hands-on afternoon exploring small digital tools that make community life more human, accessible, and a little less noisy.','Common Ground, Mandaue',27,36,'#f1e5d2',150,'Samira de la Cruz','Luis Navarro'],
            ['Food, Place & Belonging','Conference','Local kitchens, local knowledge. Meet the people building a more resilient food culture from the ground up.','Casa Verde Hall, Cebu City',34,120,'#dfe8d9',500,'Mina Villanueva','Luis Navarro'],
            ['Better Questions at Work','Seminar','A candid conversation about collaboration, creative practice, and how to make space for good work without burning out.','The Reading Room, Cebu City',42,65,'#e3e9f0',0,'Theo Ramirez'],
        ];
        foreach ($events as $eventRow) {
            [$title,$category,$description,$venue,$days,$capacity,$color,$price]=array_slice($eventRow,0,8);
            $speakerNames=array_slice($eventRow,8);
            $start=now()->addDays($days)->setTime(9,30); $deadline=$start->copy()->subDays(2)->toDateString();
            $event=Event::updateOrCreate(['title'=>$title],['description'=>$description,'category'=>$category,'venue'=>$venue,'start_date'=>$start,'end_date'=>$start->copy()->addHours(7),'registration_deadline'=>$deadline,'capacity'=>$capacity,'status'=>'published','cover_color'=>$color]);
            $event->speakers()->sync(collect($speakerNames)->map(fn($name)=>$speakers[$name]->id)->all());
            if (!$event->ticketTypes()->exists()) $event->ticketTypes()->create(['name'=>'General admission','price'=>$price,'quantity'=>$capacity]);
            if (!$event->schedules()->exists()) {
                $event->schedules()->create(['session_title'=>'Doors open & welcome','start_time'=>$start,'end_time'=>$start->copy()->addMinutes(30),'room'=>$venue]);
                $event->schedules()->create(['session_title'=>'A conversation worth having','start_time'=>$start->copy()->addMinutes(45),'end_time'=>$start->copy()->addHours(2),'room'=>'Main room']);
            }
        }
        $service=app(EventRegistrationService::class);
        foreach (Event::whereIn('title',['A Future We Can Share','Small Signals, Big Futures'])->get() as $event) {
            if (! $attendee->registrations()->where('event_id',$event->id)->exists()) {
                $type=$event->ticketTypes()->first();
                if ($type) $service->registerParticipant($attendee,$event->id,$type->id);
            }
        }

        $this->call(AdditionalEventsSeeder::class);
    }
}
