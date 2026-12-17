<?php

declare(strict_types=1);

namespace MessageBird\Tests;

use Http\Discovery\Psr17FactoryDiscovery;
use MessageBird\Bird;
use MessageBird\Exception\ApiException;
use MessageBird\RequestOptions;
use MessageBird\Tests\Support\RecordingClient;
use PHPUnit\Framework\TestCase;

/**
 * PHP cannot tell an empty map from an empty list, so a broadcast write with
 * nothing set would go out as `[]` and come back a 400. The facade objectifies
 * it; `Serializer` deliberately does not, so the escape hatch keeps its lists.
 */
final class BroadcastsRequestTest extends TestCase
{
    /**
     * @return array{Bird, RecordingClient}
     */
    private function makeClient(string $body = '{"id":"eb_01krdgeqcxet5s7t44vh8rt9mg"}', int $status = 200): array
    {
        $responseFactory = Psr17FactoryDiscovery::findResponseFactory();
        $streamFactory = Psr17FactoryDiscovery::findStreamFactory();
        $response = $responseFactory->createResponse($status)->withBody($streamFactory->createStream($body));
        $recording = new RecordingClient($response);

        return [new Bird('bk_test', 'https://api.example.test', $recording), $recording];
    }

    public function testSendWithoutScheduleSendsAnEmptyObject(): void
    {
        [$bird, $recording] = $this->makeClient();

        $bird->broadcasts->send('eb_01krdgeqcxet5s7t44vh8rt9mg');

        self::assertSame('{}', (string) $recording->lastRequest?->getBody());
    }

    public function testUpdateWithNoChangesSendsAnEmptyObject(): void
    {
        [$bird, $recording] = $this->makeClient();

        $bird->broadcasts->update('eb_01krdgeqcxet5s7t44vh8rt9mg', []);

        self::assertSame('{}', (string) $recording->lastRequest?->getBody());
    }

    public function testEmptyNestedTemplateRemainsAnObjectAcrossBroadcastOperations(): void
    {
        foreach (['update', 'validate', 'preview', 'test'] as $operation) {
            [$bird, $recording] = $this->makeClient();
            $params = json_decode('{"template":{}}', true, 512, JSON_THROW_ON_ERROR);
            if ($operation === 'test') {
                $params['to'] = 'member@example.com';
                $params['preview_fingerprint'] = 'matching';
            }
            $bird->broadcasts->{$operation}(
                'eb_01krdgeqcxet5s7t44vh8rt9mg',
                $params,
                new RequestOptions(idempotencyKey: 'empty-template-' . $operation),
            );

            $expected = $operation === 'test'
                ? '{"template":{},"to":"member@example.com","preview_fingerprint":"matching"}'
                : '{"template":{}}';
            self::assertSame($expected, (string) $recording->lastRequest?->getBody(), $operation);
        }
    }

    public function testCreateWithNoFieldsSendsAnEmptyObject(): void
    {
        [$bird, $recording] = $this->makeClient();

        $bird->broadcasts->create();

        self::assertSame('{}', (string) $recording->lastRequest?->getBody());
    }

    public function testEmptyHeadersAndMetadataStaySeparateFromAnEmptyTagList(): void
    {
        [$bird, $recording] = $this->makeClient();

        $bird->broadcasts->update('eb_01krdgeqcxet5s7t44vh8rt9mg', [
            'headers' => [],
            'metadata' => [],
            'tags' => [],
        ]);

        self::assertSame('{"headers":{},"metadata":{},"tags":[]}', (string) $recording->lastRequest?->getBody());
    }

