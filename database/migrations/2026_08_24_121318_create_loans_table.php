<?php

use App\Enums\LoanStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            $table->string('reader_name');
            $table->date('loan_date');
            $table->date('due_date');
            $table->unsignedTinyInteger('status')->default(LoanStatus::ACTIVE->value);
            $table->timestamps();

            // Indexes for filtering
            $table->index('reader_name');
            $table->index('loan_date');
            $table->index('due_date');
            $table->index('status');

            // Composite index for frequent queries
            $table->index(['book_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
