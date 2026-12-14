<?php
declare(strict_types=1);

function _new(mixed $val): object
{
    return (object) ['value' => $val];
}

function newWithSelf(callable $f): object
{
    $ref = (object) ['value' => null];
    $ref->value = $f($ref);
    return $ref;
}

function read(object $ref): mixed
{
    return $ref->value;
}

function modifyImpl(callable $f, object $ref): mixed
{
    $t = $f($ref->value);
    $ref->value = $t->state;
    return $t->value;
}

function write(mixed $val, object $ref): void
{
    $ref->value = $val;
}
