<?php

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_geography', function (Blueprint $table) {
            $table->integer('id_geography')->primary();
            $table->string('uuid', 36)->unique();
            $table->string('name_en', 250);
            $table->string('name_kh', 250);
            $table->string('name_latin', 250);
            $table->enum('unit_en', ['Village', 'Commune', 'Quarter', 'District', 'Section', 'Municipality', 'Province',  'Capital']);
            $table->enum('unit_kh', ['ភូមិ', 'ឃុំ', 'សង្កាត់', 'ស្រុក', 'ខណ្ឌ',  'ក្រុង', 'ខេត្ត', 'រាជធានី']);
            $table->enum('unit_latin', ['Phum', 'Khum', 'Sangkat', 'Srok', 'Khan', 'Khaet', 'Krong', 'Reach Theani']);
            $table->integer('id_parent')->index('id_parent')->nullable();
        });

        $contents = File::get(base_path('/public/geo/provinces.json'));
        $provinces_json = json_decode(json: $contents);

        $contents = File::get(base_path('/public/geo/districts.json'));
        $districts_json = json_decode(json: $contents);

        $contents = File::get(base_path('/public/geo/communes.json'));
        $communes_json = json_decode(json: $contents);

        $contents = File::get(base_path('/public/geo/villages.json'));
        $villages_json = json_decode(json: $contents);

        try {
            DB::beginTransaction();
            foreach ($provinces_json->provinces as $key => $value) {
                DB::table('tbl_geography')->insert([
                    'id_geography' => intval($key),
                    'uuid' => (string) Str::uuid(),
                    'name_kh' => $value->name->km,
                    'name_en' => $value->name->latin,
                    'name_latin' => $value->name->latin,
                    'unit_kh' => $value->administrative_unit->km,
                    'unit_en' => $value->administrative_unit->en,
                    'unit_latin' => $value->administrative_unit->latin,
                    // 'geodata' => json_encode($value->geodata),
                    // 'iso3166_2' => $value->iso3166_2,
                    'id_parent' => null,
                ]);
            }
            foreach ($districts_json->districts as $key => $value) {
                DB::table('tbl_geography')->insert([
                    'id_geography' => intval($key),
                    'uuid' => (string) Str::uuid(),
                    'name_kh' => $value->name->km,
                    'name_en' => $value->name->latin,
                    'name_latin' => $value->name->latin,
                    'unit_kh' => $value->administrative_unit->km,
                    'unit_en' => $value->administrative_unit->en,
                    'unit_latin' => $value->administrative_unit->latin,
                    // 'geodata' => json_encode($value->geodata),
                    // 'iso3166_2' => null,
                    'id_parent' => intval(substr($key, 0, 2)),
                ]);
            }

            foreach ($communes_json->communes as $key => $value) {
                DB::table('tbl_geography')->insert([
                    'id_geography' => intval($key),
                    'uuid' => (string) Str::uuid(),
                    'name_kh' => $value->name->km,
                    'name_en' => $value->name->latin,
                    'name_latin' => $value->name->latin,
                    'unit_kh' => $value->administrative_unit->km,
                    'unit_en' => $value->administrative_unit->en,
                    'unit_latin' => $value->administrative_unit->latin,
                    // 'geodata' => json_encode($value->geodata),
                    // 'iso3166_2' => null,
                    'id_parent' => intval(substr($key, 0, 4)),
                ]);
            }

            foreach ($villages_json->villages as $key => $value) {
                DB::table('tbl_geography')->insert([
                    'id_geography' => intval($key),
                    'uuid' => (string) Str::uuid(),
                    'name_kh' => $value->name->km,
                    'name_en' => $value->name->latin,
                    'name_latin' => $value->name->latin,
                    'unit_kh' => $value->administrative_unit->km,
                    'unit_en' => $value->administrative_unit->en,
                    'unit_latin' => $value->administrative_unit->latin,
                    // 'geodata' => json_encode($value->geodata),
                    // 'iso3166_2' => null,
                    'id_parent' => intval(substr($key, 0, 6)),
                ]);
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_geography');
    }
};