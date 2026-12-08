<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('urgencies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->string('slug', 30)->unique();
            $table->string('color', 20)->default('#F59E0B');
            $table->timestamps();
        });

        $now = now();
        DB::table('urgencies')->insert([
            [
                'name' => 'Rendah',
                'slug' => 'rendah',
                'color' => '#16A34A',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Sedang',
                'slug' => 'sedang',
                'color' => '#F59E0B',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Tinggi',
                'slug' => 'tinggi',
                'color' => '#E11D48',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        Schema::table('complaints', function (Blueprint $table) {
            $table->foreignId('urgency_id')
                ->nullable()
                ->after('urgency')
                ->constrained('urgencies')
                ->nullOnDelete();
        });

        $urgencies = DB::table('urgencies')->pluck('id', 'slug');
        foreach ($urgencies as $slug => $id) {
            DB::table('complaints')
                ->where('urgency', $slug)
                ->update(['urgency_id' => $id]);
        }
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropConstrainedForeignId('urgency_id');
        });

        Schema::dropIfExists('urgencies');
    }
};
