<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // DISKON10
            $table->enum('type', ['percent', 'fixed']); // percent
            $table->decimal('value', 8, 2); // 10
            $table->datetime('valid_from'); // now()->subDays(1)
            $table->datetime('valid_until'); // now()->addDays(30)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
