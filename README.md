[![build](https://github.com/approvals/ApprovalTests.php/actions/workflows/build.yml/badge.svg)](https://github.com/approvals/ApprovalTests.php/actions/workflows/build.yml)

[![License](https://img.shields.io/badge/License-Apache%202.0-blue.svg)](https://opensource.org/licenses/Apache-2.0)

<!-- START doctoc generated TOC please keep comment here to allow auto update -->
<!-- DON'T EDIT THIS SECTION, INSTEAD RE-RUN doctoc TO UPDATE -->
**Table of Contents**  

- [ApprovalTests.PHP](#approvaltestsphp)
  - [What can it be used for?](#what-can-it-be-used-for)
  - [Installation](#installation)
  - [Video Tutorials](#video-tutorials)
  - [Podcasts](#podcasts)
  - [Examples](#examples)
  - [Approved File Artifacts](#approved-file-artifacts)
  - [More Info](#more-info)
  - [LICENSE](#license)
  - [Questions?](#questions)

<!-- END doctoc generated TOC please keep comment here to allow auto update -->

ApprovalTests.PHP
=================
Capturing Human Intelligence - ApprovalTests is an open source assertion/verification library to aid unit testing.

It is compatible with PHPUnit

What can it be used for?
---

Approval Tests can be used for verifying objects that require more than a simple assert. They also come prepackaged with utilities for some common scenarios including

- HashMaps & Collections
- Long Strings
- Log Files
- Xml
- Html
- Json (see [features](docs/features.md))
- Options and Scrubbers for generated values like CSRF tokens and GUIDs (see [features](docs/features.md#options))

Installation
---
It's on [Packagist](https://packagist.org/packages/approvals/approval-tests);
search for 'approval-tests'. If you're using Composer, you can add it as follows:

```sh
composer require --dev approvals/approval-tests
```

Supported PHP versions
---
- Current releases (`v0.2` and later) need PHP 8.0 or newer.
- `v0.1.x` supports PHP 7.1 and newer (`composer require --dev approvals/approval-tests:^0.1`).
- PHP 5.6 and 7.0 are not supported; Composer will refuse to install the package there.

Releases are tagged (for example `v0.1.0`), so this works with Composer's default `minimum-stability` of `stable`.

- `v0.1.x` is the last line without the PHP 8.0 requirement (it needs PHP 7.1+).
- `dev-Main` tracks the `Main` branch: `composer require --dev approvals/approval-tests dev-Main`

To run this project's own tests without installing PHP, use Docker (PHP 8.5):

```sh
docker build -t approvaltests-php .
docker run --rm approvaltests-php
```

[Video Tutorials](http://www.youtube.com/playlist?list=PLFBA98F47156EFAA9&feature=view_all)
---

You can watch a bunch of short videos on getting started and [using ApprovalTests](http://www.youtube.com/playlist?list=PLFBA98F47156EFAA9&feature=view_all) at YouTube.
These cover approval tests in Java and .NET, but the same concepts apply.

Podcasts
---
If you prefer auditory learning, you might enjoy the following podcast (Note: Some of these talk about the .Net and Java side)

- [Hanselminutes](http://www.hanselminutes.com/360/approval-tests-with-llewellyn-falco)
- [Herding Code](http://www.developerfusion.com/media/122649/herding-code-117-llewellyn-falcon-on-approval-tests/)



Examples
---
ApprovalTests eats it own dogfood, so the best examples are in the source code itself.

None the less,  Here's a quick look at some
[Sample Code](https://github.com/approvals/ApprovalTests.php/blob/9ce5bbd043ea2720bdfe5bbdf25f23a225329485/tests/ApprovalTest.php#L8)

<!-- snippet: array_example -->
<a id='snippet-array_example'></a>
```php
class ApprovalTest extends TestCase
{
    public function testVerifyArray()
    {
        $list = ['zero', 'one', 'two', 'three', 'four', 'five'];
        Approvals::verifyList($list);
    }
```
<sup><a href='/tests/ApprovalTest.php#L8-L16' title='Snippet source file'>snippet source</a> | <a href='#snippet-array_example' title='Start of snippet'>anchor</a></sup>
<!-- endSnippet -->

Will Produce a File

<!-- snippet: tests/approvals/ApprovalTest.testVerifyArray.approved.txt -->
<a id='snippet-tests/approvals/ApprovalTest.testVerifyArray.approved.txt'></a>
```txt
[0] -> zero
[1] -> one
[2] -> two
[3] -> three
[4] -> four
[5] -> five
```
<sup><a href='/tests/approvals/ApprovalTest.testVerifyArray.approved.txt#L1-L6' title='Snippet source file'>snippet source</a> | <a href='#snippet-tests/approvals/ApprovalTest.testVerifyArray.approved.txt' title='Start of snippet'>anchor</a></sup>
<!-- endSnippet -->

Simply rename this to ApprovalTest.testVerifyArray.approved.txt and the test will now pass.

Generated values (CSRF tokens, GUIDs) can be scrubbed with `Options`:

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

See [features](docs/features.md#options) for `Options`, `RegExScrubber`, `GuidScrubber` and `Scrubbers`.

Approved File Artifacts
---

The `*.approved.*` files must be checked into source your source control.
This can be an issue with git as it will change the line endings.
The suggested fix is to add
`*.approved.* binary` to your `.gitattributes`

More Info
---

- [Website](https://approvaltests.com/)
- [Blog](http://blog.approvaltests.org/)
- [Getting Started Doc](https://github.com/approvals/ApprovalTests.Java/blob/master/approvaltests/docs/tutorials/GettingStarted.md)


## LICENSE
[Apache 2.0 License](https://github.com/approvals/ApprovalTests.php/blob/Main/LICENSE)


Questions?
---

twitter: [@LlewellynFalco](https://twitter.com/#!/llewellynfalco) or [@notthatjoshkel](https://twitter.com/notthatjoshkel) or #ApprovalTests
