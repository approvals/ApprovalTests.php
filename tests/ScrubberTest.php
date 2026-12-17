<?php namespace ApprovalTests\Tests;

use ApprovalTests\Approvals;
use ApprovalTests\Scrubbers\RegExScrubber;
use ApprovalTests\Scrubbers\Scrubbers;
use PHPUnit\Framework\TestCase;

class ScrubberTest extends TestCase
{
    private const TEXT = "a 11111111-2222-3333-4444-555555555555 b\n" .
        "c aaaaaaaa-bbbb-cccc-dddd-eeeeeeeeeeee d 11111111-2222-3333-4444-555555555555\n";

    # begin-snippet: scrub_guids
    public function testGuidNumbering()
    {
        Approvals::verifyString(Scrubbers::scrubGuid(self::TEXT));
    }
    # end-snippet

    # begin-snippet: regex_scrubber_string
    public function testRegExWithString()
    {
        Approvals::verifyString((new RegExScrubber('/\d+/', '#'))->scrub('a1 b22 c333'));
    }
    # end-snippet

    # begin-snippet: regex_scrubber_callable
    public function testRegExWithCallable()
    {
        $scrubber = new RegExScrubber('/token_\w+/', fn($n) => "token_$n");
        Approvals::verifyString($scrubber->scrub('token_x token_y token_x'));
    }
    # end-snippet

    # begin-snippet: scrub_all
    public function testScrubAllRunsInOrder()
    {
        $scrubber = Scrubbers::scrubAll(new RegExScrubber('/a/', 'b'), new RegExScrubber('/b/', 'c'));
        Approvals::verifyString($scrubber->scrub('aabb'));
    }
    # end-snippet

    # begin-snippet: remove_lines_containing
    public function testRemoveLinesContaining()
    {
        $scrubber = Scrubbers::removeLinesContaining('secret');
        Approvals::verifyString($scrubber->scrub("one\nsecret two\nthree"));
    }
    # end-snippet
}
