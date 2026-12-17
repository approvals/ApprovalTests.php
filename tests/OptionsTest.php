<?php namespace ApprovalTests\Tests;

use ApprovalTests\Options;
use ApprovalTests\Reporters\DiffReporter;
use ApprovalTests\Reporters\QuietReporter;
use ApprovalTests\Scrubbers\RegExScrubber;
use PHPUnit\Framework\TestCase;

class OptionsTest extends TestCase
{
    public function testDefaultDoesNotScrub()
    {
        $this->assertSame('abc 123', (new Options())->scrub('abc 123'));
        $this->assertInstanceOf(DiffReporter::class, (new Options())->getReporter());
    }

    public function testWithScrubberIsImmutable()
    {
        $original = new Options();
        $scrubbing = $original->withScrubber(new RegExScrubber('/\d+/', '#'));
        $this->assertSame('abc #', $scrubbing->scrub('abc 123'));
        $this->assertSame('abc 123', $original->scrub('abc 123'));
    }

    public function testWithReporterKeepsScrubber()
    {
        $reporter = new QuietReporter();
        $options = (new Options())->withScrubber(new RegExScrubber('/\d+/', '#'))->withReporter($reporter);
        $this->assertSame($reporter, $options->getReporter());
        $this->assertSame('#', $options->scrub('42'));
    }
}
