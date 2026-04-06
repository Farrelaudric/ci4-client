<?php

namespace App\Controllers;

use App\Services\LibraryService;

class BookController extends BaseController
{
    protected $libraryService;

    public function __construct()
    {
        $this->libraryService = new LibraryService();
    }

    // 🔥 TAMPILKAN SEMUA BUKU
    public function index()
    {
        $books = $this->libraryService->getBooks();

        return view('books', [
            'books' => $books
        ]);
    }

    // 🔥 DETAIL BUKU
    public function show($id)
    {
        $book = $this->libraryService->getBook($id);

        return view('book_detail', [
            'book' => $book['data'] ?? $book
        ]);
    }

    // 🔥 FORM TAMBAH (opsional kalau ada)
    public function create()
    {
        return view('book_form');
    }

    // 🔥 SIMPAN DATA (POST ke Laravel API)
    public function store()
    {
        $data = [
            'title'       => $this->request->getPost('title'),
            'author'      => $this->request->getPost('author'),
            'isbn'        => $this->request->getPost('isbn'),
            'category'    => $this->request->getPost('category'),
            'publisher'   => $this->request->getPost('publisher'),
            'year'        => $this->request->getPost('year'),
            'stock'       => $this->request->getPost('stock'),
            'description' => $this->request->getPost('description'),
        ];

        $this->libraryService->createBook($data);

        return redirect()->to('/books');
    }
}