    public function testValidateClearsParametersWithAnEmptyArray(): void
    {
        [$bird, $recording] = $this->makeClient('{"resolution":{"template_id":"emt_01krdgeqcxet5s7t44vh8rt9mg","observed_version_id":"emv_01krdgeqcxet5s7t44vh8rt9mh","requested_language":"fr-CA","effective_language":"fr-CA","requirements_fingerprint":"contract-fingerprint"},"problems":[],"ready_for_admission":true,"unused_parameters":[]}');

        $bird->broadcasts->validate('eb_01krdgeqcxet5s7t44vh8rt9mg', [
            'template' => ['language' => 'fr-CA', 'parameters' => []],
        ]);

        self::assertSame('{"template":{"language":"fr-CA","parameters":{}}}', (string) $recording->lastRequest?->getBody());
    }
    public function testParameterOverridesKeepEveryMapObjectShaped(): void
    {
        [$bird, $recording] = $this->makeClient();
        $bird->broadcasts->update('eb_01krdgeqcxet5s7t44vh8rt9mg', [
            'template' => ['parameter_overrides' => ['it' => ['count' => 9007199254740995, 'empty' => ''], 'es' => []]],
        ]);
        self::assertSame('{"template":{"parameter_overrides":{"it":{"count":9007199254740995,"empty":""},"es":{}}}}', (string) $recording->lastRequest?->getBody());

        [$bird, $recording] = $this->makeClient();
        $bird->broadcasts->update('eb_01krdgeqcxet5s7t44vh8rt9mg', ['template' => ['parameter_overrides' => []]]);
        self::assertSame('{"template":{"parameter_overrides":{}}}', (string) $recording->lastRequest?->getBody());

        $overrides = new \stdClass();
        $overrides->es = [];
        $overrides->it = ['greeting' => 'Ciao'];
        [$bird, $recording] = $this->makeClient();
        $bird->broadcasts->update('eb_01krdgeqcxet5s7t44vh8rt9mg', ['template' => ['parameter_overrides' => $overrides]]);
        self::assertSame('{"template":{"parameter_overrides":{"es":{},"it":{"greeting":"Ciao"}}}}', (string) $recording->lastRequest?->getBody());

        [$bird, $recording] = $this->makeClient();
        $bird->broadcasts->create(template: 'emt_01krdgeqcxet5s7t44vh8rt9mg', parameterOverrides: $overrides);
        self::assertSame('{"template":{"id":"emt_01krdgeqcxet5s7t44vh8rt9mg","parameter_overrides":{"es":{},"it":{"greeting":"Ciao"}}}}', (string) $recording->lastRequest?->getBody());
    }

    public function testParameterBindingsKeepEveryMapObjectShaped(): void
    {
        $full = '{{ bird.contact.first_name }} {{ bird.contact.last_name }}';
        foreach (['update', 'validate', 'preview', 'test'] as $operation) {
            [$bird, $recording] = $this->makeClient();
            $params = ['template' => [
                'parameter_bindings' => ['full_name' => $full],
                'parameter_binding_overrides' => ['es' => ['full_name' => '{{ bird.contact.first_name }}'], 'fr' => []],
            ]];
            $bird->broadcasts->{$operation}('eb_01krdgeqcxet5s7t44vh8rt9mg', $params, new RequestOptions(idempotencyKey: 'bindings-' . $operation));
            self::assertSame(
                '{"template":{"parameter_bindings":{"full_name":"{{ bird.contact.first_name }} {{ bird.contact.last_name }}"},"parameter_binding_overrides":{"es":{"full_name":"{{ bird.contact.first_name }}"},"fr":{}}}}',
                (string) $recording->lastRequest?->getBody(),
                $operation,
            );

            [$bird, $recording] = $this->makeClient();
            $bird->broadcasts->{$operation}(
                'eb_01krdgeqcxet5s7t44vh8rt9mg',
                ['template' => ['parameter_bindings' => [], 'parameter_binding_overrides' => []]],
                new RequestOptions(idempotencyKey: 'bindings-clear-' . $operation),
            );
            self::assertSame('{"template":{"parameter_bindings":{},"parameter_binding_overrides":{}}}', (string) $recording->lastRequest?->getBody(), $operation);
        }

        [$bird, $recording] = $this->makeClient();
        $bird->broadcasts->create(template: 'emt_01krdgeqcxet5s7t44vh8rt9mg', parameterBindings: [], parameterBindingOverrides: ['es' => []]);
        self::assertSame('{"template":{"id":"emt_01krdgeqcxet5s7t44vh8rt9mg","parameter_bindings":{},"parameter_binding_overrides":{"es":{}}}}', (string) $recording->lastRequest?->getBody());

        [$bird, $recording] = $this->makeClient();
        $bird->broadcasts->create(template: 'emt_01krdgeqcxet5s7t44vh8rt9mg', parameterBindings: ['full_name' => $full]);
        self::assertSame('{"template":{"id":"emt_01krdgeqcxet5s7t44vh8rt9mg","parameter_bindings":{"full_name":"{{ bird.contact.first_name }} {{ bird.contact.last_name }}"}}}', (string) $recording->lastRequest?->getBody());
    }

