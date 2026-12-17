<?php namespace ApprovalTests\Scrubbers;

class NoOpScrubber implements Scrubber
{
    public function scrub(string $input): string
    {
        return $input;
    }
}
