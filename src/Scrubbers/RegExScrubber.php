<?php namespace ApprovalTests\Scrubbers;

/**
 * Replaces every match of a regex. The replacement is a string, or a callable
 * receiving the 1-based number of the distinct matched value (the same value always gets the same number).
 */
class RegExScrubber implements Scrubber
{
    private string $pattern;
    /** @var string|callable */
    private $replacement;

    public function __construct(string $pattern, $replacement)
    {
        $this->pattern = $pattern;
        $this->replacement = $replacement;
    }

    public function scrub(string $input): string
    {
        if (!is_callable($this->replacement)) {
            return preg_replace($this->pattern, $this->replacement, $input);
        }
        $seen = [];
        return preg_replace_callback($this->pattern, function ($match) use (&$seen) {
            $value = $match[0];
            if (!isset($seen[$value])) {
                $seen[$value] = count($seen) + 1;
            }
            return ($this->replacement)($seen[$value]);
        }, $input);
    }
}
