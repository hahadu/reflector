<?php

namespace Hahadu\Reflector\Reflection\Type;

use Hahadu\Reflector\Reflection\Context;

class Collection extends \ArrayObject
{
    const OPERATOR_OR = '|';
    const OPERATOR_ARRAY = '[]';
    const OPERATOR_NAMESPACE = '\\';

    /** @var string[] List of recognized keywords */
    protected static array $keywords = [
        'string', 'int', 'integer', 'bool', 'boolean', 'float', 'double',
        'object', 'mixed', 'array', 'resource', 'void', 'null', 'scalar',
        'callback', 'callable', 'false', 'true', 'self', '$this', 'static',
    ];

    public function __construct(
        array $types = [],
        protected ?Context $context = null,
    ) {
        $this->context ??= new Context();

        foreach ($types as $type) {
            $this->add($type);
        }
    }

    public function getContext(): Context
    {
        return $this->context;
    }

    public function add(string $type): void
    {
        $type_parts = explode(self::OPERATOR_OR, $type);
        foreach ($type_parts as $part) {
            $expanded_type = $this->expand($part);
            if ($expanded_type) {
                $this[] = $expanded_type;
            }
        }
    }

    public function __toString(): string
    {
        return implode(self::OPERATOR_OR, $this->getArrayCopy());
    }

    protected function expand(string $type): string
    {
        $type = trim($type);
        if (!$type) {
            return '';
        }

        if ($this->isTypeAnArray($type)) {
            return $this->expand(substr($type, 0, -2)) . self::OPERATOR_ARRAY;
        }

        if ($this->isRelativeType($type) && !$this->isTypeAKeyword($type)) {
            $type_parts = explode(self::OPERATOR_NAMESPACE, $type, 2);

            $namespace_aliases = $this->context->getNamespaceAliases();
            if (!isset($namespace_aliases[$type_parts[0]]) &&
                !isset($namespace_aliases[strstr($type_parts[0], '::', true)])) {
                $namespace = $this->context->getNamespace();
                if ('' !== $namespace) {
                    $namespace .= self::OPERATOR_NAMESPACE;
                }
                return self::OPERATOR_NAMESPACE . $namespace . $type;
            }

            if (str_contains($type_parts[0], '::')) {
                $type_parts[] = strstr($type_parts[0], '::');
                $type_parts[0] = $namespace_aliases[strstr($type_parts[0], '::', true)];
                return implode('', $type_parts);
            }

            $type_parts[0] = $namespace_aliases[$type_parts[0]];
            $type = implode(self::OPERATOR_NAMESPACE, $type_parts);
        }

        return $type;
    }

    protected function isTypeAnArray(string $type): bool
    {
        return str_ends_with($type, self::OPERATOR_ARRAY);
    }

    protected function isTypeAKeyword(string $type): bool
    {
        return in_array(strtolower($type), static::$keywords, true);
    }

    protected function isRelativeType(string $type): bool
    {
        return !str_starts_with($type, self::OPERATOR_NAMESPACE)
            || $this->isTypeAKeyword($type);
    }
}
