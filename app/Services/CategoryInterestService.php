<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CategoryInterestService
{
    public static function recordFilterInterest(?User $user, ?string $categorySlug): void
    {
        if (!$user || $user->role !== 'peserta' || empty($categorySlug)) {
            return;
        }

        if (!Schema::hasTable('user_interests') || !Schema::hasTable('categories')) {
            return;
        }

        $categoryId = Category::where('slug', $categorySlug)->value('id');
        if (!$categoryId) {
            return;
        }

        DB::table('user_interests')->insertOrIgnore([
            'user_id' => $user->id,
            'category_id' => $categoryId,
        ]);
    }

    public static function recordEventRegistrationInterest(?User $user, Event $event): void
    {
        if (!$user || $user->role !== 'peserta') {
            return;
        }

        if (!Schema::hasTable('user_interests') || !Schema::hasTable('event_categories')) {
            return;
        }

        $categoryIds = DB::table('event_categories')
            ->where('event_id', $event->id)
            ->pluck('category_id');

        if ($categoryIds->isEmpty()) {
            return;
        }

        $rows = $categoryIds->map(fn ($categoryId) => [
            'user_id' => $user->id,
            'category_id' => (int) $categoryId,
        ])->all();

        DB::table('user_interests')->insertOrIgnore($rows);
    }

    public static function getTrendingCategories(int $limit = 4): Collection
    {
        if (!Schema::hasTable('categories')) {
            return collect();
        }

        $interestCounts = Schema::hasTable('user_interests')
            ? DB::table('user_interests')
                ->select('category_id', DB::raw('COUNT(*) as total'))
                ->groupBy('category_id')
                ->pluck('total', 'category_id')
            : collect();

        $registrationCounts = (Schema::hasTable('event_categories') && Schema::hasTable('registrations'))
            ? DB::table('event_categories as ec')
                ->join('registrations as r', 'r.event_id', '=', 'ec.event_id')
                ->whereIn('r.status', ['terdaftar', 'hadir'])
                ->select('ec.category_id', DB::raw('COUNT(r.id) as total'))
                ->groupBy('ec.category_id')
                ->pluck('total', 'ec.category_id')
            : collect();

        return Category::orderBy('id')->get()->map(function (Category $category) use ($interestCounts, $registrationCounts) {
            $interest = (int) ($interestCounts->get($category->id) ?? 0);
            $registrations = (int) ($registrationCounts->get($category->id) ?? 0);

            return (object) [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'interest_count' => $interest,
                'registration_count' => $registrations,
                'hype_score' => $interest + $registrations,
            ];
        })->sort(function ($a, $b) {
            return [$b->hype_score, $b->registration_count, $b->interest_count, $a->name]
                <=> [$a->hype_score, $a->registration_count, $a->interest_count, $b->name];
        })->take($limit)->values();
    }
}
