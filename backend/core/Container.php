<?php

class Container 
{
    private array $bindings=[];

    public function bind($key,$resolver)
    {
        $this->bindings[$key]=$resolver;
    }

    public function resolve($key)
    {
        return $this->bindings[$key]($this);
    }
}
