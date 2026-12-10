<?php

declare(strict_types=1);

namespace MessageBird\Tests;

use MessageBird\Exception\BirdException;
use MessageBird\SipUserToken;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The test vector the SIP users guide published, which the backend verifies. The
 * issue time is fixed through the private signAt, which sign() calls with time().
 */
final class SipUserTokenTest extends TestCase
{
    private const KEY = 'AAECAwQFBgcICQoLDA0ODxAREhMUFRYXGBkaGxwdHh8';
    private const SECRET = 'bsk_1_' . self::KEY;
    private const DOMAIN = '01kxp5bb9qf878642atrf0xy5r.trunk.eu1.sip.bird.com';

    public function testMatchesThePublishedVector(): void
    {
        $signAt = new \ReflectionMethod(SipUserToken::class, 'signAt');

        self::assertSame(
            [
                'wsUrl' => 'wss://webrtc.eu1.sip.bird.com/u',
                'sipUri' => 'sip:agent-1042@' . self::DOMAIN,
                'authId' => 'aiaac2yorsigwdu2ua',
                'password' => 'jEINv6Zx7rrz87_SW4mv',
                'expiresAt' => '2026-12-01T10:00:00.000Z',
            ],
            $signAt->invoke(null, self::SECRET, strtoupper(self::DOMAIN), 'AGENT-1042', 3600, 1796115600),
        );
    }

    /**
     * @return iterable<string, array{string, string, string, int}>
     */
    public static function invalidParams(): iterable
    {
        yield 'short secret' => ['too-short', self::DOMAIN, 'agent-1042', 3600];
        yield 'bare secret' => [self::KEY, self::DOMAIN, 'agent-1042', 3600];
        yield 'key number' => ['bsk_65536_' . self::KEY, self::DOMAIN, 'agent-1042', 3600];
        yield 'no key number' => ['bsk__' . self::KEY, self::DOMAIN, 'agent-1042', 3600];
        yield 'short lifetime' => [self::SECRET, self::DOMAIN, 'agent-1042', 299];
        yield 'long lifetime' => [self::SECRET, self::DOMAIN, 'agent-1042', 604801];
        yield 'not a trunk' => [self::SECRET, 'sip.example.com', 'agent-1042', 3600];
        yield 'no external ID' => [self::SECRET, self::DOMAIN, '', 3600];
        yield 'bad external ID' => [self::SECRET, self::DOMAIN, 'agent 1042', 3600];
        yield 'port' => [self::SECRET, self::DOMAIN . ':5061', 'agent-1042', 3600];
        yield 'no region' => [self::SECRET, 'abc.trunk.', 'agent-1042', 3600];
    }

    #[DataProvider('invalidParams')]
    public function testRefusesInvalidParams(
        string $secret,
        string $trunkDomain,
        string $externalId,
        int $lifetimeSeconds,
    ): void {
        $this->expectException(BirdException::class);
        SipUserToken::sign($secret, $trunkDomain, $externalId, $lifetimeSeconds);
    }
}
