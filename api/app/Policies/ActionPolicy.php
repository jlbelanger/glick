<?php

namespace App\Policies;

use App\Models\Action;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ActionPolicy
{
	use HandlesAuthorization;

	public function view(User $currentUser, Action $action) : bool
	{
		return $currentUser->id === $action->actionType->user_id;
	}

	public function create(User $currentUser, Action $action) : bool // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
	{
		return true;
	}

	public function delete(User $currentUser, Action $action) : bool
	{
		return $this->view($currentUser, $action);
	}

	public function update(User $currentUser, Action $action) : bool
	{
		return $this->view($currentUser, $action);
	}

	public function viewAny(User $currentUser, Action $action) : bool // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
	{
		return true;
	}
}
