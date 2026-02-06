<?php

namespace Tests\Unit;

use App\Data\ErrorResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

class ErrorResponseTest extends TestCase
{
    public function test_to_array_retorna_estrutura_esperada(): void
    {
        $response = new ErrorResponse('Erro', ErrorResponse::CODE_SERVER, 500);

        $arr = $response->toArray();

        $this->assertSame('Erro', $arr['message']);
        $this->assertSame(ErrorResponse::CODE_SERVER, $arr['code']);
        $this->assertSame(500, $arr['status']);
        $this->assertArrayNotHasKey('details', $arr);
    }

    public function test_to_array_inclui_details_quando_preenchido(): void
    {
        $response = new ErrorResponse('Erro', ErrorResponse::CODE_VALIDATION, 422, ['errors' => ['campo' => ['inválido']]]);

        $arr = $response->toArray();

        $this->assertArrayHasKey('details', $arr);
        $this->assertSame(['errors' => ['campo' => ['inválido']]], $arr['details']);
    }

    public function test_to_json_response_retorna_status_correto(): void
    {
        $response = new ErrorResponse('Not found', ErrorResponse::CODE_NOT_FOUND, 404);

        $json = $response->toJsonResponse();

        $this->assertSame(404, $json->getStatusCode());
        $this->assertSame('Not found', $json->getData(true)['message']);
    }

    public function test_from_throwable_validation_exception(): void
    {
        $e = ValidationException::withMessages(['campo' => ['O campo é obrigatório.']]);

        $response = ErrorResponse::fromThrowable($e);

        $this->assertSame('Os dados enviados são inválidos.', $response->message);
        $this->assertSame(ErrorResponse::CODE_VALIDATION, $response->code);
        $this->assertSame(422, $response->status);
        $this->assertArrayHasKey('errors', $response->details);
    }

    public function test_from_throwable_not_found_http_exception(): void
    {
        $e = new NotFoundHttpException('Página não existe.');

        $response = ErrorResponse::fromThrowable($e);

        $this->assertSame('Página não existe.', $response->message);
        $this->assertSame(ErrorResponse::CODE_NOT_FOUND, $response->code);
        $this->assertSame(404, $response->status);
    }

    public function test_from_throwable_http_exception(): void
    {
        $e = new HttpException(403, 'Proibido');

        $response = ErrorResponse::fromThrowable($e);

        $this->assertSame('Proibido', $response->message);
        $this->assertSame(ErrorResponse::CODE_FORBIDDEN, $response->code);
        $this->assertSame(403, $response->status);
    }

    public function test_from_throwable_generico_usa_server_error(): void
    {
        $e = new \RuntimeException('Falha interna');

        $response = ErrorResponse::fromThrowable($e);

        $this->assertSame(ErrorResponse::CODE_SERVER, $response->code);
        $this->assertSame(500, $response->status);
    }

    public function test_validation_factory(): void
    {
        $response = ErrorResponse::validation('Dados inválidos.', ['campo' => ['erro']]);

        $this->assertSame('Dados inválidos.', $response->message);
        $this->assertSame(ErrorResponse::CODE_VALIDATION, $response->code);
        $this->assertSame(422, $response->status);
        $this->assertSame(['errors' => ['campo' => ['erro']]], $response->details);
    }

    public function test_not_found_factory(): void
    {
        $response = ErrorResponse::notFound('Produto não encontrado.');

        $this->assertSame('Produto não encontrado.', $response->message);
        $this->assertSame(ErrorResponse::CODE_NOT_FOUND, $response->code);
        $this->assertSame(404, $response->status);
    }

    public function test_not_found_factory_sem_mensagem_usa_default(): void
    {
        $response = ErrorResponse::notFound();

        $this->assertSame('Recurso não encontrado.', $response->message);
    }

    public function test_server_error_factory(): void
    {
        $response = ErrorResponse::serverError('Falha no servidor.');

        $this->assertSame('Falha no servidor.', $response->message);
        $this->assertSame(ErrorResponse::CODE_SERVER, $response->code);
        $this->assertSame(500, $response->status);
    }

    public function test_forbidden_factory(): void
    {
        $response = ErrorResponse::forbidden();

        $this->assertSame('Acesso negado.', $response->message);
        $this->assertSame(403, $response->status);
    }

    public function test_unauthorized_factory(): void
    {
        $response = ErrorResponse::unauthorized();

        $this->assertSame('Não autenticado.', $response->message);
        $this->assertSame(401, $response->status);
    }
}
