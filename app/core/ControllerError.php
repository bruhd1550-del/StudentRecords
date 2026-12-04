<?php
declare(strict_types=1);

final class ControllerError extends Controller
{
    public function notFound(): void
    {
        $this->render('error', ['pageTitle' => 'Page not found', 'errorCode' => 404], 404);
    }
}
