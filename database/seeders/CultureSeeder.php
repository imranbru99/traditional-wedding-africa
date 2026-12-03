<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Three weddings, one couple'],
            [
                'title' => 'Three weddings, one couple',
                'happened_on' => 'Custom, law, and church',
                'place' => 'Many African cities',
                'summary' => 'A couple may keep a family rite, a civil signing, and a church service on different days.',
                'practice' => 'Write the day you were invited to. Do not collapse them.',
                'source' => 'Wedding custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Lost-wax bronze'],
            [
                'title' => 'Lost-wax bronze',
                'happened_on' => 'Benin and others',
                'place' => 'Nigeria and the wider region',
                'summary' => 'The Benin bronzes are a court art with a known history of looting in 1897.',
                'practice' => 'Say where the object is now. Do not sell a replica as a returned original.',
                'source' => 'Museum history',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A healer is not a search result'],
            [
                'title' => 'A healer is not a search result',
                'happened_on' => 'Heritage only',
                'place' => 'Many peoples',
                'summary' => 'Herbal knowledge sits with a practitioner and a community. This app does not extract it.',
                'practice' => 'No plant, no dose, no preparation.',
                'source' => 'Cultural note, not medical advice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Name the dance'],
            [
                'title' => 'Name the dance',
                'happened_on' => 'A specific step',
                'place' => 'One people at a time',
                'summary' => 'Adowa is Akan. Indlamu is Zulu. Sabar is Wolof. The app refuses a single African dance.',
                'practice' => 'One card, one people.',
                'source' => 'Dance custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A praise name'],
            [
                'title' => 'A praise name',
                'happened_on' => 'Spoken, not always written',
                'place' => 'Griots and family elders',
                'summary' => 'Some lineages are recited by a griot. Writing them down can be a loss.',
                'practice' => 'Record only what the family asks you to keep.',
                'source' => 'Family record',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Timkat'],
            [
                'title' => 'Timkat',
                'happened_on' => '19 January',
                'place' => 'Ethiopia',
                'summary' => 'Ethiopian Orthodox Epiphany. 2026 is not a Gregorian leap year, so the usual date is 19 January. Tabots are carried to water.',
                'practice' => 'Name the church. This is not a festival of West Africa.',
                'source' => 'Ethiopian calendar custom',
            ]
        );
    }
}
