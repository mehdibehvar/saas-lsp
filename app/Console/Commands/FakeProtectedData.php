<?php

namespace App\Console\Commands;

use App\Core\Platform\EntitiesMap\Services\FetchEntitiesMapService;
use Database\Seeders\UsersSeeder;
use Faker\Factory;
use Faker\Generator;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\Console\Command\Command as CommandAlias;

class FakeProtectedData extends Command
{
    protected $signature = 'fake:protected';

    protected $description = 'Command description';

    private Generator $fakerFa;

    private array $tableUniques = [];

    private array $nameMapper = [
        'full_name'    => 'name',
        'fullname'     => 'name',
        'real_name'    => 'name',
        'realname'     => 'name',
        'display_name' => 'name',
        'displayname'  => 'name',
        'username'     => 'userName',
        'caption'      => 'realText',
        'content'      => 'realText',
        'description'  => 'realText',
        'text'         => 'realText',
        'message'      => 'realText',
        'msg'          => 'realText',
        'txt'          => 'realText',
        'mobile'       => 'mobileNumber',
        'password'     => 'shuffleString',
        'token'        => 'shuffleString',
        'pass'         => 'shuffleString',
        'resume'       => 'jobTitle',
        'job'          => 'jobTitle',
        'avatar_url'   => 'imageUrl',
        'banner_url'   => 'imageUrl',
        'img_url'      => 'imageUrl',
        'pic_url'      => 'imageUrl',
        'picture_url'  => 'imageUrl',
        'avatar_uri'   => 'imageUrl',
        'banner_uri'   => 'imageUrl',
        'img_uri'      => 'imageUrl',
        'pic_uri'      => 'imageUrl',
        'picture_uri'  => 'imageUrl',
    ];

    private array $dataMapper = [];

    public function handle()
    {
        $this->fakerFa = Factory::create('fa_IR');
        $dangerousFields = $this->getDangerousFields();
        $this->processEntities($dangerousFields);
        $this->call('db:seed', ['--class' => UsersSeeder::class]);

        return CommandAlias::SUCCESS;
    }

    private function processEntities(array $dangerousFields)
    {
        $entities = FetchEntitiesMapService::handle(['App']);
        foreach ($entities as $entity) {
            $this->processEntity($entity, $dangerousFields);
        }
    }

    private function processEntity(array $entity, array $dangerousFields)
    {
        $table = $entity['table_name'];
        $this->info("Checking table: $table");

        $model = resolve($entity['namespace']);
        $protectedFields = $this->mergeProtectedAndDangerousFields($model, $table, $dangerousFields);

        if (! empty($protectedFields)) {
            $this->warn("Protected fields: ".implode(', ', $protectedFields));
            $this->processModels($model, $table, $protectedFields);
        }
    }

    private function processModels($model, string $table, array $protectedFields)
    {
        $tableUniques = $this->getUniqueFields($table);
        $model->chunkById(
            100,
            function ($models) use ($tableUniques, $table, $protectedFields) {
                foreach ($models as $data) {
                    try {
                        $this->processModelFields($data, $table, $tableUniques, $protectedFields);
                        $data->save();
                       echo '-';
                    } catch (\Throwable $exception) {
                        Log::error($exception->getMessage(), compact('exception'));

                        continue;
                    }
                }
                $this->info('');
            }
        );
    }

    private function processModelFields($data, string $table, array $tableUniques, array $protectedFields)
    {
        foreach ($protectedFields as $field) {
            $before = $data->$field;
            $data->$field = $this->fakeFieldData($table, $tableUniques, $field, $before);
            if ($this->isShortString($before)) {
                $this->dataMapper[$before] = $data->$field;
            }
        }
    }

    private function fakeFieldData(string $table, array $tableUniques, string $field, $value)
    {
        if (is_null($value)) {
            return null;
        }

        if (is_array($value)) {
            return $this->fakeArrayData($table, $tableUniques, $field, $value);
        }

        return $this->generateFakeData($table, $tableUniques, $field, $value);
    }

    private function fakeArrayData(string $table, array $tableUniques, string $field, array $value)
    {
        foreach ($value as $subField => $subValue) {
            $value[$subField] = $this->fakeFieldData($table, $tableUniques, $subField, $subValue);
        }

        return $value;
    }

    private function generateFakeData(string $table, array $tableUniques, string $field, $value)
    {
        $isUnique = in_array($field, $tableUniques);
        if (! $isUnique && isset($this->dataMapper[$value])) {
            return $this->dataMapper[$value];
        }

        $fakerMethod = $this->determineFakerMethod($field, $value);
        if ($fakerMethod) {
            return $isUnique
                ? $this->getUniqueData($table, $field, $value, $fakerMethod)
                : $this->fakerFa->$fakerMethod();
        }

        return $this->fallbackFakeData($value);
    }

    private function determineFakerMethod(string $field, $value): ?string
    {
        return $this->nameMapper[$field] ?? $this->inferFakerMethodFromField($field, $value);
    }

    private function inferFakerMethodFromField(string $field, $value): ?string
    {
        $camel = Str::camel($field);
        $type = gettype($value);
        $camelType = Str::camel($type);

        return match (true) {
            $this->fakerHasMethod($field) => $field,
            $this->fakerHasMethod($camel) => $camel,
            $this->isUrl($field) => 'url',
            $this->isImage($field) => 'imageUrl',
            $this->isMobile($field) => 'phoneNumber',
            $this->isEmail($field) => 'email',
            $this->isName($field) => 'name',
            $this->isDateTime($field) => 'dateTime',
            $this->isToken($field) => 'shuffleString',
            $this->fakerHasMethod($type) => $type,
            default => $this->fakerHasMethod($camelType) ? $camelType : null
        };
    }

