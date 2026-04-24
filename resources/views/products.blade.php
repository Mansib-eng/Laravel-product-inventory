<!DOCTYPE html>
<html>
<head>
    <title>Product Inventory</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Product Inventory</h2>

    <div class="card mb-4">
        <div class="card-header">
            Add Product
        </div>

        <div class="card-body">
            <form id="productForm">
                <input type="hidden" id="product_id">

                <div class="mb-3">
                    <label class="form-label">Product name</label>
                    <input type="text" id="product_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity in stock</label>
                    <input type="number" id="quantity" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price per item</label>
                    <input type="number" step="0.01" id="price" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary" id="submitBtn">
                    Save Product
                </button>
            </form>
        </div>
    </div>

    <h4>Submitted Products</h4>

    <table class="table table-bordered table-striped bg-white">
        <thead>
        <tr>
            <th>Product name</th>
            <th>Quantity in stock</th>
            <th>Price per item</th>
            <th>Datetime submitted</th>
            <th>Total value number</th>
            <th>Action</th>
        </tr>
        </thead>

        <tbody id="productTable"></tbody>
    </table>
</div>

<script>
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function loadProducts() {
        fetch('/products')
            .then(response => response.json())
            .then(products => {
                let rows = '';
                let grandTotal = 0;

                products.forEach(product => {
                    grandTotal += Number(product.total_value);

                    rows += `
                        <tr>
                            <td>${product.product_name}</td>
                            <td>${product.quantity}</td>
                            <td>${product.price}</td>
                            <td>${product.datetime}</td>
                            <td>${Number(product.total_value).toFixed(2)}</td>
                            <td>
                                <button class="btn btn-sm btn-warning"
                                    onclick="editProduct('${product.id}', '${product.product_name}', '${product.quantity}', '${product.price}')">
                                    Edit
                                </button>
                            </td>
                        </tr>
                    `;
                });

                rows += `
                    <tr class="table-dark">
                        <td colspan="4" class="text-end"><strong>Grand Total</strong></td>
                        <td><strong>${grandTotal.toFixed(2)}</strong></td>
                        <td></td>
                    </tr>
                `;

                document.getElementById('productTable').innerHTML = rows;
            });
    }

    document.getElementById('productForm').addEventListener('submit', function(e) {
        e.preventDefault();

        let id = document.getElementById('product_id').value;

        let data = {
            product_name: document.getElementById('product_name').value,
            quantity: document.getElementById('quantity').value,
            price: document.getElementById('price').value
        };

        let url = id ? `/products/${id}` : '/products';
        let method = id ? 'PUT' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            document.getElementById('productForm').reset();
            document.getElementById('product_id').value = '';
            document.getElementById('submitBtn').innerText = 'Save Product';
            loadProducts();
        });
    });

    function editProduct(id, name, quantity, price) {
        document.getElementById('product_id').value = id;
        document.getElementById('product_name').value = name;
        document.getElementById('quantity').value = quantity;
        document.getElementById('price').value = price;
        document.getElementById('submitBtn').innerText = 'Update Product';
    }

    loadProducts();
</script>

</body>
</html>