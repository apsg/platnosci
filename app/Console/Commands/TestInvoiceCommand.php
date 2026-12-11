<?php
namespace App\Console\Commands;

use App\Domains\Invoices\Invoice;
use App\Domains\Payments\Models\InvoiceRequest;
use Illuminate\Console\Command;

class TestInvoiceCommand extends Command
{
    protected $signature = 'test:invoice';

    protected $description = 'Test the invoice functionality';

    public function handle()
    {
        $this->info('Testing invoice functionality...');

        $invoiceRequest = InvoiceRequest::find(2078);

        $invoice = new Invoice($invoiceRequest);

        dd($invoice->getAttributes());

        $this->info('Invoice functionality tested successfully.');
    }
}
