<?php

namespace Infosoft\InfoSubscription\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Specifies a product with quantity and optional unit price for a subscription plan.
*/
class PlanProduct extends PlanProductBase implements Parsable 
{
    /**
     * @var Price|null $unitPrice Represents a flattened DTO version of the Price class.
    */
    private ?Price $unitPrice = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PlanProduct
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PlanProduct {
        return new PlanProduct();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'unitPrice' => fn(ParseNode $n) => $o->setUnitPrice($n->getObjectValue([Price::class, 'createFromDiscriminatorValue'])),
        ]);
    }

    /**
     * Gets the unitPrice property value. Represents a flattened DTO version of the Price class.
     * @return Price|null
    */
    public function getUnitPrice(): ?Price {
        return $this->unitPrice;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeObjectValue('unitPrice', $this->getUnitPrice());
    }

    /**
     * Sets the unitPrice property value. Represents a flattened DTO version of the Price class.
     * @param Price|null $value Value to set for the unitPrice property.
    */
    public function setUnitPrice(?Price $value): void {
        $this->unitPrice = $value;
    }

}
