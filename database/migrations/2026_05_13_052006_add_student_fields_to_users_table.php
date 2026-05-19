<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Student Info

            $table->string('phone')->nullable();

            $table->string('cnic')->nullable();

            $table->date('date_of_birth')->nullable();

            $table->string('gender')->nullable();

            $table->string('image')->nullable();

            // Father Info

            $table->string('father_name')->nullable();

            $table->string('father_phone')->nullable();

            $table->string('father_cnic')->nullable();

            $table->string('occupation')->nullable();

            // Admission Info

            $table->date('joining_date')->nullable();

            $table->string('previous_school')->nullable();

            $table->string('last_qualification')->nullable();

            $table->string('admission_fee')->nullable();

            $table->string('monthly_fee')->nullable();

            // Address

            $table->text('address')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([

                'phone',
                'cnic',
                'date_of_birth',
                'gender',
                'image',

                'father_name',
                'father_phone',
                'father_cnic',
                'occupation',

                'joining_date',
                'previous_school',
                'last_qualification',
                'admission_fee',
                'monthly_fee',

                'address'

            ]);

        });
    }
};