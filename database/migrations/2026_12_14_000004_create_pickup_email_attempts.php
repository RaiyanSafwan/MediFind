<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        Schema::create('pickup_email_attempts',function(Blueprint $t){
            $t->id();
            $t->foreignId('pickup_request_id')->constrained()->cascadeOnDelete();
            $t->string('event',40);
            $t->string('state',24);
            $t->string('provider_id')->nullable();
            $t->unsignedSmallInteger('http_status')->nullable();
            $t->string('detail')->nullable();
            $t->timestamps();
            $t->unique(['pickup_request_id','event']);
            $t->index(['state','updated_at']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('pickup_email_attempts');
    }
};
