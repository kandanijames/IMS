<?php
namespace App\Libraries;

use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;

class PrinterService
{
    protected $printer;

    public function __construct($printerName = null, $ip = null, $port = 9100)
    {
        if ($printerName) {
            // Windows printer by share name
            $connector = new WindowsPrintConnector($printerName);
        } elseif ($ip) {
            // Network printer
            $connector = new NetworkPrintConnector($ip, $port);
        } else {
            throw new \Exception("No printer configured");
        }

        $this->printer = new Printer($connector);
    }

    public function printReceipt($order, $items, $change)
    {
        $p = $this->printer;

        $p->setJustification(Printer::JUSTIFY_CENTER);
        $p->text("MY SHOP NAME\n");
        $p->text("123 Market Street\n");
        $p->text("Tel: 555-1234\n");
        $p->text("-------------------------------\n");

        $p->setJustification(Printer::JUSTIFY_LEFT);
        foreach ($items as $row) {
            $line = sprintf("%-12s %3d x %6.2f", 
                substr($row['name'], 0, 12), 
                $row['qty'], 
                $row['price']
            );
            $p->text($line . "\n");
        }

        $p->text("-------------------------------\n");
        $p->text(sprintf("Subtotal:     %.2f\n", $order['subtotal']));
        $p->text(sprintf("Tax:          %.2f\n", $order['tax']));
        $p->text(sprintf("TOTAL:        %.2f\n", $order['total']));
        $p->text(sprintf("Cash:         %.2f\n", $order['total'] + $change));
        $p->text(sprintf("Change:       %.2f\n", $change));
        $p->text("-------------------------------\n");

        $p->setJustification(Printer::JUSTIFY_CENTER);
        $p->text("Thank you for shopping!\n\n");

        $p->cut();
        $p->close();
    }
}
