<?php

namespace App\Modules\Accounting\Database\Seeders;

use App\Modules\Accounting\Entities\AccountingCodingNode;
use App\Modules\Accounting\Enums\CodingNodeSide;
use App\Modules\Accounting\Enums\CodingNodeType;
use Illuminate\Database\Seeder;

class AccountingCodingNodeSeeder extends Seeder
{
    public function run()
    {
        AccountingCodingNode::query()
            ->firstOrCreate(
                ['code' => '11'],
                [
                    'title' => 'دارایی‌های جاری',
                    'editable' => 1,
                    'type' => CodingNodeType::GROUP,
                    'side' => CodingNodeSide::DEBTOR,
                ]
            );

        AccountingCodingNode::query()
            ->firstOrCreate(
                ['code' => '12'],
                [
                    'title' => 'دارایی‌های غیرجاری',
                    'editable' => 1,
                    'type' => CodingNodeType::GROUP,
                    'side' => CodingNodeSide::DEBTOR,
                ]
            );

        AccountingCodingNode::query()
            ->firstOrCreate(
                ['code' => '13'],
                [
                    'title' => 'بدهی‌های غیرجاری',
                    'editable' => 1,
                    'type' => CodingNodeType::GROUP,
                    'side' => CodingNodeSide::CREDITOR,
                ]
            );

        AccountingCodingNode::query()
            ->firstOrCreate(
                ['code' => '31'],
                [
                    'title' => 'حقوق صاحبان سهام',
                    'editable' => 1,
                    'type' => CodingNodeType::GROUP,
                    'side' => CodingNodeSide::CREDITOR,
                ]
            );

        AccountingCodingNode::query()
            ->firstOrCreate(
                ['code' => '41'],
                [
                    'title' => 'درآمدها',
                    'editable' => 1,
                    'type' => CodingNodeType::GROUP,
                    'side' => CodingNodeSide::CREDITOR,
                ]
            );

        AccountingCodingNode::query()
            ->firstOrCreate(
                ['code' => '61'],
                [
                    'title' => 'هزینه‌ها',
                    'editable' => 1,
                    'type' => CodingNodeType::GROUP,
                    'side' => CodingNodeSide::DEBTOR,
                ]
            );
    }
}
