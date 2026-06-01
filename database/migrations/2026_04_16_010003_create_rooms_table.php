<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Unified amenities & services table
        // type = 'amenity' | 'service'
        // price = 0 means included (amenity only), >0 means chargeable
        // category used for grouping; amenities use category = 'amenity' or 'extras'
        Schema::create('amenities_and_services', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['amenity', 'service'])->default('service');
            $table->string('name');
            $table->string('category')->default('other'); // amenity | room_service | laundry | extras | transportation | other
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->default(0); // 0 = included (amenity), >0 = chargeable
            $table->string('unit')->default('per item');
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->unsignedBigInteger('created_by_user_id')->nullable(); // decoupled — no FK
            $table->timestamps();
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_number')->unique();
            $table->string('room_type');
            $table->decimal('rate_per_night', 10, 2);
            $table->json('price_history')->nullable();
            $table->integer('capacity');
            $table->enum('status', ['available', 'occupied', 'maintenance', 'blocked'])->default('available');
            $table->text('block_reason')->nullable();
            $table->date('blocked_from')->nullable();
            $table->date('blocked_until')->nullable();
            $table->boolean('auto_unblock')->default(false);
            $table->text('description')->nullable();
            $table->string('floor')->nullable();
            $table->string('image')->nullable();
            $table->json('amenity_ids')->nullable(); // IDs from amenities_and_services where type = 'amenity'
            $table->unsignedBigInteger('created_by_user_id')->nullable(); // decoupled — no FK
            $table->timestamps();
        });

        DB::table('amenities_and_services')->insert([
            // ── Amenities (included, price = 0) ──────────────────────────────
            ['type' => 'amenity', 'name' => 'WiFi',              'category' => 'amenity', 'description' => null, 'price' => 0,   'unit' => 'included',  'icon' => 'fa-wifi',          'is_active' => true, 'sort_order' => 1,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'amenity', 'name' => 'Air Conditioning',  'category' => 'amenity', 'description' => null, 'price' => 0,   'unit' => 'included',  'icon' => 'fa-snowflake',     'is_active' => true, 'sort_order' => 2,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'amenity', 'name' => 'Flat-screen TV',    'category' => 'amenity', 'description' => null, 'price' => 0,   'unit' => 'included',  'icon' => 'fa-tv',            'is_active' => true, 'sort_order' => 3,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'amenity', 'name' => 'Hot Shower',        'category' => 'amenity', 'description' => null, 'price' => 0,   'unit' => 'included',  'icon' => 'fa-shower',        'is_active' => true, 'sort_order' => 4,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'amenity', 'name' => 'Mini Refrigerator', 'category' => 'amenity', 'description' => null, 'price' => 0,   'unit' => 'included',  'icon' => 'fa-cube',          'is_active' => true, 'sort_order' => 5,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'amenity', 'name' => 'Safe Box',          'category' => 'amenity', 'description' => null, 'price' => 0,   'unit' => 'included',  'icon' => 'fa-lock',          'is_active' => true, 'sort_order' => 6,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'amenity', 'name' => 'Hair Dryer',        'category' => 'amenity', 'description' => null, 'price' => 0,   'unit' => 'included',  'icon' => 'fa-wind',          'is_active' => true, 'sort_order' => 7,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'amenity', 'name' => 'Balcony',           'category' => 'amenity', 'description' => null, 'price' => 0,   'unit' => 'included',  'icon' => 'fa-door-open',     'is_active' => true, 'sort_order' => 8,  'created_at' => now(), 'updated_at' => now()],
            // ── Chargeable extras ─────────────────────────────────────────────
            ['type' => 'amenity', 'name' => 'Extra Bed',         'category' => 'extras',  'description' => null, 'price' => 500, 'unit' => 'per night', 'icon' => 'fa-bed',           'is_active' => true, 'sort_order' => 9,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'amenity', 'name' => 'Extra Pillow',      'category' => 'extras',  'description' => null, 'price' => 30,  'unit' => 'per piece', 'icon' => 'fa-moon',          'is_active' => true, 'sort_order' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'amenity', 'name' => 'Extra Blanket',     'category' => 'extras',  'description' => null, 'price' => 50,  'unit' => 'per piece', 'icon' => 'fa-cloud',         'is_active' => true, 'sort_order' => 11, 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'amenity', 'name' => 'Extra Towels',      'category' => 'extras',  'description' => null, 'price' => 50,  'unit' => 'per set',   'icon' => 'fa-bath',          'is_active' => true, 'sort_order' => 12, 'created_at' => now(), 'updated_at' => now()],
            // ── Services (orderable) ──────────────────────────────────────────
            ['type' => 'service', 'name' => 'Room Service - Breakfast', 'category' => 'room_service',  'description' => 'Continental breakfast delivered to your room', 'price' => 250.00,  'unit' => 'per person', 'icon' => 'fa-coffee',         'is_active' => true, 'sort_order' => 1,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'service', 'name' => 'Room Service - Lunch',     'category' => 'room_service',  'description' => 'Lunch menu delivered to your room',           'price' => 350.00,  'unit' => 'per person', 'icon' => 'fa-utensils',       'is_active' => true, 'sort_order' => 2,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'service', 'name' => 'Room Service - Dinner',    'category' => 'room_service',  'description' => 'Dinner menu delivered to your room',          'price' => 400.00,  'unit' => 'per person', 'icon' => 'fa-utensils',       'is_active' => true, 'sort_order' => 3,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'service', 'name' => 'Laundry Service',          'category' => 'laundry',       'description' => 'Wash, dry, and fold service',                 'price' => 150.00,  'unit' => 'per kg',     'icon' => 'fa-tshirt',         'is_active' => true, 'sort_order' => 4,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'service', 'name' => 'Dry Cleaning',             'category' => 'laundry',       'description' => 'Professional dry cleaning service',           'price' => 200.00,  'unit' => 'per item',   'icon' => 'fa-tshirt',         'is_active' => true, 'sort_order' => 5,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'service', 'name' => 'Airport Transfer',         'category' => 'transportation','description' => 'One-way airport transfer service',            'price' => 800.00,  'unit' => 'per trip',   'icon' => 'fa-car',            'is_active' => true, 'sort_order' => 6,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'service', 'name' => 'City Tour',                'category' => 'transportation','description' => 'Half-day city tour with driver',              'price' => 1500.00, 'unit' => 'per tour',   'icon' => 'fa-map-marked-alt', 'is_active' => true, 'sort_order' => 7,  'created_at' => now(), 'updated_at' => now()],
            ['type' => 'service', 'name' => 'Late Checkout',            'category' => 'extras',        'description' => 'Extend checkout time until 6 PM',             'price' => 300.00,  'unit' => 'per booking','icon' => 'fa-clock',          'is_active' => true, 'sort_order' => 8,  'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('amenities_and_services');
    }
};
