<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
public function up()
{
Schema::create('orders', function (Blueprint $table) {
$table->id();
$table->string('name');
$table->string('phone');
$table->string('email')->nullable();
$table->text('address');
$table->foreignId('service_id')->constrained('services');
$table->dateTime('pickup_at')->nullable();
$table->enum('status', ['pending','picked','processing','done','cancelled'])->default('pending');
$table->decimal('price', 10, 2)->nullable();
$table->text('notes')->nullable();
$table->timestamps();
});
}


public function down()
{
Schema::dropIfExists('orders');
}
};