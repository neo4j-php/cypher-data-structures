<?php

declare(strict_types=1);

namespace Syndesi\CypherDataStructures\Type;

use Syndesi\CypherDataStructures\Contract\NodeInterface;
use Syndesi\CypherDataStructures\Contract\RelationInterface;
use Syndesi\CypherDataStructures\Helper\ToStringHelper;
use Syndesi\CypherDataStructures\Trait\IdentifiersTrait;

/**
 * @psalm-suppress PropertyNotSetInConstructor
 */
class Relation implements RelationInterface
{
    use IdentifiersTrait;

    private ?NodeInterface $startNode = null;

    private ?NodeInterface $endNode = null;

    private ?string $type = null;

    public function __toString()
    {
        return ToStringHelper::relationToString($this);
    }

    #[\Override]
    public function getStartNode(): ?NodeInterface
    {
        return $this->startNode;
    }

    #[\Override]
    public function setStartNode(?NodeInterface $node): self
    {
        $this->startNode = $node;

        return $this;
    }

    #[\Override]
    public function getEndNode(): ?NodeInterface
    {
        return $this->endNode;
    }

    #[\Override]
    public function setEndNode(?NodeInterface $node): self
    {
        $this->endNode = $node;

        return $this;
    }

    #[\Override]
    public function getType(): ?string
    {
        return $this->type;
    }

    #[\Override]
    public function setType(?string $type): self
    {
        $this->type = $type;

        return $this;
    }

    #[\Override]
    public function isEqualTo(mixed $element): bool
    {
        if (!$element instanceof RelationInterface) {
            return false;
        }

        return ToStringHelper::relationToString($this, identifying: true) === ToStringHelper::relationToString($element, identifying: true);
    }
}
