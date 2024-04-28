<?php

namespace App\Modules\LMS\Console;

use App\Core\Brand\Entities\Brand;
use App\Core\General\Utilities\Lang;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use Symfony\Component\Console\Input\InputArgument;

class ImportAPAEnrollments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $name = 'import:apa-enrolls {path}';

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

            $this->info(count($sheetData));
            $uniqueData = [];
            foreach ($sheetData as $i => $data) {
                if (empty(array_filter($data))) {
                    continue;
                }

                $nationalCode = Lang::toEnglish(trim($data[$keyByNames['کد ملی شما']]));
                $nationalCode = str_pad($nationalCode, 10, "0", STR_PAD_LEFT);

                if(count(array_filter($data)) >= count($keyByNames)) {
                    $uniqueData[$nationalCode] = array_filter($data);
                }
            }

            $bar = $this->output->createProgressBar(count($uniqueData));
            $bar->start();
            foreach ($uniqueData as $i => $data) {
                $nationalCode = $i;
                $user         = User::query()
                    ->where('national_code', $nationalCode)
                    ->first();

                if (!is_null($user)) {
                    $courseID = 91;
                    if (
                        str_contains(
                            $data[$keyByNames['از بین ۳ مورد زیر به کدومشون بیشتر علاقه داری؟']],
                            'هوش مصنوعی'
                        )
                        ||
                        str_contains(
                            $data[$keyByNames['از بین ۳ مورد زیر به کدومشون بیشتر علاقه داری؟']],
                            'داده کاوی'
                        )
                    ) {
                        $courseID = 89;
                    } else if (
                        str_contains(
                            $data[$keyByNames['از بین ۳ مورد زیر به کدومشون بیشتر علاقه داری؟']],
                            'فلاتر'
                        )
                        ||
                        str_contains(
                            $data[$keyByNames['از بین ۳ مورد زیر به کدومشون بیشتر علاقه داری؟']],
                            'موبایل'
                        )
                    ) {
                        $courseID = 86;
                    }

                    $brand = Brand::query()
                        ->where('name_fa', 'LIKE', trim($data[$keyByNames['نام مدرسه']]))
                        ->first();

                    if (!is_null($brand)) {
                        $enroll = Enrollment::query()
                            ->firstOrCreate(
                                [
                                    'user_id'     => $user->id,
                                    'entity_type' => 'lms_products',
                                    'entity_id'   => $courseID,
                                ],
                                [
                                    'user_id'        => $user->id,
                                    'entity_type'    => 'lms_products',
                                    'entity_id'      => $courseID,
                                    'type'           => EnrollmentType::Product->value,
                                    'brand_id'       => $brand->id,
                                    'access_percent' => 100,
                                    'is_active'      => 1,
                                    'payload'        => $data,
                                    'hash'           => EnrollmentHashGenerator::generate(),
                                ]
                            );

                        if (!is_null($enroll)) {
                            if(is_string($enroll->payload)) {
                                $enroll->payload = $data;
                                $enroll->save();
                            }

                            $bar->advance();
                        }
                    }
                }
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
