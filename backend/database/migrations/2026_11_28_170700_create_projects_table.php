<?php

declare(strict_types= 1);

use App\Enums\ProjectStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table): void{
            $table->id();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->string('status',20)->default(ProjectStatus::Active->value)->index();
            $table->foreignId('owner_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down() : void
    {
        Schema::dropIfExists('projects');
    }
};