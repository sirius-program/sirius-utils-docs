<?php

namespace App\Support;

use ReflectionMethod;
use ReflectionParameter;
use Sirius\Utils\Support\Value;

final class MethodSignature
{
    /** @param class-string $class */
    public static function render(string $class, string $name): string
    {
        $method = new ReflectionMethod($class, $name);
        $parameters = array_map(self::parameter(...), $method->getParameters());
        $return = str_replace('Sirius\\Utils\\Support\\', '', (string) $method->getReturnType());
        $owner = $class === Value::class ? 'static' : class_basename($class);

        return ($method->isStatic() ? $owner . '::' : '') . $name . '(' . implode(', ', $parameters) . '): '
            . ($return === 'self' ? $owner : $return);
    }

    private static function parameter(ReflectionParameter $parameter): string
    {
        $text = $parameter->getType() . ' $' . $parameter->getName();
        if (!$parameter->isDefaultValueAvailable()) {
            return $text;
        }

        $default = $parameter->getDefaultValue();

        return $text . ' = ' . match (true) {
            $parameter->isDefaultValueConstant() => $parameter->getDefaultValueConstantName(),
            $default === null                    => 'null',
            $default === []                      => '[]',
            default                              => var_export($default, true),
        };
    }
}
