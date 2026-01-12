<?php

namespace EmgSystems\SURPASS\Model;

use DateTime;

/**
 * Class Legislation
 *
 * @package EmgSystems\SURPASS\Model
 */
class Legislation
{
    /**
     * Auto-incremented unique identifier of the piece of legislation
     *
     * @var int
     * @identity
     */
    public $legislationId;

    /**
     * Type of the piece of legislation
     *
     * @var string(legislation|directive|decision|recommendation|opinion)
     */
    public $type;

    /**
     * Absolute URL to the piece of legislation
     *
     * @var string
     */
    public $url;

    /**
     * Geographic scope of the piece of legislation
     *
     * @var string(EU|DEU|ESP|FRA|HUN)
     */
    public $scope;

    /**
     * Status of the piece of legislation
     *
     * @var int
     */
    public $statusToDateId;

    /**
     * Date of the data entry's last revision
     *
     * @var DateTime
     */
    public $revisionDate;

    /**
     * Name of the piece of legislation
     *
     * @var string
     * @suppressDml
     */
    public $name;

    /**
     * Status of the piece of legislation
     *
     * @var string
     * @suppressDml
     */
    public $statusToDate;

    /**
     * Comments about the piece of legislation
     *
     * @var string
     * @suppressDml
     */
    public $comments;

    /**
     * Timestamp of the record creation
     *
     * @var DateTime
     * @suppressDml
     */
    public $created;

    /**
     * Timestamp of the record's last update
     *
     * @var DateTime
     * @suppressDml
     */
    public $updated;

    /**
     * @var string
     * @suppressDml
     */
    public $alpha3;

    /**
     * Translatable content
     *
     * @var LegislationContent[]
     * @suppressDml
     */
    public $content;
}
