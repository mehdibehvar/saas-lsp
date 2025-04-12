<?php

namespace App\Console\Commands;

use App\Services\FetchEntitiesMapService;
use Database\Seeders\UsersSeeder;
use Faker\Factory;
use Faker\Generator;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\Console\Command\Command as CommandAlias;
use UnitEnum;

class FakeProtectedData extends Command
{
    const USER_PASSWORD = '123456qwert';

    protected $signature = 'fake:protected';

    protected $description = 'Replaces sensitive data with fake data.';
    private Generator $fakerFa;

    private array $tableUniqueColumns = [];

    private array $generatedUniqueData = [];

    private array $dataMapper = [];

    private array $currentTableProtectedColumns = [];

    private array $currentTableCastColumns = [];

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

    public function handle(): int
    {
        ini_set('max_execution_time', 2400);
        $this->fakerFa = Factory::create('fa_IR');

        $dangerousFields = $this->getDangerousFields();
        $entities = FetchEntitiesMapService::handle(['App']);

        foreach ($entities as $entity) {
            $this->processEntity($entity, $dangerousFields);
        }

        $this->call(command: 'db:seed', arguments: ['--class' => UsersSeeder::class]);

        return CommandAlias::SUCCESS;
    }

    private function processEntity(
        array $entity,
        array $dangerousFields
    ): void
    {
        $table = $entity['table_name'];
        $this->info("Checking table: $table");

        /** @var Model $model */
        $model = resolve($entity['namespace']);
        $this->currentTableProtectedColumns = $this->mergeProtectedAndDangerousFields(
            $model,
            $table,
            $dangerousFields
        );
        $this->currentTableCastColumns = $model->getCasts();

        if (! empty($this->currentTableProtectedColumns)) {
            $this->warn("Protected fields: ".implode(', ', $this->currentTableProtectedColumns));
            $this->processModelEntities($model, $table);
        }
    }

    private function processModelEntities(Model $model, string $table): void {
        $tableUniques = $this->getUniqueFields($table);
        $tableRule = $this->rulesForTableExclusions($table);
        $query = $model->select(array_merge(['id'], $this->currentTableProtectedColumns));

        if ($tableRule !== null){
            $query = $tableRule($query);
        }

        $query->chunkById(
            100,
            function ($models) use ($tableUniques, $table) {
                $this->generatedUniqueData = [];
                $this->fakeEntities($models, $table, $tableUniques);
                echo "-";
            }
        );
        $this->info('');
        $totalCount = DB::table($table)->count();
        $this->info("{$totalCount} records in the {$table} table were updated!");
    }

    private function fakeFieldData(
        string $table,
        array  $tableUniques,
        string $field,
        mixed $value
    ): mixed
    {
        if (0 === $value) {
            return 0;
        }

        if (null === $value) {
            return null;
        }

        if ('[]' === $value) {
            return '[]';
        }

        if (empty($value)) {
            return '';
        }

        if($value instanceof UnitEnum){
            return $value->value ?? null;
        }

        if (is_array($value)) {
            return $this->fakeArrayData($table, $tableUniques, $value);
        }

        return $this->generateFakeData($table, $tableUniques, $field, $value);
    }

    private function fakeArrayData(
        string $table,
        array  $tableUniques,
        array  $value
    ): array {
        foreach ($value as $subField => $subValue) {
            $value[$subField] = $this->fakeFieldData(
                table: $table,
                tableUniques: $tableUniques,
                field: $subField,
                value: $subValue
            );
        }

        return $value;
    }

    private function generateFakeData(
        string $table,
        array  $tableUniques,
        string $field,
        mixed $value
    ): mixed
    {
        $isUnique = in_array($field, $tableUniques);
        if (! $isUnique && isset($this->dataMapper[$value])) {
            return $this->dataMapper[$value];
        }

        $fakerMethod = $this->determineFakerMethod($field, $value);
        if (null === $fakerMethod) {
            return $this->fallbackFakeData($value);
        }

        if ($isUnique) {
            return $this->getUniqueData(
                table      : $table,
                field      : $field,
                value      : $value,
                fakerMethod: $fakerMethod
            );
        }

        if ($field === 'password' && $table === 'users') {
            return Hash::make(self::USER_PASSWORD);
        }

        return $fakerMethod === 'shuffleString'
            ? $this->fakerFa->$fakerMethod($value)
            : $this->fakerFa->$fakerMethod();
    }

    private function determineFakerMethod(string $field, $value): ?string
    {
        return $this->nameMapper[$field] ?? $this->inferFakerMethodFromField($field, $value);
    }

    private function inferFakerMethodFromField(string $field, mixed $value): ?string
    {
        $camel = Str::camel($field);
        $type = gettype($value);
        $camelType = Str::camel($type);

        return match (true) {
            $this->fakerHasMethod($field) => $field,
            $this->fakerHasMethod($camel) => $camel,
            $this->isUrl($field) => 'url',
            $this->isImage($field) => 'imageUrl',
            $this->isMobile($field) => 'mobileNumber',
            $this->isEmail($field) => 'email',
            $this->isName($field) => 'name',
            $this->isDateTime($field) => 'dateTime',
            $this->isToken($field) => 'shuffleString',
            $this->fakerHasMethod($type) => $type,
            default => $this->fakerHasMethod($camelType) ? $camelType : null
        };
    }

