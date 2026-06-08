<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToChatLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds columns to support storing role/source and optional analytics fields.
     */
    public function up()
    {
        Schema::table('chat_logs', function (Blueprint $table) {
            // Which side sent the message: 'user' or 'bot'
            $table->string('role')->default('user')->after('user_id');

            // Where the bot answer came from (if applicable): 'database', 'context', 'system', etc.
            $table->string('source')->nullable()->after('message');

            // Optional: reference to chatbot_knowledge.id when source == 'database'
            $table->unsignedBigInteger('knowledge_id')->nullable()->after('source');

            // Optional: session id to group chat exchanges (string to avoid FK complexity)
            $table->string('session_id')->nullable()->after('knowledge_id');

            // Indexes to help analytics queries
            $table->index('user_id');
            $table->index('role');
            $table->index('source');
            $table->index('knowledge_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('chat_logs', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['role']);
            $table->dropIndex(['source']);
            $table->dropIndex(['knowledge_id']);
            $table->dropIndex(['created_at']);

            $table->dropColumn('session_id');
            $table->dropColumn('knowledge_id');
            $table->dropColumn('source');
            $table->dropColumn('role');
        });
    }
}
