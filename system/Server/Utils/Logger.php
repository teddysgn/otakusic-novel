<?php
namespace System\Server\Utils;

class Logger
{
    protected static $logPath;

    public static function init($path)
    {
        self::$logPath = $path;
    }

    public static function info($message)
    {
        self::writeLog('INFO', $message);
    }

    public static function error($message)
    {
        self::writeLog('ERROR', $message);
    }

    protected static function writeLog($level, $message)
    {
        $date = date('Y-m-d H:i:s');
        file_put_contents(self::$logPath, "[$date] [$level] $message\n", FILE_APPEND);
    }
}
