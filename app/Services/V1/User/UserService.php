<?php

namespace App\Services\V1\User;

use App\Repositories\V1\User\UserRepository;
use Exception;

class UserService
{

    public function __construct(private UserRepository $userRepository){}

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
        try{
            $user = $this->userRepository->store($request);
            return $user;
         } catch(Exception $e){
             return apiErrorResponse($e->getMessage());
        }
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
