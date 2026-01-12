<?php

namespace EmgSystems\SURPASS\Model;

use DateTime;

class Tool
{
    /**
     * The SSRBD tool identifier
     * @identity
     * @var int
     */
    public $ssrbdId;

    /**
     * Universally unique identifier
     * @var string
     */
    public $uuid;

    /**
     * The tool code
     * @var string
     */
    public $code;

    /**
     * Owner of the tool
     * @var string
     */
    public $owner;

    /**
     * Data source of the tool
     * @var string
     */
    public $source;

    /**
     * Organisation type
     * @var string
     */
    public $organisationType;

    /**
     * Status of the assessment
     * @var string
     */
    public $stateOfAssessment;

    /**
     *
     * @var string
     */
    public $method;

    /**
     * @var string
     */
    public $subscriptionType;

    /**
     * @var string
     */
    public $typeOfSsbdAssessment;

    /**
     * @var string
     */
    public $plasticSpecificityType;

    /**
     * @var string
     */
    public $requiredLevelOfExpertise;

    /**
     * @var float
     */
    public $transparency;

    /**
     * @var float
     */
    public $devKnowledgeAndCommunication;

    /**
     * @var float
     */
    public $publicDescription;

    /**
     * @var float
     */
    public $strengthAndLimitations;

    /**
     * @var float
     */
    public $reliability;

    /**
     * @var float
     */
    public $testingAndValidation;

    /**
     * @var float
     */
    public $peerReview;

    /**
     * @var float
     */
    public $dataQuality;

    /**
     * @var float
     */
    public $userVariabilityAndDecisionMaking;

    /**
     * @var float
     */
    public $uncertaintyAnalysis;

    /**
     * @var float
     */
    public $collaborativeEffort;

    /**
     * @var float
     */
    public $accessibility;

    /**
     * @var float
     */
    public $qualityGuidanceMaterial;

    /**
     * @var float
     */
    public $levelOfExpertiseCompatibility;

    /**
     * @var float
     */
    public $multilanguageAvailability;

    /**
     * @var float
     */
    public $licenseInclusion;

    /**
     * @var float
     */
    public $publicationMentionedLevel;

    /**
     * @var float
     */
    public $findabilityAndAccessibility;

    /**
     * @var float
     */
    public $userFriendlyAndInteroperable;

    /**
     * @var float
     */
    public $applicability;

    /**
     * @var float
     */
    public $applicableLifeCycleStages;

    /**
     * @var float
     */
    public $applicableLifeCycleRoutesAndTargetTypes;

    /**
     * @var float
     */
    public $plasticSpecificity;

    /**
     * @var float
     */
    public $quantitativeOutput;

    /**
     * @var float
     */
    public $handlingDataGaps;

    /**
     * @var float
     */
    public $timeAndCostEfficiency;

    /**
     * @var float
     */
    public $supportContinuity;

    /**
     * @var float
     */
    public $outputImprovingAdvice;

    /**
     * @var float
     */
    public $completeness;

    /**
     * @var float
     */
    public $ssbdPillars;

    /**
     * @var float
     */
    public $safety;

    /**
     * @var float
     */
    public $environment;

    /**
     * @var float
     */
    public $economic;

    /**
     * @var float
     */
    public $social;

    /**
     * @var string
     */
    public $generalRemarks;

    /**
     * @var string
     */
    public $weaknessesAndGaps;

    /**
     * @var string
     */
    public $partner;

    /**
     * @var float
     */
    public $evaluatorLevelOfExpertise;

    /**
     * @var DateTime
     */
    public $updated;

    /**
     * @var DateTime
     */
    public $created;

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
     * @var string
     */
    public $alpha3;

    /**
     * @var ToolContent[]
     */
    public $content;
}
