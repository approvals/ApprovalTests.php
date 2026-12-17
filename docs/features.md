# Features

## Verifying Objects as JSON

If you need a nice way of printing objects, JSON works very well.

*Note*: ApprovalTests will sort your fields alphabetically so that you have consistency in your JSON.

Here's an example.

<!-- snippet: verify_as_json -->
<a id='snippet-verify_as_json'></a>
```php
public function testVerifyAsJson()
{
    $obj = [
        "color" => "black",
        "category" => "hue",
        "type" => "primary",
        "code" => [
            "rgba" => [255, 255, 255, 1],
            "hex" => "#000",
        ]
    ];
    Approvals::verifyAsJson($obj);
}
```
<sup><a href='/tests/ApprovalTest.php#L44-L58' title='Snippet source file'>snippet source</a> | <a href='#snippet-verify_as_json' title='Start of snippet'>anchor</a></sup>
<!-- endSnippet -->

will create the approved file

<!-- snippet: tests/approvals/ApprovalTest.testVerifyAsJson.approved.txt -->
<a id='snippet-tests/approvals/ApprovalTest.testVerifyAsJson.approved.txt'></a>
```txt
{
    "category": "hue",
    "code": {
        "hex": "#000",
        "rgba": [
            255,
            255,
            255,
            1
        ]
    },
    "color": "black",
    "type": "primary"
}
```
<sup><a href='/tests/approvals/ApprovalTest.testVerifyAsJson.approved.txt#L1-L14' title='Snippet source file'>snippet source</a> | <a href='#snippet-tests/approvals/ApprovalTest.testVerifyAsJson.approved.txt' title='Start of snippet'>anchor</a></sup>
<!-- endSnippet -->

## Options

Every `verify*` method (`Approvals` and `CombinationApprovals`) takes an optional last parameter, `Options|Reporter|null`. With nothing passed you get `new Options()`: no scrubbing and the default `DiffReporter`. `Options` is immutable: each `with*` method returns a new `Options`.

- `withReporter(Reporter)`: choose the reporter used when the result does not match.
- `withScrubber(Scrubber)`: scrub the received text before it is compared.

Passing a bare `Reporter` still works and is the same as `(new Options())->withReporter($reporter)`.

<!-- snippet: options_with_reporter -->
<a id='snippet-options_with_reporter'></a>
```php
    public function testOptionsWithReporter()
    {
        $this->expectException(\Exception::class);
        $options = (new Options())->withReporter(new QuietReporter());
        Approvals::verifyHtml($this->formWithRandomToken(), $options);
    }
```
<sup><a href='/tests/ScrubbingHtmlTest.php#L39-L46' title='Snippet source file'>snippet source</a> | <a href='#snippet-options_with_reporter' title='Start of snippet'>anchor</a></sup>
<!-- endSnippet -->

<!-- snippet: bare_reporter -->
<a id='snippet-bare_reporter'></a>
```php
    public function testBareReporterStillWorks()
    {
        $this->expectException(\Exception::class);
        Approvals::verifyHtml($this->formWithRandomToken(), new QuietReporter());
    }
```
<sup><a href='/tests/ScrubbingHtmlTest.php#L31-L37' title='Snippet source file'>snippet source</a> | <a href='#snippet-bare_reporter' title='Start of snippet'>anchor</a></sup>
<!-- endSnippet -->

## Scrubbing generated values

Some output changes on every run, like a CSRF token in a form or a GUID. Pass an `Options` with a scrubber and the received text is scrubbed before it is compared, so the approved file holds a stable placeholder. This is the case from issue #7: verifying HTML that contains a form with a CSRF token.

<!-- snippet: scrub_csrf_token -->
<a id='snippet-scrub_csrf_token'></a>
```php
    public function testScrubCsrfToken()
    {
        $html = $this->formWithRandomToken();
        $options = (new Options())->withScrubber(
            new RegExScrubber('/(name="_token" value=")[^"]+/', '$1<csrf_token>')
        );
        Approvals::verifyHtml($html, $options);
    }
```
<sup><a href='/tests/ScrubbingHtmlTest.php#L20-L29' title='Snippet source file'>snippet source</a> | <a href='#snippet-scrub_csrf_token' title='Start of snippet'>anchor</a></sup>
<!-- endSnippet -->

### RegExScrubber

Replaces every match of a regular expression. The replacement is a string (which can use `$1` groups):

<!-- snippet: regex_scrubber_string -->
<a id='snippet-regex_scrubber_string'></a>
```php
    public function testRegExWithString()
    {
        Approvals::verifyString((new RegExScrubber('/\d+/', '#'))->scrub('a1 b22 c333'));
    }
```
<sup><a href='/tests/ScrubberTest.php#L20-L25' title='Snippet source file'>snippet source</a> | <a href='#snippet-regex_scrubber_string' title='Start of snippet'>anchor</a></sup>
<!-- endSnippet -->

or a callable that receives the 1-based number of the distinct matched value, so the same value always gets the same number:

<!-- snippet: regex_scrubber_callable -->
<a id='snippet-regex_scrubber_callable'></a>
```php
    public function testRegExWithCallable()
    {
        $scrubber = new RegExScrubber('/token_\w+/', fn($n) => "token_$n");
        Approvals::verifyString($scrubber->scrub('token_x token_y token_x'));
    }
```
<sup><a href='/tests/ScrubberTest.php#L27-L33' title='Snippet source file'>snippet source</a> | <a href='#snippet-regex_scrubber_callable' title='Start of snippet'>anchor</a></sup>
<!-- endSnippet -->

### GuidScrubber

Replaces GUIDs with `guid_1`, `guid_2`, ... Repeated GUIDs reuse their number. `Scrubbers::scrubGuid($text)` is a shortcut.

<!-- snippet: scrub_guids -->
<a id='snippet-scrub_guids'></a>
```php
    public function testGuidNumbering()
    {
        Approvals::verifyString(Scrubbers::scrubGuid(self::TEXT));
    }
```
<sup><a href='/tests/ScrubberTest.php#L13-L18' title='Snippet source file'>snippet source</a> | <a href='#snippet-scrub_guids' title='Start of snippet'>anchor</a></sup>
<!-- endSnippet -->

### Scrubbers helpers

`Scrubbers::scrubAll($one, ...$others)` runs scrubbers in order:

<!-- snippet: scrub_all -->
<a id='snippet-scrub_all'></a>
```php
    public function testScrubAllRunsInOrder()
    {
        $scrubber = Scrubbers::scrubAll(new RegExScrubber('/a/', 'b'), new RegExScrubber('/b/', 'c'));
        Approvals::verifyString($scrubber->scrub('aabb'));
    }
```
<sup><a href='/tests/ScrubberTest.php#L35-L41' title='Snippet source file'>snippet source</a> | <a href='#snippet-scrub_all' title='Start of snippet'>anchor</a></sup>
<!-- endSnippet -->

`Scrubbers::removeLinesContaining($text)` drops every line that contains the text:

<!-- snippet: remove_lines_containing -->
<a id='snippet-remove_lines_containing'></a>
```php
    public function testRemoveLinesContaining()
    {
        $scrubber = Scrubbers::removeLinesContaining('secret');
        Approvals::verifyString($scrubber->scrub("one\nsecret two\nthree"));
    }
```
<sup><a href='/tests/ScrubberTest.php#L43-L49' title='Snippet source file'>snippet source</a> | <a href='#snippet-remove_lines_containing' title='Start of snippet'>anchor</a></sup>
<!-- endSnippet -->
