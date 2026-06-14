<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Создание + показ товаров</title>
</head>
<body>
    <div>
        <h2>Добавить новый товар</h2>
        <form action="{{ route('product.store') }}" method="POST">
            @csrf
            <div>
                <label>Категория</label>
                <select name="category_id" required>
                    <option value="">Выберите категорию</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="margin-top: 10px;">
                <label>Название товара</label>
                <input type="text" name="title" required>
            </div>
            <div style="margin-top: 10px;">
                <label>Описание</label>
                <textarea name="description"></textarea>
            </div>
            <div style="margin-top: 10px;">
                <label>Цена</label>
                <input type="number" step="0.01" name="price" required>
            </div>
            <button type="submit" style="margin-top: 10px;">Сохранить</button>
        </form>
        <hr>
        <h2>Список товаров</h2>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Цена</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            <b>Название - {{ $product->title }}</b>
                            @if($product->description)
                                <p>Описание - {{ $product->description }}</p>
                            @endif
                        </td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ $product->price }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Товаров пока нет</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
