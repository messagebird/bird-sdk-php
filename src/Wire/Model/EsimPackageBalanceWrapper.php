<?php

namespace MessageBird\Wire\Model;

/**
 * Package allowance and reported consumption. `total_bytes` is the purchased allowance. `used_bytes`, `remaining_bytes`, and `used_percent` are null until usage is reported, or while a complete supplier inventory confirms the package is absent. A missing coverage in a partial inventory may retain its previous figures. Reports can lag device usage; use `as_of` to show when the balance was updated.
 */
class EsimPackageBalanceWrapper extends EsimPackageBalance
{
}
