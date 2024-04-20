<?php

namespace App\Modules\LMS\Console;

use App\Core\Brand\Entities\Brand;
use App\Core\Brand\Entities\BrandSupervisor;
use App\Core\Brand\Enums\BrandSupervisorType;
use App\Core\General\Utilities\Lang;
use App\Core\Location\Entities\City;
use App\Core\User\Entities\User;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use Symfony\Component\Console\Input\InputArgument;

class ImportAPA extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $name = 'import:apa-users {path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');

        $reader    = new Csv();
        $sheet     = $reader->load($this->argument('path'));
        $sheetData = $sheet->getActiveSheet()->toArray();
        if (!empty($sheetData)) {
            $keys       = array_values(array_filter($sheetData[0]));
            $keyByNames = array_flip($keys);
            unset($sheetData[0]);

            $bar = $this->output->createProgressBar(count($sheetData));
            $bar->start();

            $mainBrand = Brand::query()
                ->firstOrCreate(
                    ['name_fa' => 'وزارت آموزش و پرورش'],
                    [
                        'slug'    => 'apa',
                        'name_fa' => 'وزارت آموزش و پرورش',
                        'name_en' => '  apa ',
                        'order'   => 1,
                    ]
                );

            $users  = new Collection([]);
            $brands = new Collection([]);
            foreach ($sheetData as $i => $data) {
                if (empty(array_filter($data))) {
                    continue;
                }
                
                $city = City::query()
                    ->find(trim($data[$keyByNames['city_id']]) ?? 0);

                if (is_null($city)) {
                    $city = City::query()
                        ->firstOrCreate(
                            ['name' => trim($data[$keyByNames['شهر']])],
                            [
                                'province_id' => 4,
                                'name'        => trim($data[$keyByNames['شهر']]),
                            ]
                        );
                }

                $scooleCode = Lang::toEnglish(trim($data[$keyByNames['کد مدرسه']]));
                $brand      = $brands->get($scooleCode);

                if (!$brand) {
                    $brand = Brand::query()
                        ->firstOrCreate(
                            ['unique_code' => $scooleCode],
                            [
                                'parent_id'   => $mainBrand->id,
                                'city_id'     => $city->id,
                                'slug'        => 'apa-' . $scooleCode,
                                'name_fa'     => trim($data[$keyByNames['نام مدرسه']]),
                                'name_en'     => '  apa - ' . $scooleCode,
                                'unique_code' => $scooleCode,
                                'order'       => ($brands->count() + 2),
                            ]
                        );
                    $brands->put(
                        $scooleCode,
                        $brand
                    );

                    $aName = trim($data[$keyByNames['نام مدیر']])
                    . ' ' .
                    trim($data[$keyByNames['نام مدرسه']]);

                    $bAdmin = User::query()
                        ->firstOrCreate(
                            ['real_name' => $aName],
                            [
                                'username'     => $scooleCode,
                                'real_name'    => $aName,
                                'display_name' => trim($data[$keyByNames['نام مدیر']]),
                                'funnel_meta'  => json_encode(['source' => 'apa']),
                                'city'         => $city->id,
                                'meta'         => json_encode($data),
                                'password'     => Hash::make($scooleCode),
                            ]
                        );

                    BrandSupervisor::query()
                        ->firstOrCreate(
                            [
                                'brand_id' => $brand->id,
                                'user_id'  => $bAdmin->id,
                            ],
                            [
                                'brand_id' => $brand->id,
                                'user_id'  => $bAdmin->id,
                                'type'     => BrandSupervisorType::BrandManager->value,
                            ],
                        );
                }

                $nationalCode = Lang::toEnglish(trim($data[$keyByNames['کد ملی']]));
                $tmpU         = User::query()
                    ->firstOrCreate(
                        ['national_code' => $nationalCode],
                        [
                            'national_code' => $nationalCode,
                            'real_name'     => trim($data[$keyByNames['نام و نام خانوادگی']]),
                            'funnel_meta'   => json_encode(['source' => 'apa']),
                            'gender'        => trim($data[$keyByNames['جنسیت (m,f)']]),
                            'city'          => $city->id,
                            'meta'          => json_encode($data),
                            'password'     => Hash::make($nationalCode)
                        ]
                    );

                if(strlen((string) $nationalCode) < 10) {
                    $nationalCode = str_pad($nationalCode, 10, "0", STR_PAD_LEFT);
                    $tmpU->national_code = $nationalCode;
                    $tmpU->save();
                }

                $users->put($tmpU->national_code, $tmpU);

                if (trim($data[$keyByNames['نوع (t,s) -> teacher, student']]) == 't') {
                    BrandSupervisor::query()
                        ->firstOrCreate(
                            [
                                'brand_id' => $brand->id,
                                'user_id'  => $tmpU->id,
                            ],
                            [
                                'brand_id' => $brand->id,
                                'user_id'  => $tmpU->id,
                                'type'     => BrandSupervisorType::EducationalSupervisor->value,
                            ],
                        );
                }

                $bar->advance();
            }
        }

        $bar->finish();
        $this->newLine();

        return Command::SUCCESS;
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        return [
            ['path', InputArgument::REQUIRED, 'path/to/your/csv/file'],
        ];
    }
}
