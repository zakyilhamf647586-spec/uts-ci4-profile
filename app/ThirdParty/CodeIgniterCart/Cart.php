<?php

namespace CodeIgniterCart;

use CodeIgniter\Session\Session;

class Cart
{
    protected Session $session;
    protected string $sessionKey = 'ci4_cart_contents';

    public function __construct(?Session $session = null)
    {
        $this->session = $session ?? session();
    }

    protected function getStorage(): array
    {
        $storage = $this->session->get($this->sessionKey);

        return is_array($storage) ? $storage : [];
    }

    protected function saveStorage(array $items): void
    {
        $this->session->set($this->sessionKey, $items);
    }

    protected function makeRowId(array $item): string
    {
        $id = (string) ($item['id'] ?? '');
        $options = $item['options'] ?? [];

        return md5($id . '|' . serialize($options));
    }

    protected function normalizeItem(array $item): array
    {
        $qty = max(1, (int) ($item['qty'] ?? 1));
        $price = (float) ($item['price'] ?? 0);

        return [
            'id'       => (string) ($item['id'] ?? ''),
            'qty'      => $qty,
            'price'    => $price,
            'name'     => (string) ($item['name'] ?? ''),
            'options'  => is_array($item['options'] ?? null) ? $item['options'] : [],
        ];
    }

    public function insert(array $data): string
    {
        $item = $this->normalizeItem($data);
        $rowid = $this->makeRowId($item);
        $storage = $this->getStorage();

        if (isset($storage[$rowid])) {
            $storage[$rowid]['qty'] += $item['qty'];
        } else {
            $storage[$rowid] = $item;
        }

        $storage[$rowid]['rowid'] = $rowid;
        $storage[$rowid]['subtotal'] = $storage[$rowid]['qty'] * $storage[$rowid]['price'];

        $this->saveStorage($storage);

        return $rowid;
    }

    public function update(array $data): bool
    {
        $rowid = (string) ($data['rowid'] ?? '');
        if ($rowid === '') {
            return false;
        }

        $storage = $this->getStorage();
        if (! isset($storage[$rowid])) {
            return false;
        }

        if (array_key_exists('qty', $data)) {
            $qty = (int) $data['qty'];
            if ($qty <= 0) {
                unset($storage[$rowid]);
                $this->saveStorage($storage);
                return true;
            }
            $storage[$rowid]['qty'] = $qty;
        }

        if (array_key_exists('price', $data)) {
            $storage[$rowid]['price'] = (float) $data['price'];
        }

        if (array_key_exists('name', $data)) {
            $storage[$rowid]['name'] = (string) $data['name'];
        }

        if (array_key_exists('options', $data) && is_array($data['options'])) {
            $storage[$rowid]['options'] = $data['options'];
        }

        $storage[$rowid]['rowid'] = $rowid;
        $storage[$rowid]['subtotal'] = $storage[$rowid]['qty'] * $storage[$rowid]['price'];

        $this->saveStorage($storage);

        return true;
    }

    public function remove(string $rowid): bool
    {
        $storage = $this->getStorage();

        if (! isset($storage[$rowid])) {
            return false;
        }

        unset($storage[$rowid]);
        $this->saveStorage($storage);

        return true;
    }

    public function destroy(): void
    {
        $this->saveStorage([]);
    }

    public function contents(): array
    {
        $storage = $this->getStorage();

        foreach ($storage as $rowid => &$item) {
            $item['rowid'] = $rowid;
            $item['subtotal'] = ((float) ($item['price'] ?? 0)) * ((int) ($item['qty'] ?? 0));
        }
        unset($item);

        return array_values($storage);
    }

    public function total(): float
    {
        $total = 0.0;

        foreach ($this->getStorage() as $item) {
            $total += ((float) ($item['price'] ?? 0)) * ((int) ($item['qty'] ?? 0));
        }

        return $total;
    }

    public function totalItems(): int
    {
        $count = 0;

        foreach ($this->getStorage() as $item) {
            $count += (int) ($item['qty'] ?? 0);
        }

        return $count;
    }

    public function getItem(string $rowid): ?array
    {
        $storage = $this->getStorage();

        if (! isset($storage[$rowid])) {
            return null;
        }

        $item = $storage[$rowid];
        $item['rowid'] = $rowid;
        $item['subtotal'] = ((float) ($item['price'] ?? 0)) * ((int) ($item['qty'] ?? 0));

        return $item;
    }

    public function hasOptions(string $rowid): bool
    {
        $item = $this->getItem($rowid);

        return ! empty($item['options']);
    }

    public function productOptions(string $rowid): array
    {
        $item = $this->getItem($rowid);

        return $item['options'] ?? [];
    }

    public function formatNumber(float|int $number, int $decimals = 2): string
    {
        return number_format((float) $number, $decimals, ',', '.');
    }
}