    private function fallbackFakeData(mixed $value): mixed
    {
        if (! is_numeric($value) && strtotime($value) !== false) {
            if (strtotime($value) > 0) {
                return $this->fakerFa->date('Y-m-d H:i:s');
            }

            return Carbon::parse($this->fakerFa->date())->toJalali();
        }

        return match (gettype($value)) {
            'string' => $this->fakerFa->text(24),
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
        } catch (\InvalidArgumentException) {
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
        if (! isset($this->tableUniqueColumns[$table])) {
            $this->tableUniqueColumns[$table] = $this->fetchUniqueFields($table);
        }

        return $this->tableUniqueColumns[$table];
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
        $i = 0;

        do {
            $newData = $fakerMethod === 'shuffleString'
                ? $this->fakerFa->$fakerMethod($value)
                : $this->fakerFa->$fakerMethod();
            if ($i > 3) {
                if (is_numeric($newData)) {
                    $newData .= random_int(100, 100000);
                } else {
                    $str = Str::random(3);
                    $newData = "$str{$newData}";
                }
            }
            ++$i;
        } while (
            $newData === $value
            || in_array($newData, ($this->generatedUniqueData[$field] ?? []))
            || DB::table($table)->where($field, '=', $newData)->exists()
        );

        $this->generatedUniqueData[$field][] = $newData;

        return $newData;
    }

    private function fakeEntities(
        Collection|array $models,
        string $table,
        array $tableUniques
    ): void
    {
        $needToUpdateData = [];
        foreach ($models as $entity) {
            $newData = $this->fakeEntity(
                $entity->getOriginal(),
                $table,
                $tableUniques,
            );
            if (empty($newData)) {
                return;
            }
            $needToUpdateData[] = $newData;
        }
        if (! empty($needToUpdateData)) {
            try {
                $this->bulkUpdate($needToUpdateData, $table);
            }catch (\Throwable $exception) {
                Log::error($exception->getMessage(), compact('exception'));
            }
        }
    }

    private function fakeEntity(
        array  $entity,
        string $table,
        array  $tableUniques,
    ): array
    {
        $newData = [];
        foreach ($entity as $field => $before) {

            if ('id' === $field) {
                $newData['id'] = $before;
                continue;
            }

            $newValue = $this->fakeFieldData(
                table       : $table,
                tableUniques: $tableUniques,
                field       : $field,
                value       : $before
            );

            $newData[$field] = $this->normalizeValue($newValue, $field);

            if ($this->isShortString($before)) {
                $this->dataMapper[$before] = $newData[$field];
            }
        }

        return $newData;
    }

    private function bulkUpdate(
        array  $newData,
        string $tableName,
    ): void {
        $ids = implode(',', array_column($newData, 'id'));

        $cases = [];
        foreach ($newData as $row) {
            foreach ($this->currentTableProtectedColumns as $field) {
                $value = $row[$field] ?? null;

                if (null !== $value) {
                    $cases[$field][] = "WHEN id = {$row['id']} THEN '{$value}'";
                    continue;
                }

                $cases[$field][] = "WHEN id = {$row['id']} THEN null";
            }
        }

        if (empty($cases)) {
            return;
        }

        $caseQueries = [];
        foreach ($cases as $field => $cases) {
            $casesStr = implode(' ', $cases);
            $caseQueries[] = "{$field} = CASE {$casesStr} END";
        }

        $query = "UPDATE {$tableName} SET %cases% WHERE id IN ({$ids})";
        $query = str_replace('%cases%', implode(',', $caseQueries), $query);
        DB::statement($query);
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

    private function normalizeValue(mixed $value, string $field): mixed
    {
        if (
            is_array($value)
            || (
                isset($this->currentTableCastColumns[$field])
                && in_array($this->currentTableCastColumns[$field], ['array', 'object'])
            )
        ) {
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        if ($value instanceof \DateTime) {
            return $value->format('Y-m-d H:i:s');
        }

        if (is_numeric($value) && ! is_valid_mobile($value)) {
            return (int) $value;
        }

        return $value;
    }

    /**
     * Returns exclusion rules for a given database table.
     *
     * This method provides custom query filters for specific tables. Developers can extend it
     * by adding new table names and their corresponding filters to the `$rules` array.
     *
     * @param string $table The name of the database table.
     * @return callable|null
     *
     * @author Mohammadrasoul ashgari
     */
    private function rulesForTableExclusions(string $table): ?callable
    {
        $rules = [
            'users' => function ($query) {
                return $query->whereNotIn('email', collect(config('default_users'))->pluck('email')->toArray());
            },
        ];

        return $rules[$table] ?? null;
    }
}
