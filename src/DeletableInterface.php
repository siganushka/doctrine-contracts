<?php

declare(strict_types=1);

namespace Siganushka\Contracts\Doctrine;

/**
 * Marks an entity as deleted with a flag instead of removing the row.
 *
 * Use it with caution, only on entities without associations. Known
 * limitations:
 *
 *  - Entities with unique indexes should include `deleted` in the composite
 *    index.
 *  - The flag defaults to the entity identifier, random values are used for
 *    non auto-increment or composite identifiers to avoid index conflicts on
 *    repeated deletion.
 *  - If the entity is referenced by other entities, reading it from the
 *    referencing side throws an `EntityNotFoundException` once it is flagged
 *    as deleted, so both sides should use the flag together.
 */
interface DeletableInterface
{
    public function getDeleted(): int;

    public function setDeleted(int $deleted): static;
}
