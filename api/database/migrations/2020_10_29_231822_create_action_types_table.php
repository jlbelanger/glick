<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public function up() : void
	{
		Schema::create('action_types', function (Blueprint $table) {
			$table->id();
			$table->foreignId('user_id')->constrained();
			$table->string('label');
			$table->boolean('is_continuous')->default(false);
			$table->enum('field_type', ['button', 'number', 'text']);
			$table->string('suffix')->nullable();
			$table->integer('order_num')->default(0);
			$table->timestamps();
			$table->softDeletes('deleted_at');
		});
	}

	public function down() : void
	{
		Schema::dropIfExists('action_types');
	}
};
