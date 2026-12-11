<?php

declare(strict_types=1);

namespace Doctrine\ORM\Query\Expr;

use InvalidArgumentException;

use function mb_strlen;
use function sprintf;
use function str_replace;

/**
 * Expression class for DQL LIKE / NOT LIKE comparisons, with an optional ESCAPE character.
 *
 * @link    www.doctrine-project.org
 */
class Like extends Comparison
{
    final public const LIKE     = 'LIKE';
    final public const NOT_LIKE = 'NOT LIKE';

    public function __construct(
        mixed $leftExpr,
        string $operator,
        mixed $rightExpr,
        protected string|null $escapeChar = null,
    ) {
        if ($escapeChar !== null && mb_strlen($escapeChar) !== 1) {
            throw new InvalidArgumentException(sprintf(
                'The LIKE escape character must be exactly one character, "%s" given.',
                $escapeChar,
            ));
        }

        parent::__construct($leftExpr, $operator, $rightExpr);
    }

    public function getEscapeChar(): string|null
    {
        return $this->escapeChar;
    }

    public function __toString(): string
    {
        $dql = parent::__toString();

        if ($this->escapeChar === null) {
            return $dql;
        }

        return $dql . " ESCAPE '" . str_replace("'", "''", $this->escapeChar) . "'";
    }
}
