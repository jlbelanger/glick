<?php

namespace App\Policies;

use App\Models\ActionType;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ActionTypePolicy
{
	use HandlesAuthorization;

	public function view(User $currentUser, ActionType $actionType) : bool
	{
		return $currentUser->id === $actionType->user_id;
	}

	public function create(User $currentUser, ActionType $actionType) : bool // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
	{
		return true;
	}

	public function delete(User $currentUser, ActionType $actionType) : bool
	{
		return $this->view($currentUser, $actionType);
	}

	public function update(User $currentUser, ActionType $actionType) : bool
	{
		return $this->view($currentUser, $actionType);
	}

	public function viewAny(User $currentUser, ActionType $actionType) : bool // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
	{
		return true;
	}
}
