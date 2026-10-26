
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('registration_id')->unique();
            $table->unsignedBigInteger('payment_account_id');
            $table->string('external_id', 100)->unique();
            $table->decimal('amount', 12, 2);
            $table->string('method', 50)->nullable();

            $table->enum('status', [
                'pending',
                'paid',
                'expired',
                'failed',
            ])->default('pending');

            $table->dateTime('paid_at')->nullable();
            $table->dateTime('expired_at');

            $table->timestamps();

            $table->foreign('registration_id')
                ->references('id')
                ->on('registrations')
                ->restrictOnDelete();

            $table->foreign('payment_account_id')
                ->references('id')
                ->on('payment_accounts')
                ->restrictOnDelete();
        });
    if (DB::connection()->getDriverName() !== 'sqlite') {
        DB::statement("
            ALTER TABLE payments
            ADD CONSTRAINT chk_payments_amount_positive
            CHECK (amount > 0)
        ");
    }
}

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};