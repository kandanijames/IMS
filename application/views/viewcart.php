<?php
defined('BASEPATH') OR exit('No direct script access allowed');

foreach ($this->cart->contents() as $item):
    echo $item['name'] . ' - Qty: ' . $item['qty'] . ' - Price: ' . $item['price'];
endforeach;
