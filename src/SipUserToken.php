<?php

declare(strict_types=1);

namespace MessageBird;

use MessageBird\Exception\BirdException;

/**
 * Signs SIP user token credentials for browsers and apps. It is pure crypto: no
 * request is sent, so sign as many as you like. Sign only for an end user your
 * backend has authenticated, with the external ID taken from your own session,
 * because anyone holding the secret can sign for any external ID.
 *
 * ```php
 * $credential = SipUserToken::sign(
 *     secret: getenv('BIRD_SIP_SIGNING_KEY_SECRET'),
 *     keyNumber: 1,
 *     trunkDomain: '01kxp5bb9qf878642atrf0xy5r.trunk.eu1.sip.bird.com',
 *     externalId: 'agent-1042',
 *     lifetimeSeconds: 3600,
 * );
 * header('Content-Type: application/json');
 * echo json_encode($credential);
 * ```
 */
final class SipUserToken
{
    private const BASE32 = 'abcdefghijklmnopqrstuvwxyz234567';

    /**
     * @param string $secret the trunk signing key's 43-character base64url secret
     * @param int $keyNumber the signing key's `key_number`
     * @param string $trunkDomain the trunk's SIP domain, such as `<id>.trunk.eu1.sip.bird.com`
     * @param string $externalId the SIP user's external ID; Bird creates the SIP user on its first registration.
     *   It is signed in lowercase, so IDs that differ only by case are one SIP user: name it in lowercase everywhere else, such as in routing data
     * @param int $lifetimeSeconds from 300 to 604800
     *
     * @return array{wsUrl: string, sipUri: string, authId: string, password: string, expiresAt: string}
     *   what a browser or app connects to the WebRTC edge with: return it to the client as JSON
     */
    public static function sign(
        #[\SensitiveParameter] string $secret,
        int $keyNumber,
        string $trunkDomain,
        string $externalId,
        int $lifetimeSeconds = 3600,
    ): array {
        return self::signAt($secret, $keyNumber, $trunkDomain, $externalId, $lifetimeSeconds, time());
    }

    /**
     * @return array{wsUrl: string, sipUri: string, authId: string, password: string, expiresAt: string}
     */
    private static function signAt(
        #[\SensitiveParameter] string $secret,
        int $keyNumber,
        string $trunkDomain,
        string $externalId,
        int $lifetimeSeconds,
        int $issuedAt,
    ): array {
        if ($keyNumber < 0 || $keyNumber > 65535) {
            throw new BirdException('keyNumber must be from 0 to 65535.');
        }
        if ($lifetimeSeconds < 300 || $lifetimeSeconds > 604800) {
            throw new BirdException('lifetimeSeconds must be from 300 to 604800.');
        }
        // Bird lowercases the SIP username before checking the password, so sign the lowercase form.
        $externalId = strtolower($externalId);
        if (preg_match('/^[a-z0-9][a-z0-9._-]{0,63}$/D', $externalId) !== 1) {
            throw new BirdException("externalId must be 1 to 64 letters, digits, '.', '_' or '-', starting with a letter or digit.");
        }
        $domain = strtolower($trunkDomain);
        if (preg_match('/^[a-z0-9-]+\.trunk\.([a-z0-9-]+(?:\.[a-z0-9-]+)+)$/D', $domain, $match) !== 1) {
            throw new BirdException("trunkDomain must be a trunk's SIP domain, like <id>.trunk.eu1.sip.bird.com.");
        }
        $datacenter = $match[1];
        $key = preg_match('/^[A-Za-z0-9_-]{43}$/', $secret) === 1
            ? base64_decode(strtr($secret, '-_', '+/') . '=', true)
            : false;
        if ($key === false || strlen($key) !== 32) {
            throw new BirdException("secret must be the signing key's 43-character base64url secret.");
        }

        $expiresAt = $issuedAt + $lifetimeSeconds;
        $authId = self::base32(pack('CnNN', 2, $keyNumber, $issuedAt, $expiresAt));
        $mac = hash_hmac('sha256', "{$domain}:{$externalId}:{$authId}", $key, true);

        return [
            // The trunk's datacenter is the label after ".trunk."; its edge is webrtc.<datacenter>.
            'wsUrl' => "wss://webrtc.{$datacenter}/u",
            'sipUri' => "sip:{$externalId}@{$domain}",
            'authId' => $authId,
            'password' => rtrim(strtr(base64_encode(substr($mac, 0, 15)), '+/', '-_'), '='),
            'expiresAt' => gmdate('Y-m-d\TH:i:s.000\Z', $expiresAt),
        ];
    }

    private static function base32(string $bytes): string
    {
        $bits = 0;
        $value = 0;
        $out = '';
        foreach (str_split($bytes) as $byte) {
            $value = (($value << 8) | ord($byte)) & 0xFFFF;
            $bits += 8;
            while ($bits >= 5) {
                $out .= self::BASE32[($value >> ($bits - 5)) & 31];
                $bits -= 5;
            }
        }
        if ($bits > 0) {
            $out .= self::BASE32[($value << (5 - $bits)) & 31];
        }

        return $out;
    }
}
