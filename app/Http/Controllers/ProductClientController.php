<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductClientController extends Controller
{
    private $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('API_BASE_URL');
    }

    // Menampilkan daftar produk (GET)



public function index(Request $request)
    {
        try {
            $apiQuery = [];

            if ($request->filled('search')) {
                $apiQuery['search'] = $request->input('search');
            }

            $response = Http::timeout(5)
                ->acceptJson()
                ->get("{$this->baseUrl}/products", $apiQuery);

            $response = Http::withToken(env('API_TOKEN'))
                ->timeout(5)
                ->acceptJson()
                ->get("{$this->baseUrl}/products", $apiQuery);

            if ($response->successful()) {
                $products = $response->json()['data'] ?? [];

                return view('products_client.index', compact('products'));
            }

            return view('products_client.index', ['products' => []])
                ->with('error', 'Gagal memuat API: ' . $response->status());

        } catch (\Exception $e) {
            return view('products_client.index', ['products' => []])
                ->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }




    // Menampilkan form tambah produk
    public function create()
    {
        return view('products_client.create');
    }

    // Menambahkan produk baru (POST)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        try {
            // Mengirim HTTP POST dengan payload data
            $response = Http::timeout(5)->acceptJson()
                ->post("{$this->baseUrl}/products", [
                    'name'        => $request->name,
                    'description' => $request->description,
                    'price'       => $request->price,
                    'stock'       => $request->stock,
                ]);

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', $response->json()['message'] ?? 'Produk berhasil ditambahkan!');
            }

            return back()->withInput()->with('error', 'Gagal simpan ke API.');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    // Mengambil detail produk untuk form edit (GET /{id})
    public function edit(string $id)
    {
        try {
            $response = Http::timeout(5)->acceptJson()
                ->get("{$this->baseUrl}/products/{$id}");

            if ($response->successful()) {
                $product = $response->json()['data'];

                return view('products_client.edit', compact('product'));
            }

            return redirect()->route('client.products.index')
                ->with('error', 'Produk tidak ditemukan di API.');

        } catch (\Exception $e) {
            return redirect()->route('client.products.index')
                ->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    // Mengirim data yang diubah ke API (PUT /{id})
    public function update(Request $request, string $id)
    {
        try {
            $response = Http::timeout(5)->acceptJson()
                ->put("{$this->baseUrl}/products/{$id}", [
                    'name'        => $request->name,
                    'description' => $request->description,
                    'price'       => $request->price,
                    'stock'       => $request->stock,
                ]);

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', 'Produk berhasil diupdate!');
            }

            return back()->withInput()
                ->with('error', 'Gagal mengupdate produk melalui API.');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    // Menghapus data produk (DELETE)
    public function destroy(string $id)
    {
        try {
            // Melakukan request HTTP DELETE ke API
            $response = Http::timeout(5)
                ->acceptJson()
                ->delete("{$this->baseUrl}/products/{$id}");

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', 'Produk berhasil dihapus dari API.');
            }

            return back()->with('error', 'Gagal menghapus data di API.');

        } catch (\Exception $e) {
            return back()->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }
}
