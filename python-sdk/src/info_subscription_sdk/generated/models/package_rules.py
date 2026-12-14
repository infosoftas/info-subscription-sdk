from enum import Enum

class PackageRules(str, Enum):
    FixedNumberOfProducts = "FixedNumberOfProducts",
    FreeNumberOfProducts = "FreeNumberOfProducts",
    FixedPrice = "FixedPrice",
    DiscountPercent = "DiscountPercent",
    DiscountAmount = "DiscountAmount",
    AutomaticStop = "AutomaticStop",
    AllowPriceOverride = "AllowPriceOverride",

