<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('email_configurations', function (Blueprint $table) {
            $table->text('password')->nullable()->change();
        });

        $this->convertPasswords(function (string $password): string {
            try {
                Crypt::decryptString($password);

                return $password;
            } catch (DecryptException) {
                return Crypt::encryptString($password);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->convertPasswords(fn (string $password): string => Crypt::decryptString($password));

        Schema::table('email_configurations', function (Blueprint $table) {
            $table->string('password')->nullable()->change();
        });
    }

    /**
     * @param  Closure(string): string  $convert
     */
    private function convertPasswords(Closure $convert): void
    {
        DB::table('email_configurations')->whereNotNull('password')->get()->each(
            fn (object $row) => DB::table('email_configurations')
                ->where('id', $row->id)
                ->update(['password' => $convert($row->password)])
        );
    }
};
