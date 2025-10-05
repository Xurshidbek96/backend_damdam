<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function getAllInvoices()
    {
        $perPage = request()->query('per_page', 20);
        $page =  request()->query('page', 1);
        $offset = ($page - 1) * $perPage;
        $total = Invoice::count();
        $invoices = InvoiceResource::collection(Invoice::skip($offset)->take($perPage)
            ->orderBy('id', 'DESC')->get());

        return response()->json([
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => ceil($total / $perPage),
            'data' => $invoices,
        ]);
    }

    public function getShowInvoice(Invoice $invoice)
    {
        $data = new InvoiceResource($invoice) ;

        return $this->checkData($data) ;
    }
}
