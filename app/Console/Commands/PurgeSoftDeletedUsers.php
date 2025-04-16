<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Carbon\Carbon;

class PurgeSoftDeletedUsers extends Command
{
    protected $signature = 'users:purge-soft-deleted';
    protected $description = 'Permanently delete users with is_deleted = 1 after 30 days';

    public function handle()
    {
        $threshold = Carbon::now()->subDays(30);

        // Get users marked as deleted who were updated more than 30 days ago
        $users = User::where('is_deleted', 1)
                     ->where('updated_at', '<=', $threshold)
                     ->get();

        $deletedCount = 0;
        foreach ($users as $user) {
            $user->delete(); // Permanently delete
            $deletedCount++;
        }

        $this->info("Deleted {$deletedCount} users permanently.");
    }
}
