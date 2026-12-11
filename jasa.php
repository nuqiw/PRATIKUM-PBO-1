<?php

namespace Pbo\Marketplace;

require_once('./PropertyConstant.php');
require_once('./Payment.php');

use Pbo\Marketplace\product;
use Pbo\Marketplace\Payment;

class jasa {

  use product;

  public function payment(Payment $payment) {
    return $payment->pay();
    
  }
}



