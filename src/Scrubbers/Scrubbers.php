<?php namespace ApprovalTests\Scrubbers;

class Scrubbers
{
    public static function scrubGuid(string $input): string
    {
        return (new GuidScrubber())->scrub($input);
    }

    public static function scrubAll(Scrubber $one, Scrubber ...$others): Scrubber
    {
        return new MultiScrubber($one, ...$others);
    }

    public static function removeLinesContaining(string $text): Scrubber
    {
        return new CallableScrubber(function (string $input) use ($text) {
            $kept = array_filter(
                preg_split('/\r?\n/', $input),
                fn($line) => strpos($line, $text) === false
            );
            return implode("\n", $kept);
        });
    }
}
