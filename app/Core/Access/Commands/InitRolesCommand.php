<?php

namespace App\Core\Access\Commands;

use App\Core\Access\Entities\Role;
use App\Core\Access\Enums\PermissionType;
use App\Core\Access\Enums\RoleLevel;
use App\Core\Platform\Entities\Platform;
use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as SymfonyCommand;
use Symfony\Component\Console\Input\InputArgument;

class InitRolesCommand extends Command
{
    protected $name = 'module:init-roles';

    protected $description = 'Initials all roles for module';

    public function handle(): int
    {
        $modules = Platform::query()
            ->where('type', 'module')
            ->get();
        $subModules = Platform::query()
            ->where('type', 'sub_module')
            ->get();

        if (null === $modules && null === $subModules) {
            $this->warn('There is not module and submodule');

            return 0;
        }

        if (null !== $modules) {
            $this->insertRolesForModules($modules);
        }

        if (null !== $subModules) {
            $this->insertRolesForSubModule($subModules);
        }

        $this->info('Roles initialized for modules and submodules');

        return SymfonyCommand::SUCCESS;
    }

    private function insertRolesForModules($modules): void
    {
        foreach ($modules as $module) {
            $this->insertModuleMangerRole($module);
            $this->insertModuleSupervisorRole($module);
            $this->insertModuleEditorRole($module);
            $this->insertModuleAuthorRole($module);
            $this->insertModuleReaderRole($module);
        }
    }

    private function insertModuleMangerRole(Platform $module)
    {
        Role::query()
            ->updateOrCreate(
                ['name_en' => ($module->slug.'_manager')],
                [
                    'permissions' => [
                        PermissionType::Menu,
                        PermissionType::Manage,
                        PermissionType::Create,
                        PermissionType::Read,
                        PermissionType::Update,
                        PermissionType::Delete,
                        PermissionType::List,
                        PermissionType::Publish,
                    ],
                    'module_id' => $module->id,
                    'level' => RoleLevel::Manager->value,
                    'description' => '',
                ]
            );
    }

    private function insertModuleSupervisorRole(Platform $module)
    {
        Role::query()
            ->updateOrCreate(
                ['name_en' => ($module->slug.'_supervisor')],
                [
                    'permissions' => [
                        PermissionType::Menu,
                        PermissionType::Create,
                        PermissionType::Read,
                        PermissionType::Update,
                        PermissionType::Delete,
                        PermissionType::List,
                        PermissionType::Publish,
                    ],
                    'module_id' => $module->id,
                    'level' => RoleLevel::Supervisor->value,
                    'description' => '',
                ]
            );
    }

    private function insertModuleEditorRole(Platform $module)
    {
        Role::query()
            ->updateOrCreate(
                ['name_en' => ($module->slug.'_editor')],
                [
                    'permissions' => [
                        PermissionType::Menu,
                        PermissionType::Create,
                        PermissionType::Read,
                        PermissionType::Update,
                        PermissionType::Delete,
                        PermissionType::List,
                    ],
                    'module_id' => $module->id,
                    'level' => RoleLevel::Editor->value,
                    'description' => '',
                ]
            );
    }

    private function insertModuleAuthorRole(Platform $module)
    {
        Role::query()
            ->updateOrCreate(
                ['name_en' => ($module->slug.'_author')],
                [
                    'permissions' => [
                        PermissionType::Menu,
                        PermissionType::Create,
                        PermissionType::Read,
                        PermissionType::Update,
                        PermissionType::Delete,
                        PermissionType::List,
                    ],
                    'module_id' => $module->id,
                    'level' => RoleLevel::Author->value,
                    'description' => '',
                ]
            );
    }

    private function insertModuleReaderRole(Platform $module)
    {
        Role::query()
            ->updateOrCreate(
                ['name_en' => ($module->slug.'_reader')],
                [
                    'permissions' => [
                        PermissionType::Menu,
                        PermissionType::Read,
                        PermissionType::List,
                    ],
                    'module_id' => $module->id,
                    'level' => RoleLevel::Reader->value,
                    'description' => '',
                ]
            );
    }

    private function insertRolesForSubModule($subModules): void
    {
        foreach ($subModules as $subModule) {
            $this->insertModuleMangerRole($subModule);
            $this->insertModuleSupervisorRole($subModule);
            $this->insertModuleEditorRole($subModule);
            $this->insertModuleAuthorRole($subModule);
            $this->insertModuleReaderRole($subModule);
        }
    }

    public function runInline(): bool
    {
        $modules = Platform::query()
            ->where('type', 'module')
            ->get();
        $subModules = Platform::query()
            ->where('type', 'sub_module')
            ->get();
        if (null === $modules && null === $subModules) {
            return false;
        }

        if (null !== $modules) {
            $this->insertRolesForModules($modules);
        }

        if (null !== $subModules) {
            $this->insertRolesForSubModule($subModules);
        }

        return true;
    }

    protected function getArguments()
    {
        return [
            [
                'name',
                InputArgument::OPTIONAL,
                'The name of module to persist.'
            ],
        ];
    }

    protected function getOptions()
    {
        return [

        ];
    }
}
