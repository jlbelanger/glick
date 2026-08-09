<?php

namespace App\Models;

use App\Models\Action;
use App\Models\ActionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Jlbelanger\Tapioca\Traits\Resource;

class Option extends Model
{
	use HasFactory, Resource, SoftDeletes;

	protected $fillable = [
		'action_type_id',
		'label',
	];

	protected $casts = [
		'action_type_id' => 'integer',
	];

	public function getHasEventsAttribute() : bool
	{
		return $this->actions()->exists();
	}

	public function additionalAttributes() : array
	{
		return ['has_events'];
	}

	public function defaultFilter() : array
	{
		return [
			'action_type.user_id' => [
				'eq' => Auth::guard('sanctum')->id(),
			],
		];
	}

	public function rules() : array
	{
		return [
			'data.attributes.label' => [$this->requiredOnCreate(), 'max:255'],
		];
	}

	public function singularRelationships() : array
	{
		return ['action_type'];
	}

	public function actions() : HasMany
	{
		return $this->hasMany(Action::class);
	}

	public function actionType() : BelongsTo
	{
		return $this->belongsTo(ActionType::class);
	}
}