    private function fallbackFakeData(mixed $value)
    {
        if (! is_numeric($value) && strtotime($value) !== false) {
            if (strtotime($value) > 0) {
                return $this->fakerFa->date('Y-m-d H:i:s');
            }

            return Carbon::parse($this->fakerFa->date())->toJalali();
        }

        return match (gettype($value)) {
            'string' => $this->fakerFa->text(),
            default => $this->fakerFa->shuffleString((string) $value),
        };
    }

    private function mapFieldsByTable(array $data): array
    {
        $fields = [];
        foreach ($data as $value) {
            if (! $this->isIdOrUrlField($value->COLUMN_NAME)) {
                $fields[$value->TABLE_NAME][] = $value->COLUMN_NAME;
            }
        }

        return $fields;
    }

    private function mergeProtectedAndDangerousFields(
        Model  $model,
        string $table,
        array  $dangerousFields
    ): array {
        return array_unique(
            array_merge(
                $model->protectedFields ?? [],
                $dangerousFields[$table] ?? []
            )
        );
    }

    private function fetchUniqueFields(string $table): array
    {
        $constraints = DB::select($this->getUniqueFieldsQuery($table));

        return array_map(
            fn ($value) => $value->COLUMN_NAME,
            array_filter(
                $constraints,
                fn ($value) => str_contains($value->CONSTRAINT_NAME, 'unique')
            )
        );
    }

    private function fakerHasMethod(string $methodName): bool
    {
        if (method_exists($this->fakerFa, $methodName)) {
            return true;
        }

        try {
            $this->fakerFa->getFormatter($methodName);
        } catch (\InvalidArgumentException $exception) {
            return false;
        }

        return true;
    }

    private function getDangerousFields(): array
    {
        $data = DB::select($this->getDangerousFieldsQuery());

        return $this->mapFieldsByTable($data);
    }

    private function getUniqueFields(string $table): array
    {
        if (! isset($this->tableUniques[$table])) {
            $this->tableUniques[$table] = $this->fetchUniqueFields($table);
        }

        return $this->tableUniques[$table];
    }

    private function getDangerousFieldsQuery(): string
    {
        return "
            SELECT
                COLUMN_NAME,
                `TABLE_NAME`
            FROM
                information_schema.COLUMNS
            WHERE
                (
                    COLUMN_NAME LIKE '%mobile%'
                    OR
                    COLUMN_NAME LIKE '%phone%'
                    OR
                    COLUMN_NAME LIKE '%mail%'
                    OR
                    COLUMN_NAME LIKE '%password%'
                    OR
                    COLUMN_NAME LIKE '%token%'
                    OR
                    COLUMN_NAME LIKE '%address%'
            )
            AND `COLUMNS`.`TABLE_SCHEMA` = '{$this->getTableSchema()}';
        ";
    }

    private function getUniqueFieldsQuery(string $table): string
    {
        return "
            SELECT
                COLUMN_NAME,
                CONSTRAINT_NAME
            FROM
                information_schema.KEY_COLUMN_USAGE
            WHERE
                TABLE_NAME = '{$table}'
            AND
                CONSTRAINT_SCHEMA = '{$this->getTableSchema()}';
        ";
    }

    private function getTableSchema(): mixed
    {
        return config('database.connections.'.config('database.default').'.database');
    }

    private function getUniqueData(
        string $table,
        string $field,
        mixed $value,
        string $fakerMethod
    ): mixed {
        do {
            if ($fakerMethod === 'shuffleString') {
                $newData = Str::random();
                continue;
            }
            $newData = $this->fakerFa->$fakerMethod();
        } while ($newData === $value || DB::table($table)->where($field, $newData)->exists());

        return $newData;
    }

    private function isIdOrUrlField(string $fieldName): bool
    {
        return str_contains($fieldName, '_id')
            || str_contains($fieldName, '_url');
    }

    private function isShortString(mixed $value): bool
    {
        return ! is_bool($value)
            && ! is_array($value)
            && ! is_object($value)
            && $value !== null
            && strlen($value) < 400;
    }

    private function isUrl(string $fieldName): bool
    {
        return str_contains($fieldName, '_url')
            || str_contains($fieldName, '_uri');
    }

    private function isImage(string $fieldName): bool
    {
        return str_contains($fieldName, '_img')
            || str_contains($fieldName, 'img_')
            || str_contains($fieldName, 'image')
            || str_contains($fieldName, 'poster_')
            || str_contains($fieldName, 'avatar')
            || str_contains($fieldName, 'banner');
    }

    private function isEmail(string $fieldName): bool
    {
        return $fieldName === 'email'
            || str_contains($fieldName, '_email')
            || str_contains($fieldName, 'email_')
            || str_contains($fieldName, '_mail')
            || str_contains($fieldName, 'mail_');
    }

    private function isToken(string $fieldName): bool
    {
        return str_contains($fieldName, 'token')
            || str_contains($fieldName, 'password')
            || str_contains($fieldName, 'pass');
    }

    private function isDateTime(string $fieldName): bool
    {
        return str_contains($fieldName, 'date');
    }

    private function isMobile(string $fieldName): bool
    {
        return $fieldName === 'mobile'
            || str_contains($fieldName, '_mobile')
            || str_contains($fieldName, 'mobile_')
            || str_contains($fieldName, 'phone');
    }

    private function isName(string $fieldName): bool
    {
        return (
            $fieldName === 'name'
            || str_contains($fieldName, '_name')
            || str_contains($fieldName, 'name_')
        ) && !str_contains($fieldName, 'user');
    }
}
