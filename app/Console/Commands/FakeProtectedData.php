<?php

namespace App\Console\Commands;

use App\Core\Platform\EntitiesMap\Services\FetchEntitiesMapService;
use Database\Seeders\UsersSeeder;
use Faker\Generator;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FakeProtectedData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fake:protected';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    private Generator $fakerFa;

    private $tableUniques = [];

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

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->fakerFa = \Faker\Factory::create('fa_IR');

        $dangrousFields = $this->getDangerousFields();
        $checked        = $this->checkEntities($dangrousFields);

        $this->call('db:seed', ['--class' => UsersSeeder::class]);

        return Command::SUCCESS;
    }

    private function getDangerousFields(): array
    {
        $data = DB::select("
            select
                COLUMN_NAME,
                `TABLE_NAME`
            from
                information_schema.COLUMNS
            where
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
                    OR
                    COLUMN_NAME LIKE '%token%'
                )
                AND `COLUMNS`.`TABLE_SCHEMA` = '" . config('database.connections.' . config('database.default') . '.database') . "';
        ");

        $fields = [];
        foreach ($data as $value) {
            if (
                !str_contains($value->COLUMN_NAME, "_id")
                && !str_contains($value->COLUMN_NAME, "_url")
            ) {
                $fields[$value->TABLE_NAME][] = $value->COLUMN_NAME;
            }
        }

        return $fields;
    }

    private function checkEntities(array $dangrousFields): array
    {
        $entities = FetchEntitiesMapService::handle(['App']);
        $protected  = [];

        foreach ($entities as $entity) {
            $table = $entity['table_name'];

            $this->info('try to check ' . $table);

            $model = resolve($entity['namespace']);

            $protectedField = [];
            if (isset($model->protectedFields) && !empty($model->protectedFields)) {
                $protectedField = $model->protectedFields;
            }

            $dangerousField = [];
            if (isset($dangrousFields[$table]) && !empty($dangrousFields[$table])) {
                $dangerousField = $dangrousFields[$table];
            }

            $protected[$table] = array_merge($protectedField, $dangerousField);

            if (!empty($protected[$table])) {
                $this->warn(' --- protected fiedls: ' . implode(', ', $protected[$table]));

                $tableUniques = $this->getUniqueFields($table);

                $model->chunkById(100, function ($models) use ($tableUniques, $table, $protected) {
                    echo '-';
                    foreach ($models as $data) {
                        foreach ($protected[$table] as $pfield) {
                            $before = $data->$pfield;
                            $data->$pfield = $this->fakeIt(
                                $table,
                                $tableUniques,
                                $pfield,
                                $before
                            );

                            if(
                                !is_bool($before)
                                && !is_array($before)
                                && !is_object($before)
                                && $before !== null
                                && strlen($before) < 400
                            ){
                                $this->dataMapper[$before] = $data->$pfield;
                            }
                        }

                        $data->save();
                    }
                });
            }
        }

        return $protected;
    }

    private function getUniqueFields(string $table): array
    {
        if (isset($this->tableUniques[$table])) {
            return $this->tableUniques[$table];
        }

        $constraints = DB::select("
                    select
                        COLUMN_NAME,
                        CONSTRAINT_NAME,
                        REFERENCED_COLUMN_NAME,
                        REFERENCED_TABLE_NAME
                    from
                        information_schema.KEY_COLUMN_USAGE
                    where
                        TABLE_NAME = '" . $table . "'
                        AND `KEY_COLUMN_USAGE`.`CONSTRAINT_SCHEMA` = '" . config('database.connections.' . config('database.default') . '.database') . "';
                ");

        $uniques = [];
        foreach ($constraints as $value) {
            if (str_contains($value->CONSTRAINT_NAME, "unique")) {
                $uniques[] = $value->COLUMN_NAME;
            }
        }

        $this->tableUniques[$table] = $uniques;

        return $uniques;
    }

    private function fakeIt(string $table, array $tableUniques, mixed $pfield, mixed $value): mixed
    {
        if (is_null($value)) {
            return null;
        }

        if (is_array($value)) {
            foreach ($value as $secondField => $secondValue) {
                $value[$secondField] = $this->fakeIt(
                    $table,
                    $tableUniques,
                    $secondField,
                    $secondValue
                );
            }

            return $value;
        }

        $isUnique = in_array($pfield, $tableUniques);
        if(
            !$isUnique
            && isset($this->dataMapper[$value])
        ) {
            return $this->dataMapper[$value];
        }

        if (isset($this->nameMapper[$pfield])) {
            $fakerMethod = $this->nameMapper[$pfield];
        } else {
            $camel       = Str::camel($pfield);
            $type        = gettype($value);
            $camelType   = Str::camel($type);
            $fakerMethod = match (true) {
                $this->fakerHasMethod($this->fakerFa, $pfield) => $pfield,
                $this->fakerHasMethod($this->fakerFa, $camel) => $camel,
                $this->isImage($pfield) => 'imageUrl',
                $this->isUrl($pfield) => 'url',
                $this->isMobile($pfield) => 'phoneNumber',
                $this->isEmail($pfield) => 'email',
                $this->isName($pfield) => 'name',
                $this->isToken($pfield) => 'shuffleString',
                $this->isDateTime($pfield) => 'dateTime',
                $this->fakerHasMethod($this->fakerFa, $type) => $type,
                $this->fakerHasMethod($this->fakerFa, $camelType) => $camelType,
                default => null
            };
        }

        if (!is_null($fakerMethod)) {
            if ($isUnique) {
                return $this->getUnique(
                    $table,
                    $pfield,
                    (string) $value,
                    $fakerMethod
                );
            }

            if ($fakerMethod == 'shuffleString') {
                return $this->fakerFa->shuffleString((string) $value);
            }
            
            return $this->fakerFa->$fakerMethod();
        }

        return match ($type) {
            "datetime" => $this->fakerFa->date('Y-m-d H:i:s'),
            "time" => $this->fakerFa->time(),
            "date" => $this->fakerFa->date(),
            "tinyint" => $this->fakerFa->numberBetween(0, 1),
            "text" => $this->fakerFa->text(),
            default => $this->fakerFa->shuffleString((string) $value),
        };
    }

    private function fakerHasMethod($faker, string $name): bool
    {
        try {
            $faker->$name();
        } catch (\Exception $e) {
            return false;
        }

        return true;
    }

    private function getUnique(string $table, string $fieldName, string $currentValue, string $fakerMethod): mixed
    {
        $dup      = true;
        $fakeData = null;
        $maxTry   = 10;
        $tryCnt   = 0;

        while ($dup) {
            $fakeData = $this->fakerFa->unique()->$fakerMethod();
            $dup      = DB::table($table)->where($fieldName, $fakeData)->exists();
            $tryCnt++;

            if ($tryCnt >= $maxTry) {
                $dup      = false;
                $fakeData = $this->fakerFa->unique()->shuffleString($currentValue);
            }
        }

        return $fakeData;
    }

    private function isUrl(string $fieldName): bool
    {
        return str_contains($fieldName, '_url') || str_contains($fieldName, '_uri');
    }

    private function isImage(string $fieldName): bool
    {
        return (
            str_contains($fieldName, '_img')
            || str_contains($fieldName, 'img_')
            || str_contains($fieldName, 'image')
            || str_contains($fieldName, 'banner')
            || str_contains($fieldName, 'avatar')
            || str_contains($fieldName, 'poster_')
        );
    }

    private function isMobile(string $fieldName): bool
    {
        return (
            str_contains($fieldName, '_mobile')
            || str_contains($fieldName, 'mobile_')
            || str_contains($fieldName, 'phone')
        );
    }

    private function isEmail(string $fieldName): bool
    {
        return (
            str_contains($fieldName, '_email')
            || str_contains($fieldName, 'email_')
            || str_contains($fieldName, '_mail')
            || str_contains($fieldName, 'mail_')
        );
    }

    private function isName(string $fieldName): bool
    {
        return (
            str_contains($fieldName, '_name')
            || str_contains($fieldName, 'name_')
        ) && !str_contains($fieldName, 'user');
    }

    private function isToken(string $fieldName): bool
    {
        return (
            str_contains($fieldName, 'token')
            || str_contains($fieldName, 'password')
            || str_contains($fieldName, 'pass')
        );
    }

    private function isDateTime(string $fieldName): bool
    {
        return str_contains($fieldName, 'date');
    }
}
