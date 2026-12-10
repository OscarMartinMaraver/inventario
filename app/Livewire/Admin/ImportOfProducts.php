<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class ImportOfProducts extends Component
{


    public function downloadTemplate()
    {
       return Excel::download(new \App\Exports\ProductsTemplateExport(), 'products_template.xlsx');
    }
    public function render()
    {
        return view('livewire.admin.import-of-products');
    }
}
