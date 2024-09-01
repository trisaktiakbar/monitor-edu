<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class ItemController extends Controller
{
    public function index()
    {
        $client = new Client();
        $response = $client->request('GET', 'http://django-api-url/items');
        $data = json_decode($response->getBody()->getContents(), true);

        return view('items.index', ['items' => $data]);
    }
}
