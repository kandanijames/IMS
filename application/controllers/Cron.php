<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cron extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Invoice_model');
    }

    /**
     * Run: php index.php cron/cancel_old_invoices
     */
    public function cancel_old_invoices() {
        if (!$this->input->is_cli_request()) {
            echo "This method can only be run from CLI.";
            return;
        }

        $count = $this->Invoice_model->cancel_old_invoices();
        echo "Cancelled $count old unpaid invoices.\n";
    }
}
