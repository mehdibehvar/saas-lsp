<?php

namespace App\Core\BPMS\Tests\Feature\CRM\API\V3\Admin;

use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Entities\Workflow;
use App\Core\BPMS\Enums\TaskPriority;
use App\Core\BPMS\Enums\WorkflowType;
use App\Core\BPMS\Tests\WorkflowProvider;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use Faker\Factory;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\APITestBase;

class CRMImportTasksAPITest extends APITestBase
{
    use WorkflowProvider;
    use WithFaker;

    protected function tearDown(): void
    {
        parent::tearDown();

        $path = getcwd() . '/public/uploader';
        File::exists($path) && File::deleteDirectory($path);
    }

    public static function excelDataProvider(): iterable
    {
        $fakerFa = Factory::create('fa_IR');

        return [
            'single_row' => [
                'excelData' => [
                    'A1' => 'mobile',
                    'A2' => $mobile = $fakerFa->mobileNumber(),
                ],
                'assertionData' => [
                    [
                        'mobile' => $mobile,
                    ],
                ],
                'pinned' => null,
                'tasksCount' => 1,
            ],
            'multiple_row' => [
                'excelData' => [
                    'A1' => 'mobile',
                    'A2' => $mobile1 = $fakerFa->mobileNumber(),
                    'A3' => $mobile2 = $fakerFa->mobileNumber(),
                    'A4' => $mobile3 = $fakerFa->mobileNumber(),
                    'B1' => 'full_name',
                    'B2' => $name1 = $fakerFa->name(),
                    'B3' => $name2 = $fakerFa->name(),
                    'B4' => $name3 = $fakerFa->name(),
                    'C1' => 'priority',
                    'C2' => $priority1 = $fakerFa->randomElement(TaskPriority::cases())->value,
                    'C3' => $priority2 = $fakerFa->randomElement(TaskPriority::cases())->value,
                    'C4' => $priority3 = $fakerFa->randomElement(TaskPriority::cases())->value,
                    'D1' => 'email',
                    'D2' => $email1 = $fakerFa->email(),
                    'D3' => $email2 = $fakerFa->email(),
                    'D4' => $email3 = $fakerFa->email(),
                ],
                'assertionData' => [
                    [
                        'mobile' => $mobile1,
                        'full_name' => $name1,
                        'priority' => $priority1,
                        'email' => $email1,
                    ],
                    [
                        'mobile' => $mobile2,
                        'full_name' => $name2,
                        'priority' => $priority2,
                        'email' => $email2,
                    ],
                    [
                        'mobile' => $mobile3,
                        'full_name' => $name3,
                        'priority' => $priority3,
                        'email' => $email3,
                    ],
                ],
                'pinned' => null,
                'tasksCount' => 3,
            ],
            'with_invalid_data' => [
                'excelData' => [
                    'A1' => 'mobile',
                    'A2' => $mobile1 = $fakerFa->mobileNumber(),
                    'B1' => 'priority',
                    'B2' => 'invalid_priority',
                    'C1' => 'email',
                    'C2' => 'invalid_email',
                ],
                'assertionData' => [
                    [
                        'mobile' => $mobile1,
                        'priority' => TaskPriority::default()->value,
                        'email' => null,
                    ]
                ],
                'pinned' => 'on',
                'tasksCount' => 1,
            ],
        ];
    }

    /**
     * @dataProvider excelDataProvider
     */
    public function test_import_action_with_minimum_data(
        array       $excelData,
        array       $assertionData,
        null|string $pinned,
        int         $tasksCount,
    ): void {
        // Arrange
        $owners = User::factory()
            ->verified()
            ->withPosition('crm_expert')
            ->count(2)
            ->create();
        $relatedProduct = Product::factory()->create();
        $workflow = $this->provideWorkflow(
            stateCount: 2,
        );
        $this->setDistributionPlan($workflow);
        $workflow->save();
        $sheetFile = $this->generateSheetFile($excelData);

        // Act
        $response = $this->actingAsAdmin()
            ->patchJson(
                $this->getRoute($workflow),
                [
                    'excel' => $sheetFile,
                    'owners' => $owners->pluck('id')->toArray(),
                    'dispatcher_duration' => 120,
                    'related_product' => "{$relatedProduct->getMorphClass()},{$relatedProduct->id}",
                    'verify' => 'on',
                    'pinned' => $pinned,
                ]
            );

        // Asserts
        $response->assertOk();
        $this->assertNotEmpty($response->json('message'));
        $taskTable = (new Task)->getTable();
        $this->assertEquals($tasksCount, $workflow->tasks()->count());
        foreach ($assertionData as $data) {
            $this->assertDatabaseHas(
                $taskTable,
                array_merge(
                    $data,
                    [
                        'workflow_id' => $workflow->id,
                        'entity_type' => $relatedProduct->getMorphClass(),
                        'entity_id' => $relatedProduct->id,
                        'pinned' => null === $pinned ? 0 : 1,
                    ]
                )
            );
        }
    }

    private function getRoute(Workflow $workflow): string
    {
        return route(
            'core.bpms.api.admin.v3.task.import',
            $workflow->id
        );
    }

    private function generateSheetFile(array $data): UploadedFile
    {
        Storage::fake('local');
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        foreach ($data as $coordinate => $value) {
            $sheet->setCellValue($coordinate, $value);
        }
        $filePath = Storage::path('test.xlsx');
        $writer = new Xlsx($spreadsheet);
        $writer->save($filePath);

        return new UploadedFile(
            $filePath,
            'test.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );
    }
}
