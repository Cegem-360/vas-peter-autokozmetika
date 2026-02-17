<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Szerepkörök létrehozása
        Role::firstOrCreate(['name' => 'super_admin']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'editor']);

        // Meglévő admin felhasználó super_admin szerepkör hozzárendelése
        $admin = User::where('email', 'admin@vasautokozmetika.hu')->first();
        if ($admin && !$admin->hasRole('super_admin')) {
            $admin->assignRole('super_admin');
        }

        // Oldalak seedelése a jelenlegi SEO értékekkel
        Page::firstOrCreate(
            ['slug' => 'fooldal'],
            [
                'title' => 'Főoldal',
                'meta_title' => 'Vas Péter Prémium Autókozmetika — 30 év szakértelem, prémium minőség',
                'meta_description' => 'Vas Péter Prémium Autókozmetika — 30 év szakértelem, kizárólag prémium minőség. Kerámia bevonat, fényezéskorrekció, belső kozmetika Budapesten.',
            ]
        );

        Page::firstOrCreate(
            ['slug' => 'munkaink'],
            [
                'title' => 'Munkáink',
                'meta_title' => 'Munkáink — Vas Péter Prémium Autókozmetika',
                'meta_description' => 'Vas Péter Prémium Autókozmetika referenciái — kerámia bevonat, fényezéskorrekció és prémium autókozmetikai munkáink galériája.',
            ]
        );

        // Beállítások alap sor létrehozása
        Setting::firstOrCreate(['id' => 1]);
    }
}
