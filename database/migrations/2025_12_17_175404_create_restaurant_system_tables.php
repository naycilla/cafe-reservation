<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id(); 
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('cafes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cafe_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('address');
            $table->string('city');
            $table->time('opening_time');
            $table->time('closing_time');
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained();
            $table->foreignId('branch_id')->nullable()->constrained(); 
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('table_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); 
            $table->timestamps();
        });

        Schema::create('tables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained();
            $table->foreignId('table_type_id')->constrained();
            $table->string('number');
            $table->integer('capacity');
            $table->string('status')->default('available');
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable(); 
            $table->timestamp('payment_time')->useCurrent();
            $table->string('status'); 
            $table->decimal('grand_total', 12, 2);
            $table->timestamps();
        });

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('payment_id')->nullable()->constrained();
            $table->foreignId('staff_id')->nullable()->references('id')->on('users');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('status');
            $table->timestamps();
        });

        Schema::create('reservation_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained()->onDelete('cascade');
            $table->foreignId('table_id')->constrained();
            $table->timestamps();
        });

        Schema::create('payment_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained();
            $table->timestamp('time');
            $table->string('method');
            $table->string('status');
            $table->decimal('total', 12, 2);
            $table->string('image_proof')->nullable(); 
            $table->timestamps();
        });

    }

    public function down() {
        Schema::dropIfExists('payment_details');
        Schema::dropIfExists('reservation_details');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('tables');
        Schema::dropIfExists('table_types');
        Schema::dropIfExists('users');
        Schema::dropIfExists('branches');
        Schema::dropIfExists('cafes');
        Schema::dropIfExists('roles');
    }
};