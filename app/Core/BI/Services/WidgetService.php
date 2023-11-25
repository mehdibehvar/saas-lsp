<?php

namespace App\Core\BI\Services;

use App\Core\BI\Entities\Dashboard;
use App\Core\BI\Entities\Widget;
use App\Core\BI\Services\Types\BaseType;
use App\Core\BI\Services\Widgets\BaseWidget;
use App\Core\Platform\Entities\Platform;
use App\Core\Platform\Enums\PlatformType;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class WidgetService
{
    protected static array $activeModules = [];

    public static function checkRequiredModules(Dashboard $dashboard): Collection
    {
        if (empty(self::$activeModules)) {
            self::$activeModules = Platform::query()
                ->whereIn('type', [PlatformType::Module->value, PlatformType::SubModule->value])
                ->where('is_active', '=', true)
                ->select('slug')
                ->pluck('slug')
                ->toArray();
        }
        $activeModules = self::$activeModules;

        return $dashboard->widgets->sortBy('pivot.order')->filter(function (Widget $widget) use ($activeModules) {
            $requiredModules = $widget->required_modules;
            if (! $requiredModules || count($requiredModules) <= 0) {
                return true;
            }
            $requiredModulesActive = true;
            foreach ($requiredModules as $requiredModule) {
                $moduleActive = false;
                foreach (explode('|', $requiredModule) as $module) {
                    $moduleActive = in_array($module, $activeModules) || $moduleActive;
                }
                $requiredModulesActive = $moduleActive && $requiredModulesActive;
            }

            return $requiredModulesActive;
        });
    }

    public function widgetRender(Dashboard $dashboard, Widget $widget, ?string $method = null): array
    {
        config()->set('database.connections.mysql.strict', false);
        DB::reconnect();

        $class = __NAMESPACE__.'\Widgets\\'.str($widget->slug)->studly()->value().'Widget';

        if (! class_exists($class)) {
            throw WidgetException::classDoesNotExist($class);
        }

        $object = resolve($class, [
            'dashboard' => $dashboard,
            'widget' => $widget,
            'request' => request(),
            'user' => UserService::user()
        ]);

        if (! $object instanceof BaseWidget) {
            throw WidgetException::widgetDoesntImplementationAbstract(BaseWidget::class);
        }

        $structure = $object->getStructure($method);

        foreach ($structure as $index => $item) {
            if (! method_exists($object, $item['method'])) {
                throw WidgetException::widgetDoesntImplementationMethod($item['method']);
            }

            if (in_array($item['method'], request()->get('methods_loaded', []))) {
                $item['load'] = true;
                $structure[$index]['load'] = true;
            }

            if (isset($item['load']) && ! $item['load']) {
                $structure[$index]['data'] = [];
                continue;
            }

            $type = $object->{$item['method']}($widget);

            if (! $type instanceof BaseType) {
                throw WidgetException::widgetReturnTypeDoesntImplementationAbstract(BaseType::class);
            }

            $structure[$index]['data'] = $type->getOptions();
        }

        config()->set('database.connections.mysql.strict', true);
        DB::reconnect();

        return $object->transform($structure, $method);
    }
}