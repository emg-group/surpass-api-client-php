<?php

namespace EmgSystems\SURPASS\Model;

use DateTime;

/**
 * Class LegislationContent
 *
 * @package EmgSystems\SURPASS\Model
 */
class LegislationContent
{
    /**
     * Unique identifier of the piece of legislation
     *
     * @var int
     * @identity
     */
    public $legislationId;

    /**
     * ISO 639 alpha-3 language code
     *
     * @var string
     * @identity
     */
    public $alpha3;

    /**
     * Name of the piece of legislation in the specified language
     *
     * @var string
     */
    public $name;

    /**
     * Comments about the piece of legislation in the specified language
     *
     * @var string
     */
    public $comments;

    /**
     * Timestamp of the record's last update
     *
     * @var DateTime
     * @suppressDml
     */
    public $updated;
}
