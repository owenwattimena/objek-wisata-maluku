<?php

namespace App\Helpers;

/**
 * Format response.
 */
class AlertFormatter
{
    /**
     * Alert Response
     *
     * @var array
     */
    protected static $response = [
        'expression' => 'Yeah...!',
        'status' => "success",
        // 'type' => "green"
    ];

    /**
     * Give success response.
     */
    public static function success($message = null)
    {
        self::$response['message'] = $message;

        return self::$response;
    }

    /**
     * Give info response.
     */
    public static function info($message = null)
    {
        self::$response['status'] = 'info';
        self::$response['message'] = $message;
        self::$response['expression'] = 'Just so you know...';

        return self::$response;
    }

    /**
     * Give warning response.
     */
    public static function warning($message = null)
    {
        self::$response['status'] = 'warning';
        self::$response['message'] = $message;
        self::$response['expression'] = 'Heads up!';

        return self::$response;
    }

    /**
     * Give danger response.
     */
    public static function danger($message = null)
    {
        self::$response['status'] = 'danger';
        self::$response['message'] = $message;
        self::$response['expression'] = 'Oops! Something went wrong.';

        return self::$response;
    }
}