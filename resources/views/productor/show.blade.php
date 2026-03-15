<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <title>Productor</title>
    <style>
        tr:nth-child(even) {
            background: #CCC
        }

        tr:nth-child(odd) {
            background: #FFF
        }
    </style>
</head>
<body>
<div class="page-content browse container-fluid">
    <div class="col-md-12">
        <a href="{{route('productors.index')}}">Home</a>
        <h3>Productor</h3>
        <table>
            <tbody>
            <tr>
                <th>Company</th>
                <td>{{$productor->company->name}}</td>
            </tr>
            </tbody>
        </table>
        <br>
        <h3>Urls</h3>
        <table>
            <thead>
            <tr>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach($productor->urls as $url)
                <tr>
                    <td><a href="{{$url}}">{{$url}}</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <br>
        <h3>Parameters</h3>
        <table>
            <tbody>
            <tr>
                <th>Code</th>
                <td>{{ $productor->parameters['code'] ?? 'null' }}</td>
            </tr>
            <tr>
                <th>Name</th>
                <td>{{ $productor->parameters['name'] ?? 'null' }}</td>
            </tr>
            <tr>
                <th>Size</th>
                <td>{{ $productor->parameters['size'] ?? 'null' }}</td>
            </tr>
            <tr>
                <th>Color</th>
                <td>{{ $productor->parameters['color'] ?? 'null' }}</td>
            </tr>
            <tr>
                <th>Price</th>
                <td>{{ $productor->parameters['price'] ?? 'null' }}</td>
            </tr>
            <tr>
                <th>Images</th>
                <td>{{ $productor->parameters['images'] ?? 'null' }}</td>
            </tr>
            <tr>
                <th>Barcode</th>
                <td>{{ $productor->parameters['barcode'] ?? 'null' }}</td>
            </tr>
            <tr>
                <th>Product</th>
                <td>{{ $productor->parameters['product'] ?? 'null' }}</td>
            </tr>
            <tr>
                <th>Products</th>
                <td>{{ $productor->parameters['products'] ?? 'null' }}</td>
            </tr>
            <tr>
                <th>Quantity</th>
                <td>{{ $productor->parameters['quantity'] ?? 'null' }}</td>
            </tr>
            <tr>
                <th>Categories</th>
                <td>{{ $productor->parameters['categories'] ?? 'null' }}</td>
            </tr>
            <tr>
                <th>Description</th>
                <td>{{ $productor->parameters['description'] ?? 'null' }}</td>
            </tr>
            <tr>
                <th>Multi product</th>
                <td>{{ $productor->parameters['multi_product'] ? 'true' : 'false' }}</td>
            </tr>
            <tr>
                <th>Discount price</th>
                <td>{{ $productor->parameters['discount_price'] ?? 'null' }}</td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Parameters</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="modal-content"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ"
        crossorigin="anonymous">
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"
        integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>
</html>
