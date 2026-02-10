<?php

namespace App\Controllers;

class berita extends BaseController
{
    public function details($id = null)
    {
        $data = [
            'id' => $id,
            'title' => 'Detail Berita'
        ];
        
        return view('berita', $data);
    }
}