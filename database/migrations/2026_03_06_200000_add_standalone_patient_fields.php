<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->string('fullname')->nullable()->after('file_number');
            $table->date('date_of_birth')->nullable()->after('fullname');
            $table->string('gender')->nullable()->after('date_of_birth');
            $table->string('phone')->nullable()->after('gender');
            $table->string('email')->nullable()->after('phone');
            $table->text('address')->nullable()->after('email');
            $table->string('city')->nullable()->after('address');
            $table->string('state')->nullable()->after('city');
            $table->string('nin')->nullable()->after('state');
            $table->string('photo')->nullable()->after('nin');
            $table->string('blood_group')->nullable()->after('photo');
            $table->string('marital_status')->nullable()->after('blood_group');
            $table->string('emergency_contact_name')->nullable()->after('marital_status');
            $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_name');
            $table->string('occupation')->nullable()->after('emergency_contact_phone');
            $table->uuid('facility_id')->nullable()->after('occupation');
            $table->uuid('registered_by')->nullable()->after('facility_id');

            // Make enrollee fields nullable (legacy, no longer required)
            $table->string('enrollee_number')->nullable()->change();
            $table->string('enrollee_type')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn([
                'fullname', 'date_of_birth', 'gender', 'phone', 'email',
                'address', 'city', 'state', 'nin', 'photo', 'blood_group',
                'marital_status', 'emergency_contact_name', 'emergency_contact_phone',
                'occupation', 'facility_id', 'registered_by',
            ]);
        });
    }
};