    public function testCreateRefusesParameterBindingsWithoutATemplate(): void
    {
        $cases = [
            [['parameterBindings' => []], '$parameterBindings needs a $template'],
            [['parameterBindings' => ['full_name' => '{{ bird.contact.first_name }}']], '$parameterBindings needs a $template'],
            [['parameterBindingOverrides' => []], '$parameterBindingOverrides needs a $template'],
            [['parameters' => []], '$parameters needs a $template'],
            [['parameterOverrides' => [], 'parameterBindingOverrides' => []], '$parameterOverrides needs a $template'],
        ];
        foreach ($cases as [$arguments, $message]) {
            [$bird, $recording] = $this->makeClient();
            try {
                $bird->broadcasts->create(...$arguments);
                self::fail('Expected a needs-a-template error');
            } catch (\InvalidArgumentException $error) {
                self::assertStringStartsWith($message, $error->getMessage());
            }
            self::assertNull($recording->lastRequest);
        }
    }

    public function testBroadcastReadsParameterBindings(): void
    {
        [$bird] = $this->makeClient('{"id":"eb_01krdgeqcxet5s7t44vh8rt9mg","template":{"id":"emt_01krdgeqcxet5s7t44vh8rt9mg","parameter_bindings":{"full_name":"{{ bird.contact.first_name }}"},"parameter_binding_overrides":{"es":{"full_name":"{{ bird.contact.last_name }}"}}}}');

        $broadcast = $bird->broadcasts->update('eb_01krdgeqcxet5s7t44vh8rt9mg', []);
        $template = $broadcast->getTemplate();

        self::assertNotNull($template);
        self::assertSame(['full_name' => '{{ bird.contact.first_name }}'], self::toArray($template->getParameterBindings()));
        $overrides = self::toArray($template->getParameterBindingOverrides());
        self::assertSame(['full_name' => '{{ bird.contact.last_name }}'], self::toArray($overrides['es'] ?? null));
    }

    /** @return array<array-key, mixed> */
    private static function toArray(mixed $value): array
    {
        self::assertIsIterable($value);

        return $value instanceof \Traversable ? iterator_to_array($value) : (array) $value;
    }

    public function testMemberTestRequiresCallerIntentKey(): void
    {
        foreach ([null, new RequestOptions(idempotencyKey: '')] as $options) {
            [$bird, $recording] = $this->makeClient('{"id":"em_1"}');
            try {
                $bird->broadcasts->test('eb_01krdgeqcxet5s7t44vh8rt9mg', ['to' => 'member@example.com', 'preview_fingerprint' => 'matching'], $options);
                self::fail('Expected caller intent key error');
            } catch (\InvalidArgumentException $error) {
                self::assertStringContainsString('idempotency', $error->getMessage());
            }
            self::assertNull($recording->lastRequest);
        }
    }

    public function testSendSurfacesLiquidRefusalCodeAndLocalizedParam(): void
    {
        $body = '{"error":{"type":"validation_error","code":"E04104","message":"parameter value cannot contain Liquid","param":"/template/parameter_overrides/fr/greeting"}}';
        [$bird] = $this->makeClient($body, 422);

        try {
            $bird->broadcasts->send('eb_01krdgeqcxet5s7t44vh8rt9mg');
            self::fail('Expected ApiException for E04104 refusal');
        } catch (ApiException $error) {
            self::assertSame(422, $error->status);
            self::assertSame('validation_error', $error->type);
            self::assertSame('E04104', $error->errorCode);
            self::assertSame('/template/parameter_overrides/fr/greeting', $error->param);
        }
    }
}
