<?php

namespace App\Core\BI\Services;

use App\Core\BI\Entities\Widget;
use App\Core\BI\Services\Types\BaseType;
use App\Core\BI\Services\Widgets\BaseWidget;

class WidgetService
{
    public function widgetRender(Widget $widget, ?string $method = null): array
    {
        $class = __NAMESPACE__.'\Widgets\\'.str($widget->slug)->studly()->value().'Widget';

        if (! class_exists($class)) {
            throw WidgetException::classDoesNotExist();
        }

        $object = new $class;

        if (! $object instanceof BaseWidget) {
            throw WidgetException::widgetDoesntImplementationAbstract(BaseWidget::class);
        }

        $collection = $object->structure($method);

        foreach ($collection as $index => $collect) {
            if (! method_exists($object, $collect['method'])) {
                throw WidgetException::widgetDoesntImplementationMethod($collect['method']);
            }

            $type = $object->{$collect['method']}($widget);

            if (! $type instanceof BaseType) {
                throw WidgetException::widgetReturnTypeDoesntImplementationAbstract(BaseType::class);
            }

            $collection[$index]['data'] = $type->getOptions();
        }

        return $object->transform($collection);
    }
}