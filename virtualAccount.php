<?php

namespace Pbo\Marketplace;

require_once('./Payment.php');

use Pbo\Marketplace\Payment;

class virtualAccount extends Payment {

public function pay() {
    return "bayar via va";
 }
}