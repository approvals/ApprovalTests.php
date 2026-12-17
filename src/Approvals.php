<?php namespace ApprovalTests;

use ApprovalTests\Reporters\DiffReporter;
use ApprovalTests\Writers\Writer;
use ApprovalTests\Writers\TextWriter;
use ApprovalTests\Reporters\Reporter;
use ApprovalTests\Namers\PHPUnitNamer;
use ApprovalTests\Namers\Namer;
use PHPUnit\Framework\Assert;

// Last parameter of the verify methods: Options|Reporter|null. A bare Reporter is wrapped in Options.

class Approvals
{
    public static function verifyString($received, Options|Reporter|null $options = null)
    {
        self::verifyStringWithFileExtension($received, 'txt', $options);
    }

    public static function verifyStringWithFileExtension($received, $extensionWithoutDot, Options|Reporter|null $options = null)
    {
        $options = self::toOptions($options);
        self::verify(new TextWriter($options->scrub((string)$received), $extensionWithoutDot), new PHPUnitNamer(), $options);
    }

    private static function toOptions(Options|Reporter|null $optionsOrReporter): Options
    {
        if ($optionsOrReporter instanceof Options) {
            return $optionsOrReporter;
        }
        $options = new Options();
        return $optionsOrReporter === null ? $options : $options->withReporter($optionsOrReporter);
    }

    public static function getReporter()
    {
        return new DiffReporter();
    }

    /**
     * Perform the approval test by comparing the contents of one file to another
     */
    public static function verify(Writer $writer, Namer $namer, Options|Reporter|null $options = null)
    {
        self::satisfyPHPUnitRequirementForAssert();
        $reporter = self::toOptions($options)->getReporter();

        $extension = $writer->getExtensionWithoutDot();
        $approvedFilename = $namer->getApprovedFile($extension);
        if (!file_exists($approvedFilename)) {
          $writer->writeEmpty(
            $namer->getApprovedFile($extension),
            $namer->getApprovalsDirectory());
        }

        $receivedFilename = $writer->write(
          $namer->getReceivedFile($extension),
          $namer->getApprovalsDirectory());

        $matching = FileApprover::checkFiles($approvedFilename, $receivedFilename);

        if ($matching) {
            $writer->delete($receivedFilename);
        }
        else {
            $reporter->report($approvedFilename, $receivedFilename);
            throw new ApprovalMismatchException($approvedFilename, $receivedFilename);
        }
    }

    public static function verifyTransformedList(array $list, $callbackObject, $methodName, Options|Reporter|null $options = null)
    {
        $string = '';
        foreach ($list as $item) {
            $string .= $item . ' -> ' . $callbackObject->$methodName($item) . "\n";
        }
        self::verifyString($string, $options);
    }

    public static function verifyList(array $list, Options|Reporter|null $options = null)
    {
        $string = '';
        foreach ($list as $key => $item) {
            $string .= '[' . $key . '] -> ' . $item . "\n";
        }
        self::verifyString($string, $options);
    }

    public static function verifyHtml($html, Options|Reporter|null $options = null)
    {
        self::verifyStringWithFileExtension($html, 'html', $options);
    }

    /**
     * @param $received
     * @deprecated Use verifyString instead.
     */
    public static function approveString($received)
    {
        self::verifyString($received);
    }

    /**
     * @param array $list
     * @deprecated Use verifyList instead.
     */
    public static function approveList(array $list)
    {
        self::verifyList($list);
    }

    /**
     * @param $html
     * @deprecated Use verifyHtml instead.
     */
    public static function approveHtml($html)
    {
        self::verifyHtml($html);
    }

    /**
     * @param mixed $data
     * @param Options|Reporter|null $options
     * @throws ApprovalMismatchException
     */
    public static function verifyAsJson($data, Options|Reporter|null $options = null)
    {
        $json = json_encode(SortingUtil::orderFieldNamesAlphabetically($data), JSON_PRETTY_PRINT);
        self::verifyStringWithFileExtension($json, 'json', $options);
    }

    private static function satisfyPHPUnitRequirementForAssert()
    {
        Assert::assertTrue(true);
    }
}
