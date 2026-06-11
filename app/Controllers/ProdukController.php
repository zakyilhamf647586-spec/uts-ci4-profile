<?php

namespace App\Controllers;

use App\Models\ProductModel;
use Dompdf\Dompdf;

class ProdukController extends BaseController
{
    protected ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        helper(['form', 'number']);
    }

    private function rules(): array
    {
        return [
            'nama' => [
                'rules'  => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required'   => 'Nama produk wajib diisi.',
                    'min_length' => 'Nama produk minimal 3 karakter.',
                    'max_length' => 'Nama produk maksimal 255 karakter.',
                ],
            ],
            'harga' => [
                'rules'  => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required'      => 'Harga wajib diisi.',
                    'numeric'       => 'Harga harus berupa angka.',
                    'greater_than'  => 'Harga harus lebih dari 0.',
                ],
            ],
            'jumlah' => [
                'rules'  => 'required|integer|greater_than_equal_to[0]',
                'errors' => [
                    'required'             => 'Jumlah wajib diisi.',
                    'integer'              => 'Jumlah harus berupa angka bulat.',
                    'greater_than_equal_to' => 'Jumlah minimal 0.',
                ],
            ],
            'foto' => [
                'rules'  => 'permit_empty|max_length[255]',
                'errors' => [
                    'max_length' => 'Nama file foto maksimal 255 karakter.',
                ],
            ],
        ];
    }

    public function index()
    {
        return view('produk/index', [
            'title'    => 'Produk',
            'products' => $this->productModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function download()
    {
        $products = $this->productModel->orderBy('id', 'ASC')->findAll();
        $html = view('produk/download_pdf', [
            'products' => $products,
        ]);

        $filename = date('Y-m-d-H-i-s') . '-produk.pdf';

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream($filename, [
            'Attachment' => true,
        ]);
    }

    public function create()
    {
        return view('v_produk_form', [
            'title'      => 'Tambah Produk',
            'action'     => site_url('produk/store'),
            'product'    => null,
            'validation' => session()->getFlashdata('validation'),
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules())) {
            return view('v_produk_form', [
                'title'      => 'Tambah Produk',
                'action'     => site_url('produk/store'),
                'product'    => null,
                'validation' => $this->validator,
            ]);
        }

        $this->productModel->insert([
            'nama'   => trim((string) $this->request->getPost('nama')),
            'harga'  => (float) $this->request->getPost('harga'),
            'jumlah' => (int) $this->request->getPost('jumlah'),
            'foto'   => trim((string) $this->request->getPost('foto')) ?: null,
        ]);

        return redirect()->to(site_url('produk'))->with('success', 'Data produk berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $product = $this->productModel->find($id);

        if (! $product) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan.');
        }

        return view('v_produk_form', [
            'title'      => 'Edit Produk',
            'action'     => site_url('produk/update/' . $id),
            'product'    => $product,
            'validation' => session()->getFlashdata('validation'),
        ]);
    }

    public function update(int $id)
    {
        $product = $this->productModel->find($id);

        if (! $product) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan.');
        }

        if (! $this->validate($this->rules())) {
            return view('v_produk_form', [
                'title'      => 'Edit Produk',
                'action'     => site_url('produk/update/' . $id),
                'product'    => $product,
                'validation' => $this->validator,
            ]);
        }

        $this->productModel->update($id, [
            'nama'   => trim((string) $this->request->getPost('nama')),
            'harga'  => (float) $this->request->getPost('harga'),
            'jumlah' => (int) $this->request->getPost('jumlah'),
            'foto'   => trim((string) $this->request->getPost('foto')) ?: null,
        ]);

        return redirect()->to(site_url('produk'))->with('success', 'Data produk berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $product = $this->productModel->find($id);

        if (! $product) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan.');
        }

        $this->productModel->delete($id);

        return redirect()->to(site_url('produk'))->with('success', 'Data produk berhasil dihapus.');
    }
}
