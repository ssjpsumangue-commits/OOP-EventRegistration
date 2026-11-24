<?php
namespace App\Domain;

use DomainException;
use InvalidArgumentException;

/** A small business object that protects the ticket quantity invariant. */
class TicketInventory
{
    public function __construct(private int $limit, private int $issued)
    {
        if ($limit < 0 || $issued < 0 || $issued > $limit) throw new InvalidArgumentException('Ticket inventory values must be within the available quantity.');
    }
    public function available(): int { return $this->limit - $this->issued; }
    public function reserve(): void
    {
        if ($this->available() < 1) throw new DomainException('This ticket type has sold out.');
        $this->issued++;
    }
}
