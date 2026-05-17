<?php

namespace Hahadu\Reflector\Reflection;

class Context
{
    /** @var array<string,string> Namespace alias list => Fully Qualified Namespace. */
    protected array $namespace_aliases = [];

    public function __construct(
        protected string $namespace = '',
        array $namespace_aliases = [],
        protected string $lsen = '',
    ) {
        if (!empty($namespace)) {
            $this->setNamespace($namespace);
        }
        $this->setNamespaceAliases($namespace_aliases);
    }

    public function getNamespace(): string
    {
        return $this->namespace;
    }

    /** @return array<string,string> */
    public function getNamespaceAliases(): array
    {
        return $this->namespace_aliases;
    }

    public function getLSEN(): string
    {
        return $this->lsen;
    }

    public function setNamespace(string $namespace): static
    {
        if ('global' !== $namespace && 'default' !== $namespace) {
            $this->namespace = trim($namespace, '\\');
        } else {
            $this->namespace = '';
        }
        return $this;
    }

    public function setNamespaceAliases(array $namespace_aliases): static
    {
        $this->namespace_aliases = [];
        foreach ($namespace_aliases as $alias => $fqnn) {
            $this->setNamespaceAlias($alias, $fqnn);
        }
        return $this;
    }

    public function setNamespaceAlias(string $alias, string $fqnn): static
    {
        $this->namespace_aliases[$alias] = '\\' . trim($fqnn, '\\');
        return $this;
    }

    public function setLSEN(string $lsen): static
    {
        $this->lsen = $lsen;
        return $this;
    }
}
