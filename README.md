# Doctrine Contracts

[![Build Status](https://github.com/siganushka/doctrine-contracts/actions/workflows/ci.yaml/badge.svg)](https://github.com/siganushka/doctrine-contracts/actions/workflows/ci.yaml)
[![Latest Stable Version](https://poser.pugx.org/siganushka/doctrine-contracts/v/stable)](https://packagist.org/packages/siganushka/doctrine-contracts)
[![Latest Unstable Version](https://poser.pugx.org/siganushka/doctrine-contracts/v/unstable)](https://packagist.org/packages/siganushka/doctrine-contracts)
[![License](https://poser.pugx.org/siganushka/doctrine-contracts/license)](https://packagist.org/packages/siganushka/doctrine-contracts)

A set of abstractions for doctrine.

### Installation

```bash
$ composer require siganushka/doctrine-contracts
```

### Interfaces & Traits

```
Siganushka\Contracts\Doctrine\SortableInterface
Siganushka\Contracts\Doctrine\SortableTrait

Siganushka\Contracts\Doctrine\VersionableInterface
Siganushka\Contracts\Doctrine\VersionableTrait

Siganushka\Contracts\Doctrine\EnableInterface
Siganushka\Contracts\Doctrine\EnableTrait

Siganushka\Contracts\Doctrine\ExpirableInterface
Siganushka\Contracts\Doctrine\ExpirableTrait

Siganushka\Contracts\Doctrine\CreatableInterface
Siganushka\Contracts\Doctrine\CreatableTrait

Siganushka\Contracts\Doctrine\UpdatableInterface
Siganushka\Contracts\Doctrine\UpdatableTrait

Siganushka\Contracts\Doctrine\TimestampableInterface
Siganushka\Contracts\Doctrine\TimestampableTrait

Siganushka\Contracts\Doctrine\DeletableInterface
Siganushka\Contracts\Doctrine\DeletableTrait
```

### Deprecated

```
Siganushka\Contracts\Doctrine\ResourceInterface
Siganushka\Contracts\Doctrine\ResourceTrait
```

Both will be removed in 2.0, declare the identifier directly within the entity instead.

### Tests

```bash
$ php tools/vendor/bin/simple-phpunit --testdox
```
