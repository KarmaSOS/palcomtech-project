<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Inbox notifications work from both sides of a request:
     *  - is_read     => the REQUESTER has read the "accepted / declined" update   (already existed)
     *  - owner_read  => the ARTIST has read the "new request" notification        (new)
     */
    public function up(): void
    {
        Schema::table('commission_requests', function (Blueprint $table) {
            $table->boolean('owner_read')->default(false)->after('is_read');
        });
    }

    public function down(): void
    {
        Schema::table('commission_requests', function (Blueprint $table) {
            $table->dropColumn('owner_read');
        });
    }
};
