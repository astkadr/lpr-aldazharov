<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->text('description')->nullable()->after('title');
            $table->string('title', 103)->change();
            $table->unique(['author_id', 'title']);
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropUnique(['author_id', 'title']);
            $table->dropColumn('description');
            $table->string('title', 150)->change();
        });
    }
};
