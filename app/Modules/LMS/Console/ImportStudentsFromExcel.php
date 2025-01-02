<?php

declare (strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\LMS\Console;

use App\Core\Brand\Entities\Brand;
use App\Core\General\Utilities\StringUtility;
use App\Core\Location\Entities\City;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Utilities\EnrollmentHashGenerator;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportStudentsFromExcel extends Command
{
    protected $signature   = 'import:students {file} {main_brand_name?} {entity_id=118}';
    protected $description = <<<'EOD'
        This command is designed to import user information from an Excel file into the 'users' and 'enrollments' tables in the database.
        The process involves reading the data, processing it, and storing it in a standardized and organized manner. Below are the various stages of this command explained in detail.

        ## Overall Structure of the Command

        ### Input
        - **Excel File**: The path to the Excel file containing user information is received as input.

        ### Output
        - **Final Report**: The command displays the number of successfully created users, the number of errors, and the number of enrollment records created.

        ### Stages of Command Execution

        1. **Create Brand**
        - **Function**: A brand named "Leadership in Technology for Teachers" is created.
        - **Method**: 'createBrand($name)'

        2. **Read Data from Excel File**
        - **Function**: Data is read from the Excel file and returned as a collection. If an error occurs while reading the file, an error message is displayed.
        - **Method**: 'readExcelFile($filePath)'

        3. **Process Data**
        - **Function**: Each row of data from the Excel file is transformed and standardized. This includes trimming and validating the data.
        - **Method**: 'transformData($row)'

        4. **Find or Create User**
        - **Function**: For each user, the corresponding city is first found, and then the user is registered in the 'users' table using 'firstOrCreate'.
        - **Method**: 'findOrCreateUser($userData, $citiesCollection)'

        5. **Create Record in Enrollments Table**
        - **Function**: After creating or finding a user, a record is created in the 'enrollments' table for that user.
        - **Method**: 'createEnrollment($userId, $brandId)'

        6. **Show Progress**
        - **Function**: The progress of data import is displayed to the user using a ProgressBar.

        ### Final Statistics
        At the end of the command execution, the following statistics are displayed to the user:

        - **Successful Count**: The number of users that have been successfully created.
        - **Error Count**: The number of errors that occurred during processing.
        - **Total Users Created**: The total number of new users registered in the database.
        - **Total Enrollments Created**: The number of enrollment records created for each user.
    EOD;

    private array $columnMapping = [
        'national_code'  => 'کدملی',
        'real_name'      => 'نام',
        'gender'         => 'جنسیت',
        'city_name'      => 'شهر',
        'province'       => 'استان',
        'school'         => 'مدرسه',
        'contact_number' => 'شماره تماس',
    ];

    private array $columnKeyMap   = [];
    private array $columnKeys     = [];
    private string $mainBrandName = 'رهبری تکنولوژی برای معلمین';

    public function handle(): void
    {
        $filePath = $this->argument('file');

        if ($this->argument('main_brand_name') != null) {
            $this->mainBrandName = $this->argument('main_brand_name');
        }

        // Create brand
        $brand = $this->createBrand($this->mainBrandName);

        // Read data from Excel file
        $data = $this->readExcelFile($filePath);
        if ($data === null) {
            $this->error("خطا در خواندن فایل اکسل.");
            return;
        }

        // Progress bar for successful entries
        $this->output->progressStart($data->count());

        // Statistics
        $successCount    = 0;
        $errorCount      = 0;
        $userCount       = 0;
        $enrollmentCount = 0;

        foreach ($data as $row) {
            try {
                // Transform and standardize data
                $userData = $this->transformData($row);
                if ($userData === null) {
                    $this->error("داده‌های نامعتبر: " . json_encode($row));
                    $errorCount++;
                    $this->output->progressAdvance(0); // No progress for error
                    continue;
                }

                // Find or create user
                $user = $this->findOrCreateUser($userData);
                if ($user === null) {
                    $errorCount++;
                    $this->output->progressAdvance(0); // No progress for error
                    continue;
                }

                // Create record in enrollments table
                $this->createEnrollment($user->id, $brand->id);
                $successCount++;
                $userCount++;
                $enrollmentCount++;

                // Update progress bar for success
                $this->output->progressAdvance();
            } catch (\Exception $e) {
                $this->error("خطا در پردازش ردیف: " . $e->getMessage());
                $errorCount++;
                $this->output->progressAdvance(0); // No progress for error
            }
        }

        $this->output->progressFinish();

        // Final report
        $this->info('وارد کردن کاربران با موفقیت انجام شد.');
        $this->info("تعداد موفق: $successCount");
        $this->info("تعداد خطا: $errorCount");
        $this->info("تعداد کاربران ایجاد شده: $userCount");
        $this->info("تعداد enrollmentهای ایجاد شده: $enrollmentCount");
    }

    private function readExcelFile(string $filePath): ?Collection
    {
        try {
            $spreadsheet    = IOFactory::load($filePath);
            $sheetData      = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
            $dataCollection = collect($sheetData);

            $this->columnKeys   = array_filter($dataCollection->first());
            $this->columnKeyMap = array_flip($this->columnKeys);

            return $dataCollection->slice(1); // Remove header
        } catch (\Exception $e) {
            $this->error("خطا در خواندن فایل اکسل: " . $e->getMessage());
            return null;
        }
    }

    private function createBrand(string $name): Brand
    {
        $pathInfo = pathinfo(trim($this->argument('file')));

        return Brand::firstOrCreate(
            ['name_fa' => $name],
            [
                'slug'        => Str::slug($pathInfo['filename']),
                'name_en'     => Str::slug($pathInfo['filename']),
                'unique_code' => uniqId(),
                'order'       => 0,
            ]
        );
    }

    private function transformData(array $row): ?array
    {
        try {
            $nationalCode = $row[$this->getColumnIndex('national_code')];
            if ($nationalCode == null) {
                return null;
            }

            $nationalCode = trim((string) $nationalCode);
            if(strlen($nationalCode) > 7) {
                $nationalCode = sprintf("%010d", $nationalCode);
            }
            $nationalCode = number_to_en($nationalCode);
            $gender       = trim((string) $row[$this->getColumnIndex('gender')]);

            $metaInfo = [];
            foreach ($row as $key => $value) {
                $metaInfo[$this->columnKeys[$key]] = $value ? trim($value) : null;
            }

            $cityName = trim($row[$this->getColumnIndex('city_name')] ?? '');
            $city     = null;
            if (strlen($cityName) > 2) {
                $city = City::query()->where('name', 'Like', "%$cityName%")->first();
            }

            return [
                'national_code' => $nationalCode,
                'real_name'     => trim($row[$this->getColumnIndex('real_name')]),
                'gender'        => $gender == 'آقا' ? 'm' : ($gender == 'خانم' ? 'f' : null),
                'city'          => $city?->id ?? null,
                'mobile'        => (isset($row[$this->getColumnIndex('contact_number')]) ? StringUtility::transformMobile(
                    trim($row[$this->getColumnIndex('contact_number')] ?? '')
                ) : null),
                'meta'          => [
                    'info'            => $metaInfo,
                    'mobile_verified' => true,
                ],
            ];
        } catch (\Exception $e) {
            $this->error("خطا در ترنسفرم داده: " . $e->getMessage());
            return null;
        }
    }

    private function getColumnIndex(string $key): string
    {
        // Assuming the first row contains the headers
        // return array_search($this->columnMapping[$key], array_keys($this->columnMapping));
        return $this->columnKeyMap[trim($this->columnMapping[$key])];
    }

    private function findOrCreateUser(array $userData): ?User
    {
        try {
            // Find or create user
            return User::firstOrCreate(
                ['national_code' => $userData['national_code']],
                [
                    'real_name' => $userData['real_name'],
                    'gender'    => $userData['gender'],
                    'mobile'    => $userData['mobile'],
                    'city'      => $userData['city'],
                    'meta'      => $userData['meta'],
                    'password'  => $userData['national_code'],
                ]
            );
        } catch (\Exception $e) {
            $this->error("خطا در پیدا کردن یا ایجاد کاربر: " . $e->getMessage());
            return null;
        }
    }

    private function createEnrollment(int $userId, int $brandId): ?Enrollment
    {
        try {
            return Enrollment::firstOrCreate(
                [
                    'entity_type' => 'lms_products',
                    'entity_id'   => (int) $this->argument('entity_id'),
                    'user_id'     => $userId,
                ],
                [
                    'entity_type'    => 'lms_products',
                    'entity_id'      => (int) $this->argument('entity_id'),
                    'user_id'        => $userId,
                    'brand_id'       => $brandId,
                    'description'    => 'ورود خودکار برای' . $this->mainBrandName,
                    'pay_amount'     => 0,
                    'access_percent' => 100,
                    'is_active'      => 1,
                    'type'           => EnrollmentType::Product->value,
                    'hash'           => EnrollmentHashGenerator::generate(),
                ]
            );
        } catch (\Exception $e) {
            $this->error("خطا در ایجاد رکورد enrollment: " . $e->getMessage());
        }

        return null;
    }
}
