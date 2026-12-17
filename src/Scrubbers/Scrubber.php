<?php namespace ApprovalTests\Scrubbers;

interface Scrubber
{
    public function scrub(string $input): string;
}
