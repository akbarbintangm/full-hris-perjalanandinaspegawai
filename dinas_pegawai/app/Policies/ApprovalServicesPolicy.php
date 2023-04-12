<?php

namespace App\Policies;

use App\Models\ApprovalServices;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ApprovalServicesPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        //
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ApprovalServices  $approvalServices
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, ApprovalServices $approvalServices)
    {
        //
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        //
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ApprovalServices  $approvalServices
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, ApprovalServices $approvalServices)
    {
        //
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ApprovalServices  $approvalServices
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, ApprovalServices $approvalServices)
    {
        //
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ApprovalServices  $approvalServices
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, ApprovalServices $approvalServices)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\ApprovalServices  $approvalServices
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, ApprovalServices $approvalServices)
    {
        //
    }
}
