<?php
class ModelFactory
{
    private static $instances = [];
    public static function get(string $model): object
    {
        if (!isset(self::$instances[$model])) {
            self::$instances[$model] = new $model();
        }
        return self::$instances[$model];
    }
}