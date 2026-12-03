<?php

declare(strict_types=1);

namespace App\Tests\Application\Agent\UseCase;

use App\Application\Agent\UseCase\GetAgentByCode;
use App\Domain\Agent\Agent;
use App\Tests\Fake\InMemoryAgentRepository;
use PHPUnit\Framework\TestCase;

/**
 * TEST DE CAS D'USAGE : GetAgentByCode, sans base ni réseau.
 *
 * Le cas d'usage reçoit un faux en mémoire à la place du vrai repository :
 * c'est possible parce qu'il ne dépend que du port (une interface).
 */
final class GetAgentByCodeTest extends TestCase
{
    private InMemoryAgentRepository $agents;
    private GetAgentByCode $useCase;

    protected function setUp(): void
    {
        $this->agents = new InMemoryAgentRepository();
        $this->useCase = new GetAgentByCode($this->agents);
    }

    public function testReturnsTheAgentOfTheCode(): void
    {
        $agent = new Agent(
            id: 10,
            name: 'Agent 10',
            jobs: [],
            personalities: [],
            rules: [],
            contexts: [],
        );
        $this->agents->add('dev', $agent);

        self::assertSame($agent, $this->useCase->execute('dev'));
    }

    public function testReturnsNullForAnUnknownCode(): void
    {
        self::assertNull($this->useCase->execute('inconnu'));
    }
}
