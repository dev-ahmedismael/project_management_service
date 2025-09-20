<?php

namespace App\Observers\Profile;

use App\Models\profile;
use Illuminate\Support\Facades\DB;

class ProfileObserve
{
    /**
     * Handle the profile "created" event.
     */
    public function created(profile $profile): void
    {
            if ($profile->emp_number) {
                return;
            }

            do {
                $number = str_pad((int) Profile::max(DB::raw('CAST(SUBSTRING(emp_number, 4) AS UNSIGNED)')) + 1, 4, '0', STR_PAD_LEFT);
                $empNumber = 'EMP' . $number;
            } while (Profile::where('emp_number', $empNumber)->exists());

            $profile->update([
                'emp_number' => $empNumber,
            ]);
    }

    /**
     * Handle the profile "updated" event.
     */
    public function updated(profile $profile): void
    {
        //
    }

    /**
     * Handle the profile "deleted" event.
     */
    public function deleted(profile $profile): void
    {
        //
    }

    /**
     * Handle the profile "restored" event.
     */
    public function restored(profile $profile): void
    {
        //
    }

    /**
     * Handle the profile "force deleted" event.
     */
    public function forceDeleted(profile $profile): void
    {
        //
    }
}
