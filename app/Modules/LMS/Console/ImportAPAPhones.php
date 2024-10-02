<?php

declare(strict_types = 1);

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

use App\Core\General\Utilities\Lang;
use App\Core\User\Entities\User;
use App\Core\User\Events\UserRegistered;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use Symfony\Component\Console\Input\InputArgument;

class ImportAPAPhones extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $name = 'import:apa-user-phones {path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description.';

    /**
     * Create a new command instance.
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

            $this->info(\count($sheetData));
            $uniqueData = [];
            foreach ($sheetData as $i => $data) {
                if (empty(array_filter($data))) {
                    continue;
                }

                $nationalCode = Lang::toEnglish(trim($data[$keyByNames['کد ملی دانش آموز']]));
                $nationalCode = str_pad($nationalCode, 10, '0', STR_PAD_LEFT);

                if (\count(array_filter($data)) >= \count($keyByNames)) {
                    $uniqueData[$nationalCode] = array_filter($data);
                }
            }

            $bar = $this->output->createProgressBar(\count($uniqueData));
            $bar->start();
            foreach ($uniqueData as $nationalCode => $info) {
                $tmp = Lang::toEnglish(trim($info[$keyByNames['تلفن دانش آموز']]));
                if ('' === $tmp) {
                    continue;
                }

                preg_match('/[^0-9]+/m', $tmp, $extra);

                $phones = explode($extra[0] ?? ' ', $tmp);
                foreach ($phones as $key => $value) {
                    if (10 === \strlen($value)) {
                        $phones[$key] = '0' . $value;
                    }

                    if (!is_valid_mobile($phones[$key])) {
                        unset($phones[$key]);
                    }
                }
                $phones = array_values($phones);

                if (\count($phones) > 0) {
                    $userByPhone = User::query()
                        ->whereIn('mobile', $phones)
                        ->withTrashed()
                        ->first()
                    ;

                    $userByCode = User::query()
                        ->where('national_code', $nationalCode)
                        ->withTrashed()
                        ->first()
                    ;

                    $user = null;
                    if (null !== $userByPhone) {
                        $user                = $userByPhone;
                        $user->national_code = $userByCode->national_code ?? $user->national_code;
                        $user->meta          = array_merge($user->meta ?? [], $userByCode->meta ?? []);

                        if (null !== $userByCode) {
                            $userByCode->delete();
                        }
                    } else {
                        $user = $userByCode;
                    }

                    try {
                        if (null !== $user) {
                            $user->mobile = $phones[0];
                            if (\count($phones) > 1) {
                                $user->meta = array_merge($user->meta, [
                                    'phones' => $phones,
                                ]);
                            }
                        } else {
                            $user = User::new([
                                'national_code' => $nationalCode,
                                'mobile'        => $phones[0],
                                'funnel_meta'   => json_encode([
                                    'source' => 'apa',
                                ]),
                                'meta'     => $phones,
                                'password' => Hash::make($nationalCode),
                            ])->save();
                            event(new UserRegistered($user));
                        }

                        $user->verifyMobile();
                        $user->save();
                        $bar->advance();
                    } catch (\Exception $e) {
                        $this->error($e->getMessage());
                    }
                }
            }

            $bar->finish();
        }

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
