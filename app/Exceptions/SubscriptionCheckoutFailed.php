<?php

namespace App\Exceptions;

use RuntimeException;

// The payment could not be started, the message is safe to show to the buyer
class SubscriptionCheckoutFailed extends RuntimeException {}
