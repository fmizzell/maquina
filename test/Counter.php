<?php

namespace Maquina\Tests;

class Counter
{
    private $counter = 0;

    public function increment()
    {
        $this->counter += 1;
    }

    private function decrease()
    {
        $this->counter -= 1;
    }

    public function getCounter()
    {
        return $this->counter;
    }
}
