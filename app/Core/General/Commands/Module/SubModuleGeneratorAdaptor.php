<?php

namespace App\Core\General\Commands\Module;

use Nwidart\Modules\Generators\ModuleGenerator;
use Nwidart\Modules\Support\Config\GenerateConfigReader;

class SubModuleGeneratorAdaptor extends ModuleGenerator
{
    private string $submoduleName;
    private string $moduleName;

    public function getFolders()
    {
        return $this->module->config('paths.sub-module-generator');
    }

    public function generateFolders()
    {
        foreach ($this->getFolders() as $key => $folder) {
            $folder = GenerateConfigReaderAdapter::read($key);

            if ($folder->generate() === false) {
                continue;
            }

            $path = $this->module->getModulePath($this->getModuleName()) . $this->getSubModuleName() . DIRECTORY_SEPARATOR . $folder->getPath();
            $this->filesystem->makeDirectory($path, 0755, true);
            if (config('modules.stubs.gitkeep')) {
                $this->generateGitKeep($path);
            }
        }
    }

    public function generate(): int
    {
        $name = $this->getName();
        [$submodule, $module] = explode('/', $name);
        $this->moduleName = $module;
        $this->submoduleName = $submodule;

        if ($this->module->has($module)) {
            if ($this->force) {
                $this->module->delete($module);
            }
        } else {
            $this->component->error("module [{$module}] does not exist!");

            return E_ERROR;
        }

        $submoduleFullPath = sprintf("%s%s%s%s%s", config('modules.paths.modules'), DIRECTORY_SEPARATOR, $module, DIRECTORY_SEPARATOR, $submodule);
        if (is_dir($submoduleFullPath)) {
            $this->component->error("sub-module [{$name}] does not exist!");

            return E_ERROR;
        }

        $this->component->info("Creating sub-module: [$name]");

        $this->generateFolders();

        $this->generateModuleJsonFile();

        if ($this->type !== 'plain') {
//            $this->generateFiles();
//            $this->generateResources();
        }

        if ($this->type === 'plain') {
            $this->cleanModuleJsonFile();
        }

//        $this->activator->setActiveByName($name, $this->isActive);

        $this->console->newLine(1);

        $this->component->info("Sub-module [{$name}] created successfully.");

        return 0;
    }

    public function generateResources()
    {

    }

    /**
     * Generate the module.json file
     */
    private function generateModuleJsonFile()
    {
        $path = $this->module->getModulePath($this->getModuleName()) . $this->getSubModuleName() . DIRECTORY_SEPARATOR . 'module.json';

        $this->component->task("Generating file $path", function () use ($path) {
            if (!$this->filesystem->isDirectory($dir = dirname($path))) {
                $this->filesystem->makeDirectory($dir, 0775, true);
            }

            $this->filesystem->put($path, $this->getStubContents('json'));
        });
    }

    /**
     * Remove the default service provider that was added in the module.json file
     * This is needed when a --plain module was created
     */
    private function cleanModuleJsonFile()
    {
        $path = $this->module->getModulePath($this->getModuleName()) . $this->getSubModuleName() . 'module.json';

        $content = $this->filesystem->get($path);
        $namespace = $this->getModuleNamespaceReplacement();
        $studlyName = $this->getStudlyNameReplacement();

        $provider = '"' . $namespace . '\\\\' . $studlyName . '\\\\Providers\\\\' . $studlyName . 'ServiceProvider"';

        $content = str_replace($provider, '', $content);

        $this->filesystem->put($path, $content);
    }

    private function getSubModuleName(): string
    {
        return $this->submoduleName;
    }

    private function getModuleName(): string
    {
        return $this->moduleName;
    }
}
