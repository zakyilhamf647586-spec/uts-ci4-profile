<?php

namespace App\Controllers;

use App\Services\RajaOngkirService;

class TransaksiController extends BaseController
{
    protected $cart;

    protected RajaOngkirService $rajaOngkirService;

    public function __construct()
    {
        helper(['number', 'form']);
        $this->cart = service('cart');
        $this->rajaOngkirService = new RajaOngkirService();
    }

    public function index()
    {
        $data = [
            'title' => 'Keranjang',
            'items' => $this->cart->contents(),
            'total' => $this->cart->total(),
        ];

        return view('v_keranjang', $data);
    }

    public function checkout()
    {
        $search = trim((string) ($this->request->getGet('search') ?? 'semarang'));
        $origin = (string) ($this->request->getGet('origin') ?? '64999');
        $destination = (string) ($this->request->getGet('destination') ?? '65042');
        $weight = (int) ($this->request->getGet('weight') ?? 1000);
        $courier = strtolower(trim((string) ($this->request->getGet('courier') ?? 'jne')));

        $destinationResponse = $this->rajaOngkirService->getDestination($search);
        $costResponse = $this->rajaOngkirService->getCost($origin, $destination, $weight, $courier);

        $destinations = $this->normalizeDestinations($destinationResponse['data'] ?? []);
        $costs = $this->normalizeCosts($costResponse['data'] ?? []);

        $subtotal = (float) $this->cart->total();
        $selectedOngkir = (float) ($costs[0]['cost'] ?? 0);
        $grandTotal = $subtotal + $selectedOngkir;

        return view('v_checkout', [
            'title'               => 'Checkout',
            'items'               => $this->cart->contents(),
            'subtotal'            => $subtotal,
            'search'              => $search,
            'origin'              => $origin,
            'destination'         => $destination,
            'weight'              => $weight,
            'courier'             => $courier,
            'destinations'        => $destinations,
            'costs'               => $costs,
            'selectedOngkir'      => $selectedOngkir,
            'grandTotal'          => $grandTotal,
            'destinationResponse' => $destinationResponse,
            'costResponse'        => $costResponse,
        ]);
    }

    public function cart_add()
    {
        $this->cart->insert([
            'id'      => $this->request->getPost('id'),
            'qty'     => 1,
            'price'   => $this->request->getPost('harga'),
            'name'    => $this->request->getPost('nama'),
            'options' => [
                'foto' => $this->request->getPost('foto'),
            ],
        ]);

        session()->setFlashdata(
            'success',
            'Produk berhasil ditambahkan ke keranjang. <a href="' . base_url('keranjang') . '">Lihat</a>'
        );

        return redirect()->to(base_url('/'));
    }

    public function cart_edit()
    {
        $i = 1;
        foreach ($this->cart->contents() as $item) {
            $qty = $this->request->getPost('qty' . $i++);

            $this->cart->update([
                'rowid' => $item['rowid'],
                'qty'   => $qty,
            ]);
        }

        session()->setFlashdata('success', 'Keranjang berhasil diperbarui');

        return redirect()->to(base_url('keranjang'));
    }

    public function cart_delete($rowid)
    {
        $this->cart->remove($rowid);

        session()->setFlashdata('success', 'Produk berhasil dihapus dari keranjang');

        return redirect()->to(base_url('keranjang'));
    }

    public function cart_clear()
    {
        $this->cart->destroy();

        session()->setFlashdata('success', 'Keranjang berhasil dikosongkan');

        return redirect()->to(base_url('keranjang'));
    }

    protected function normalizeDestinations(array $payload): array
    {
        $rows = $this->extractRows($payload);

        $results = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $id = $row['id']
                ?? $row['destination_id']
                ?? $row['city_id']
                ?? $row['subdistrict_id']
                ?? $row['value']
                ?? null;

            if ($id === null || $id === '') {
                continue;
            }

            $parts = array_filter([
                $row['label'] ?? null,
                $row['name'] ?? null,
                $row['destination'] ?? null,
                $row['subdistrict_name'] ?? null,
                $row['district_name'] ?? null,
                $row['city_name'] ?? null,
                $row['province_name'] ?? null,
            ], static fn ($value) => is_string($value) && trim($value) !== '');

            $label = implode(' - ', array_unique($parts));
            if ($label === '') {
                $label = (string) $id;
            }

            $results[] = [
                'id'    => (string) $id,
                'label' => $label,
                'raw'   => $row,
            ];
        }

        return $results;
    }

    protected function normalizeCosts(array $payload): array
    {
        $rows = $this->extractRows($payload);

        $results = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $service = (string) ($row['service'] ?? $row['code'] ?? $row['name'] ?? '');
            $description = (string) ($row['description'] ?? $row['desc'] ?? '');
            $etd = (string) ($row['etd'] ?? $row['estimate'] ?? '');

            $cost = $row['cost'] ?? $row['price'] ?? $row['tariff'] ?? 0;
            if (is_array($cost)) {
                $cost = $cost['value'] ?? $cost['amount'] ?? ($cost[0]['value'] ?? 0);
            }

            if ($service === '' && $description === '' && (float) $cost === 0.0) {
                continue;
            }

            $results[] = [
                'service'     => $service,
                'description' => $description,
                'cost'        => (float) $cost,
                'etd'         => $etd,
                'raw'         => $row,
            ];
        }

        return $results;
    }

    protected function extractRows(array $payload): array
    {
        if ($this->isListArray($payload)) {
            return $payload;
        }

        foreach (['data', 'results', 'items', 'destinations', 'shipping_costs', 'costs'] as $key) {
            if (isset($payload[$key]) && is_array($payload[$key])) {
                $value = $payload[$key];

                if ($this->isListArray($value)) {
                    return $value;
                }

                return $this->extractRows($value);
            }
        }

        return $payload;
    }

    protected function isListArray(array $array): bool
    {
        return array_keys($array) === range(0, count($array) - 1);
    }
}

