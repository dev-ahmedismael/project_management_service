<?php

namespace App\Repositories\V1\User;

use App\Models\User;

class UserRepository
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // logic for listing resources
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($request)
    {
        $user = User::create($request);
        $profile = $user->profile()->create($request);
        HandelSingleMedia($profile, $request['avatar'] ?? null,'avatar');
        return $user;
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // logic for showing a single resource
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id,$request)
    {
        // logic for updating a resource
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // logic for deleting a resource
    }
}
