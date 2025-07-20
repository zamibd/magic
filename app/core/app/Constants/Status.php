<?php

namespace App\Constants;

class Status
{

    const ENABLE = 1;
    const DISABLE = 0;

    const YES = 1;
    const NO = 0;

    const VERIFIED = 1;
    const UNVERIFIED = 0;

    const PAYMENT_INITIATE = 0;
    const PAYMENT_SUCCESS = 1;
    const PAYMENT_PENDING = 2;
    const PAYMENT_REJECT = 3;

    const TICKET_OPEN = 0;
    const TICKET_ANSWER = 1;
    const TICKET_REPLY = 2;
    const TICKET_CLOSE = 3;

    const PRIORITY_LOW = 1;
    const PRIORITY_MEDIUM = 2;
    const PRIORITY_HIGH = 3;

    const USER_ACTIVE = 1;
    const USER_BAN = 0;

    const KYC_UNVERIFIED = 0;
    const KYC_PENDING = 2;
    const KYC_VERIFIED = 1;

    const GOOGLE_PAY = 5001;

    const CUR_BOTH = 1;
    const CUR_TEXT = 2;
    const CUR_SYM = 3;

    const PENDING = 0;
    const APPROVED = 1;
    const REJECTED = 2;

    const UNPAID = 0;
    const PAID = 1;
    const CANCELED = 3;

    const ACCOUNT_RUNNING  = 1;
    const ACCOUNT_MATURED  = 2;
    const ACCOUNT_CLOSED   = 0;

    const INSTALLMENT_UNPAID = 0;
    const INSTALLMENT_PAID = 1;

    const POINT_AVAILABLE = 1;
    const POINT_EXPIRED = 0;

    const REDEEM_ACTIVE = 1;
    const REDEEM_USED = 2;
    const REDEEM_EXPIRED = 3;

    const FIXED_VALUE = 1;
    const PERCENT_VALUE = 2;

    const INSURANCE_PENDING = 0;
    const INSURANCE_COMPLETED = 1;
    const INSURANCE_CANCELED = 2;

    const CASHBACK = 'cashback';
}
