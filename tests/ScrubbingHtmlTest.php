<?php namespace ApprovalTests\Tests;

use ApprovalTests\Approvals;
use ApprovalTests\Options;
use ApprovalTests\Reporters\QuietReporter;
use ApprovalTests\Scrubbers\RegExScrubber;
use PHPUnit\Framework\TestCase;

class ScrubbingHtmlTest extends TestCase
{
    private function formWithRandomToken(): string
    {
        $token = bin2hex(random_bytes(16));
        return "<form method=\"post\">\n" .
            "  <input type=\"hidden\" name=\"_token\" value=\"$token\">\n" .
            "  <input type=\"submit\">\n" .
            "</form>\n";
    }

    # begin-snippet: scrub_csrf_token
    public function testScrubCsrfToken()
    {
        $html = $this->formWithRandomToken();
        $options = (new Options())->withScrubber(
            new RegExScrubber('/(name="_token" value=")[^"]+/', '$1<csrf_token>')
        );
        Approvals::verifyHtml($html, $options);
    }
    # end-snippet

    # begin-snippet: bare_reporter
    public function testBareReporterStillWorks()
    {
        $this->expectException(\Exception::class);
        Approvals::verifyHtml($this->formWithRandomToken(), new QuietReporter());
    }
    # end-snippet

    # begin-snippet: options_with_reporter
    public function testOptionsWithReporter()
    {
        $this->expectException(\Exception::class);
        $options = (new Options())->withReporter(new QuietReporter());
        Approvals::verifyHtml($this->formWithRandomToken(), $options);
    }
    # end-snippet
}
