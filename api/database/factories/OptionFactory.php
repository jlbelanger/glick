<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OptionFactory extends Factory
{
	public function definition() : array
	{
		return [
			'action_type_id' => \App\Models\ActionType::factory(),
			'label' => 'Foo',
		];
	}
}
