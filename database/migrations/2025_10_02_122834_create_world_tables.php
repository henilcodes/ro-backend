<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->char('iso3', 3)->nullable();
            $table->char('iso2', 2)->nullable();
            $table->string('phonecode')->nullable();
            $table->string('capital')->nullable();
            $table->string('currency')->nullable();
            $table->string('currency_symbol')->nullable();
            $table->string('tld')->nullable();
            $table->string('native')->nullable();
            $table->string('region')->nullable();
            $table->string('subregion')->nullable();

            $table->text('timezones')->nullable();
            $table->text('translations')->nullable();

            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            $table->string('emoji', 191)->nullable();
            $table->string('emojiU', 191)->nullable();

            $table->boolean('status')->default(0);
            $table->string('wikiDataId')->nullable()->comment('Rapid API GeoDB Cities');
            $table->text('currency_name')->nullable();
            $table->text('numeric_code')->nullable();
            $table->text('nationality')->nullable();
            $table->timestamps();
        });

        Schema::create('states', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->char('country_code', 2);

            $table->string('fips_code')->nullable();
            $table->string('iso2')->nullable();
            $table->string('type')->nullable();
            $table->string('level')->nullable();
            $table->string('native')->nullable();
            $table->string('parent_id')->nullable();

            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            $table->boolean('status')->default(0);
            $table->string('wikiDataId')->nullable()->comment('Rapid API GeoDB Cities');

            $table->foreignId('country_id')->references('id')->on('countries')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('cities', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            $table->string('state_code');
            $table->char('country_code', 2);

            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->boolean('status')->default(0);

            $table->string('wikiDataId')->nullable()->comment('Rapid API GeoDB Cities');
            $table->foreignId('state_id')->references('id')->on('states')->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cities');
        Schema::dropIfExists('states');
        Schema::dropIfExists('countries');
    }
};
