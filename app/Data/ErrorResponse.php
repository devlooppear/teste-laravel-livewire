<?php

namespace App\Data;

use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class ErrorResponse
{
    public const CODE_VALIDATION = 'VALIDATION_ERROR';
    public const CODE_NOT_FOUND = 'NOT_FOUND';
    public const CODE_SERVER = 'SERVER_ERROR';
    public const CODE_FORBIDDEN = 'FORBIDDEN';
    public const CODE_UNAUTHORIZED = 'UNAUTHORIZED';

    /**
     * @param array<string, mixed> $details
     */
    public function __construct(
        public string $message,
        public string $code,
        public int $status,
        public array $details = [],
    ) {}

    /**
     * @return array{message: string, code: string, status: int, details?: array<string, mixed>}
     */
    public function toArray(): array
    {
        $out = [
            'message' => $this->message,
            'code' => $this->code,
            'status' => $this->status,
        ];
        if ($this->details !== []) {
            $out['details'] = $this->details;
        }
        return $out;
    }

    public function toJsonResponse(): JsonResponse
    {
        return response()->json($this->toArray(), $this->status);
    }

    public static function fromThrowable(\Throwable $e): self
    {
        $response = null;
        if ($e instanceof ValidationException) {
            $response = self::fromValidationException($e);
        } elseif ($e instanceof NotFoundHttpException) {
            $response = self::notFound($e->getMessage() ?: 'Recurso não encontrado.');
        } elseif ($e instanceof HttpException) {
            $response = new self(
                message: $e->getMessage() ?: 'Erro na requisição.',
                code: self::codeFromStatus($e->getStatusCode()),
                status: $e->getStatusCode(),
            );
        } else {
            $message = config('app.debug') ? $e->getMessage() : 'Erro interno do servidor.';
            $response = self::serverError($message);
        }
        return $response;
    }

    public static function fromValidationException(ValidationException $e): self
    {
        return new self(
            message: 'Os dados enviados são inválidos.',
            code: self::CODE_VALIDATION,
            status: 422,
            details: ['errors' => $e->errors()],
        );
    }

    /**
     * @param array<string, mixed> $errors
     */
    public static function validation(string $message = 'Os dados enviados são inválidos.', array $errors = []): self
    {
        return new self(
            message: $message,
            code: self::CODE_VALIDATION,
            status: 422,
            details: $errors !== [] ? ['errors' => $errors] : [],
        );
    }

    public static function notFound(?string $message = null): self
    {
        return new self(
            message: $message ?? 'Recurso não encontrado.',
            code: self::CODE_NOT_FOUND,
            status: 404,
        );
    }

    public static function serverError(?string $message = null): self
    {
        return new self(
            message: $message ?? 'Erro interno do servidor.',
            code: self::CODE_SERVER,
            status: 500,
        );
    }

    public static function forbidden(?string $message = null): self
    {
        return new self(
            message: $message ?? 'Acesso negado.',
            code: self::CODE_FORBIDDEN,
            status: 403,
        );
    }

    public static function unauthorized(?string $message = null): self
    {
        return new self(
            message: $message ?? 'Não autenticado.',
            code: self::CODE_UNAUTHORIZED,
            status: 401,
        );
    }

    private static function codeFromStatus(int $status): string
    {
        return match (true) {
            $status === 401 => self::CODE_UNAUTHORIZED,
            $status === 403 => self::CODE_FORBIDDEN,
            $status === 404 => self::CODE_NOT_FOUND,
            $status === 422 => self::CODE_VALIDATION,
            default => self::CODE_SERVER,
        };
    }
}
