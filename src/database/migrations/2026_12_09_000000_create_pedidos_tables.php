<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('cliente');
            $t->string('api_token', 64)->nullable()->unique();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->string('nombre')->unique(); $t->string('autor'); $t->decimal('precio', 10, 2); $t->unsignedInteger('stock'); $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained(); $t->string('status'); $t->decimal('total', 10, 2); $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete(); $t->foreignId('product_id')->constrained();
            $t->unsignedInteger('cantidad'); $t->decimal('precio', 10, 2); $t->timestamps();
        });
        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->nullable(); $t->foreignId('order_id')->nullable(); $t->string('accion'); $t->json('detalle'); $t->timestamps();
        });
    }
};
