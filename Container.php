<?php

class Container
{
    private $bindings = [];
    private $singletons = [];
    private $instances = [];

    public function singleton($abstract, $concrete): void
    {
        $this->singletons[$abstract] = $concrete;
    }

    public function bind(string $abstract, $concreate): void
    {
        $this->bindings[$abstract] = $concreate;
    }

    public function make(string $class)
    {

        if (isset($this->bindings[$class])) {
            $concreate = $this->bindings[$class];

            if ($concreate instanceof Closure) {
                return $concreate($this);
            }
            $class = $concreate;
        }

        $reflection = new ReflectionClass($class);

        $constructor = $reflection->getConstructor();

        if (!$constructor) {
            return new $class;
        }

        $dependencies = [];
        foreach ($constructor->getParameters() as $param) {
            $type = $param->getType();

            if (!$type) {
                throw new Exception("Cannot resolve dependency");
            }

            $dependencies[] = $this->make($param->getType()->getName());
        }
        return $reflection->newInstanceArgs($dependencies);
    }
}