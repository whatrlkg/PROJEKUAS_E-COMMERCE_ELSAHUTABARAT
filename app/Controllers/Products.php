<?php
namespace App\Controllers;
use App\Models\ProductModel;
class Products extends BaseController
{
    public function index()
    {
        $m = new ProductModel();
        $cat = $this->request->getGet('kategori');
        $q = $this->request->getGet('q');
        $sort = $this->request->getGet('urut') ?? 'terlaris';
        if ($cat && $cat !== 'Semua') $m->where('category', $cat);
        if ($q) $m->like('name', $q);
        $order = ['terlaris' => ['sold', 'DESC'], 'terbaru' => ['id', 'DESC'],
                  'termurah' => ['price', 'ASC'], 'termahal' => ['price', 'DESC']][$sort] ?? ['sold', 'DESC'];
        $m->orderBy(...$order);
        $items = $m->paginate(12);
        return view('products', ['items' => $items, 'pager' => $m->pager, 'cat' => $cat ?? 'Semua', 'q' => $q, 'sort' => $sort]);
    }
    public function detail($id)
    {
        $products = new ProductModel();
        $product  = $products->find($id);

        if (! $product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('detail', [
            'p'        => $product,
            'variants' => $products->variantList($product),
            'photos'   => $products->photoList($product),
            'related'  => $products->where('id !=', $id)->orderBy('sold', 'DESC')->findAll(4),
        ]);
    }
}
