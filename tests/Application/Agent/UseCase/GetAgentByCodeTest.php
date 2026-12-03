<?php

declare(strict_types=1);

namespace App\Tests\Application\Agent\UseCase;

use App\Application\Agent\Dto\AgentPromptData;
use App\Application\Agent\UseCase\GetAgentByCode;
use App\Tests\Fake\InMemoryAgentRepository;
use PHPUnit\Framework\TestCase;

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
        $agent = new AgentPromptData(
            agentId: 10,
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
