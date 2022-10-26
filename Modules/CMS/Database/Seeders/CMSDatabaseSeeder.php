<?php

namespace Modules\CMS\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Entities\User;

class CMSDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        Model::firstOrCreate([
            'sub_module' => 'test1',
            'title' => 'test1',
            'setting_key' => 'test1',
            'value' => 'test1',
            'payload' => [],
        ]);

        // $this->call("OthersTableSeeder");
    }
}
