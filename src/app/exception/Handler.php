<?php

namespace app\exception;

use Throwable;
use Webman\Exception\ExceptionHandler;
use Webman\Http\Request;
use Webman\Http\Response;
use Webman\Exception\BusinessException;

class Handler extends ExceptionHandler
{
    public $dontReport = [
        BusinessException::class,
    ];

    /**
     * 记录日志
     * @param Throwable $exception
     * @return void
     */
    public function report(Throwable $exception): void
    {
        parent::report($exception);
    }

    /**
     * 渲染返回
     * @param Request $request
     * @param Throwable $exception
     * @return Response
     */
    public function render(Request $request, Throwable $exception): Response
    {
        $response = parent::render($request, $exception);

        if (str_contains($request->header('accept', ''), 'text/event-stream')) {
            $script = "sp.toast.info('{$exception->getMessage()}', { position: 'top-center' });";
            datastar()->script($script)->close();
        } elseif ($request->expectsJson()) {
            return json(['code' => 1, 'message' => $exception->getMessage()]);
        } else {
            return $response;
        }
    }
}