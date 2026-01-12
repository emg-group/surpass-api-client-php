<?php

namespace EmgSystems\SURPASS\Model;

use DateTime;

class ToolContent
{
    /**
     * @identity
     * @var int
     */
    public $ssrbdId;

    /**
     * @identity
     * @var string
     */
    public $alpha3;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $interoperability;

    /**
     * @var DateTime
     */
    public $updated;
}
