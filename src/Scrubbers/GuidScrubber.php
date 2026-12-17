<?php namespace ApprovalTests\Scrubbers;

class GuidScrubber extends RegExScrubber
{
    public function __construct()
    {
        parent::__construct(
            '/[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}/',
            fn($n) => 'guid_' . $n
        );
    }
}
