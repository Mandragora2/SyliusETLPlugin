<?php

declare(strict_types=1);

namespace Tests\BoutDeCode\SyliusETLPlugin\Unit\UI\Admin\State\Processor;

use BoutDeCode\ETLCoreBundle\Core\Domain\Factory\PipelineFactory;
use BoutDeCode\SyliusETLPlugin\Core\Infrastructure\Persistence\ORM\Entity\Pipeline;
use BoutDeCode\SyliusETLPlugin\Core\Infrastructure\Persistence\ORM\Entity\Workflow;
use BoutDeCode\SyliusETLPlugin\UI\Admin\State\Processor\CreatePipelineProcessor;
use Doctrine\Persistence\ManagerRegistry;
use PHPUnit\Framework\TestCase;
use Sylius\Resource\Context\Context;
use Sylius\Resource\Doctrine\Common\State\PersistProcessor;
use Sylius\Resource\Metadata\Create;

final class CreatePipelineProcessorTest extends TestCase
{
    public function testItKeepsTheScheduledDate(): void
    {
        $scheduledAt = new \DateTimeImmutable('2030-01-01 10:00:00');

        $pipeline = $this->process($scheduledAt);

        self::assertSame($scheduledAt, $pipeline->getScheduledAt());
    }

    public function testItLeavesThePipelineUnscheduledWithoutDate(): void
    {
        self::assertNull($this->process(null)->getScheduledAt());
    }

    private function process(?\DateTimeImmutable $scheduledAt): Pipeline
    {
        $submitted = new Pipeline();
        $submitted->setWorkflow(new Workflow());
        $submitted->setScheduledAt($scheduledAt);

        $factory = $this->createMock(PipelineFactory::class);
        $factory->method('createFromWorkflow')->willReturn(new Pipeline());

        // Without an object manager, PersistProcessor returns the data as is.
        $processor = new CreatePipelineProcessor(
            new PersistProcessor($this->createMock(ManagerRegistry::class)),
            $factory,
        );

        $result = $processor->process($submitted, new Create(), new Context());
        self::assertInstanceOf(Pipeline::class, $result);

        return $result;
    }
}
