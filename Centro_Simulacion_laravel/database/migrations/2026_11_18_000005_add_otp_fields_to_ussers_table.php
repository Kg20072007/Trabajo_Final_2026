<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ussers', function (Blueprint $table) {
            // Requerido por MustVerifyEmail (el modelo ya declara email_verified_at).
            if (!Schema::hasColumn('ussers', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable();
            }
            // Código OTP para recuperación de contraseña.
            $table->string('codigo_otp', 6)->nullable()->after('remember_token');
            $table->timestamp('otp_expires_at')->nullable()->after('codigo_otp');
        });
    }

    public function down(): void
    {
        Schema::table('ussers', function (Blueprint $table) {
            $table->dropColumn(['codigo_otp', 'otp_expires_at']);
        });
    }
};
