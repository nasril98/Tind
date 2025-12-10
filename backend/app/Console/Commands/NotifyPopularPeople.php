<?php

namespace App\Console\Commands;

use App\Models\Person;
use App\Mail\PopularPersonNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class NotifyPopularPeople extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:notify-popular-people';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email notification when a person gets more than 50 likes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $adminEmail = config('mail.from.address', 'admin@tindapp.com');

        // Get people with more than 50 likes who haven't been notified yet
        $popularPeople = Person::where('like_count', '>=', 50)->get();

        foreach ($popularPeople as $person) {
            try {
                Mail::to($adminEmail)->send(new PopularPersonNotification($person));
                $this->info("Notification sent for {$person->name} with {$person->like_count} likes");
            } catch (\Exception $e) {
                $this->error("Failed to send email for {$person->name}: " . $e->getMessage());
            }
        }

        $this->info('Cron job completed successfully');
    }
}
