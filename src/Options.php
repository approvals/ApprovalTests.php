<?php namespace ApprovalTests;

use ApprovalTests\Reporters\DiffReporter;
use ApprovalTests\Reporters\Reporter;
use ApprovalTests\Scrubbers\NoOpScrubber;
use ApprovalTests\Scrubbers\Scrubber;

/**
 * Immutable settings for a verify call; each with* method returns a new Options.
 */
class Options
{
    private Scrubber $scrubber;
    private ?Reporter $reporter = null;

    public function __construct()
    {
        $this->scrubber = new NoOpScrubber();
    }

    public function withScrubber(Scrubber $scrubber): Options
    {
        $copy = clone $this;
        $copy->scrubber = $scrubber;
        return $copy;
    }

    public function scrub(string $input): string
    {
        return $this->scrubber->scrub($input);
    }

    public function withReporter(Reporter $reporter): Options
    {
        $copy = clone $this;
        $copy->reporter = $reporter;
        return $copy;
    }

    public function getReporter(): Reporter
    {
        return $this->reporter ?? new DiffReporter();
    }
}
