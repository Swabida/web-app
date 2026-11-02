<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Laravel App</title>
    <script src="https://jsdelivr.net"></script>
</head>
<body class="bg-slate-50 p-10">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-extrabold text-slate-900 mb-6">Our Store Inventory</h1>

        <div class="grid gap-6 md:grid-cols-2">
            @foreach($products as $product)
                <div class="bg-white p-6 rounded-xl shadow-xs border border-slate-200">
                    <h2 class="text-xl font-bold text-indigo-600">{{ $product->name }}</h2>
                    <p class="text-emerald-600 font-semibold my-1">${{ $product->price }}</p>
                    <p class="text-slate-600 text-sm mt-2">{{ $product->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
