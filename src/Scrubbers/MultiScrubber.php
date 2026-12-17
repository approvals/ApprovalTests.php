<?php namespace ApprovalTests\Scrubbers;

class MultiScrubber implements Scrubber
{
    /** @var Scrubber[] */
    private array $scrubbers;

    public function __construct(Scrubber ...$scrubbers)
    {
        $this->scrubbers = $scrubbers;
    }

    public function scrub(string $input): string
    {
        foreach ($this->scrubbers as $scrubber) {
            $input = $scrubber->scrub($input);
        }
        return $input;
    }
}
