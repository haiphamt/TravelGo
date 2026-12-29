<?php

namespace Database\Seeders;

use App\Models\Place;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class SubmissionDemoSeeder extends Seeder
{
    public function run(): void
    {
        $database = DB::connection();

        if (! app()->environment('local') || $database->getDriverName() !== 'mysql'
            || $database->selectOne('SELECT DATABASE() AS database_name')->database_name !== 'travelgo_demo') {
            throw new RuntimeException('SubmissionDemoSeeder requires APP_ENV=local and the MySQL database travelgo_demo.');
        }

        $catalog = $this->readCatalogFile('catalog.json');
        $facets = $this->readCatalogFile('osm-facets.json');
        $photos = array_column($this->readCatalogFile('osm-photo-sources.json')['images'], null, 'placeId');

        $accounts = DB::transaction(function () use ($catalog, $facets, $photos): array {
            foreach ($catalog['places'] as $place) {
                $id = $place['id'];
                $osm = str_starts_with($id, 'osm:');

                Place::query()->firstOrCreate([
                    'source' => $osm ? 'osm' : 'community-local',
                    'source_id' => $osm ? substr($id, 4) : $id,
                ], [
                    'public_id' => $id,
                    'name' => $place['name'],
                    'city' => $place['city'],
                    'category' => $place['category'],
                    'local' => $place['local'],
                    'area' => $place['area'] === 'Chưa cập nhật địa chỉ' ? null : $place['area'],
                    'source_district' => $facets['districts'][$id] ?? null,
                    'price' => $place['price'],
                    'hours' => $place['hours'],
                    'description' => $place['description'],
                    'lat' => $place['lat'],
                    'lng' => $place['lng'],
                    'image' => $place['image'],
                    'images' => $place['images'],
                    'products' => $place['products'],
                    'facets' => $facets['places'][$id] ?? $place['facets'] ?? null,
                    'mobile' => $place['mobile'] ?? null,
                    'photo_credit' => $place['photoCredit'],
                    'photo_source' => $place['photoSource'] ?? null,
                    'local_profile' => $place['localProfile'] ?? null,
                    'source_url' => $place['sourceUrl'],
                    'source_label' => $place['sourceLabel'],
                    'source_license' => $place['sourceLicense'],
                    'source_updated_at' => isset($place['sourceUpdatedAt']) ? Carbon::parse($place['sourceUpdatedAt'])->utc() : null,
                    'data_updated_at' => isset($place['updated']) ? Carbon::parse($place['updated'])->utc() : null,
                    'imported_at' => now('UTC'),
                    'source_metadata' => isset($photos[$id]) ? ['photo' => $photos[$id]] : null,
                    'reference_only' => $place['referenceOnly'],
                ]);
            }

            $this->call(CafeCoverSeeder::class);

            $newAccounts = [];
            foreach ([
                ['demo-traveler-a@example.invalid', 'TravelGo Demo – Khách 1', 'user'],
                ['demo-traveler-b@example.invalid', 'TravelGo Demo – Khách 2', 'user'],
                ['demo-admin@example.invalid', 'TravelGo Demo – Quản trị', 'admin'],
            ] as [$email, $name, $role]) {
                $password = Str::random(24);
                $account = User::unguarded(fn () => User::query()->firstOrCreate(
                    ['email' => $email],
                    ['name' => $name, 'password' => $password, 'role' => $role],
                ));

                if ($account->wasRecentlyCreated) {
                    $newAccounts[] = [$account->email, $role, $password];
                }
            }

            return $newAccounts;
        });

        $this->command?->info(sprintf('Catalog ready: %d input records plus the City Garden Cafe seed.', count($catalog['places'])));
        if ($accounts !== []) {
            $this->command?->table(['Email', 'Role', 'Local demo password (shown once)'], $accounts);
        } else {
            $this->command?->info('Demo accounts already exist. Their passwords and roles were preserved.');
        }
    }

    private function readCatalogFile(string $filename): array
    {
        return json_decode(
            file_get_contents(base_path('../frontend/public/data/'.$filename)),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
    }
}
