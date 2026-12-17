<?php namespace ApprovalTests\Scrubbers;

class CallableScrubber implements Scrubber
{
    /** @var callable */
    private $callable;

    public function __construct(callable $callable)
    {
        $this->callable = $callable;
    }

    public function scrub(string $input): string
    {
        return ($this->callable)($input);
    }
}
