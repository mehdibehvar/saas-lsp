<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use PhpOffice\PhpSpreadsheet\Reader\Csv;

class SendEmployeeResults extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send-email:employee-results {path} {subject}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');

        $reader    = new Csv();
        $sheet     = $reader->load($this->argument('path'));
        $sheetData = $sheet->getActiveSheet()->toArray();
        if (!empty($sheetData)) {
            $keys       = array_values($sheetData[0]);
            $keyByNames = array_flip($keys);
            unset($sheetData[0]);

            $bar = $this->output->createProgressBar(count($sheetData));
            $bar->start();

            foreach ($sheetData as $i => $data) {
                // TODO: get data from config or DB
                // $emailData['banner'] = Vite::asset('resources/assets/img/emails/powerbi.jpg');
                $emailData['banner'] = 'https://7learn.com/assets/img/lms/courses/header.png';
                $emailData['cta']    = [
                    // 'link' => 'https://7ln.ir/s2q',
                    'link' => 'https://www.linkedin.com/in/mehrdadkhah',
                    'text' => 'اگر ابهامی هست، میتوانید با مدیرفنی ما، در ارتباط باشید.',
                ];
                $emailData['mainTitle'] = $this->argument('subject');

                foreach ($data as $k => $value) {
                    $emailData[$keys[$k]] = trim($value);
                }

                $emailData['strengths'] = explode("\n", $emailData['strengths']); 
                $emailData['weak_points'] = explode("\n", $emailData['weak_points']); 

                // $data[$keyByNames['email']] = $emailData['email'] = 'dadkhah.ir@gmail.com';
                // $data[$keyByNames['mobile']] = $emailData['mobile'] = '09338505002';
                $try = 0;
                //TODO: retry count from config or args
                while ($try < 3) {
                    try {
                        Mail::send(['html' => 'emails.employee-result'], $emailData, function ($message) use ($data, $keyByNames) {
                            $message->to(
                                $data[$keyByNames['email']],
                                isset($keyByNames['name']) ? $data[$keyByNames['name']] : (isset($keyByNames['display_name']) ? $data[$keyByNames['display_name']] : (isset($keyByNames['real_name']) ? $data[$keyByNames['real_name']] : ''))
                            )
                                ->subject($this->argument('subject'));

                            $message->from(
                                config('mail.from.address'),
                                config('mail.from.name'),
                            );

                            $message->priority(1);
                        });

                        // TODO: dynamic
                        //END - go next
                        $try = 4;
                    } catch (\Exception $e) {
                        $this->warn($e->getMessage());
                        $try++;
                        sleep(3);
                    }
                }

                // $this->info($i.' :: send fo: '. $data[$keyByNames['email']]);
                $bar->advance();
            }
        }
        $bar->finish();
        $this->newLine();

        return Command::SUCCESS;
    }
}
