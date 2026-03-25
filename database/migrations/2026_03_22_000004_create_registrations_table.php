<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table): void {
            $table->id();

            $table->string('registration_code', 32)->unique();
            $table->string('nik', 32)->index();

            $table->string('nama');
            $table->text('alamat');
            $table->string('jenis_kelamin', 16);

            $table->string('nomor_plat', 32);
            $table->string('merk_kendaraan');
            $table->unsignedSmallInteger('tahun_kendaraan');

            $table->string('motor_photo_path');
            $table->string('proof_image_path')->nullable();

            $table->string('status', 24)->default('pending')->index();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('rejected_at')->nullable();

            $table->timestamp('expires_at')->nullable()->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
