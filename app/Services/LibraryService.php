<?php

namespace App\Services;

use Config\LibraryApi;

class LibraryService
{
    protected $client;
    protected $baseURL;

    public function __construct()
    {
        $this->client = \Config\Services::curlrequest();
        $config = new LibraryApi();

        $this->baseURL = $config->baseURL;
    }

    // 🔥 GET semua buku
    public function getBooks()
    {
        $response = $this->client->get($this->baseURL . 'books');
        return json_decode($response->getBody(), true);
    }

    // 🔥 GET detail buku
    public function getBook($id)
    {
        $response = $this->client->get($this->baseURL . 'books/' . $id);
        return json_decode($response->getBody(), true);
    }

    // 🔥 POST buku
    public function createBook($data)
    {
        $response = $this->client->post($this->baseURL . 'books', [
            'json' => $data
        ]);

        return json_decode($response->getBody(), true);
    }
}