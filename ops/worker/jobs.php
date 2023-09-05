<?php

// Job name => where it goes. "months" lists the months a job is due, on the first day.
return [
    'stock.close' => ['area' => 'receivings', 'verb' => 'close', 'noun' => 'Period', 'months' => [1, 7], 'enabled' => true],
    'promo.sms'   => ['area' => 'customers', 'verb' => 'sms', 'noun' => 'Blast', 'months' => [11], 'enabled' => false], // SMS contract ended in 2024
];
