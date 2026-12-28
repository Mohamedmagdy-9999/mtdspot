@extends('website.layout')

@section('title', $category->name_en)

@section('content')
<main>
    <div class="page-header">
        <div class="container">
            <h1>{{ $category->name_en }}</h1>
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a><span>/</span><span>{{ $category->name_en }}</span>
            </nav>
        </div>
    </div>

    <div class="container">
        <nav class="chips" aria-label="Categories">
            @foreach(App\Models\Category::latest()->get() as $item)
                <a href="{{ route('single_category', $item->id) }}" class="chip {{ $item->id == $category->id ? 'is-active' : '' }}">{{ $item->name_en }}</a>
            @endforeach
        </nav>

        <div class="toolbar">
            <input type="number" min="0" id="min-price" class="form__input" placeholder="Min price" aria-label="Minimum price">
            <input type="number" min="0" id="max-price" class="form__input" placeholder="Max price" aria-label="Maximum price">
            <select id="rating" class="form__input" aria-label="Rating">
                <option value="0">All ratings</option>
                <option value="4">4 stars and up</option>
            </select>
            <select id="sort" class="form__input" aria-label="Sort by">
                <option value="">Newest</option>
                <option value="asc">Price: low to high</option>
                <option value="desc">Price: high to low</option>
            </select>
            <span class="toolbar__count" id="count"></span>
        </div>

        <div class="grid grid--products" id="products">
            @foreach($category->products->sortByDesc('created_at') as $product)
                @include('website.partials.product-card', ['product' => $product])
            @endforeach
        </div>
        <div class="grid" id="no-results" hidden>
            <div class="empty">
                <i class="fas fa-magnifying-glass"></i>
                <h3>No products found</h3>
                <p>Try another price range or category.</p>
                <a href="{{ route('home') }}" class="btn btn--primary">Back to home</a>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const grid = document.getElementById('products');
    const cards = Array.from(grid.children);
    const field = (id) => document.getElementById(id);

    function apply() {
        const min = parseFloat(field('min-price').value) || 0;
        const max = parseFloat(field('max-price').value) || Infinity;
        const rating = Number(field('rating').value);
        const sort = field('sort').value;

        const ordered = sort
            ? [...cards].sort((a, b) => (sort === 'asc' ? 1 : -1) * (a.dataset.price - b.dataset.price))
            : cards;

        let visible = 0;
        ordered.forEach((card) => {
            const price = Number(card.dataset.price);
            card.hidden = price < min || price > max || Number(card.dataset.rating) < rating;
            if (!card.hidden) visible++;
            grid.appendChild(card);
        });

        field('count').textContent = visible + (visible === 1 ? ' product' : ' products');
        field('no-results').hidden = visible > 0;
    }

    ['min-price', 'max-price', 'rating', 'sort'].forEach((id) => field(id).addEventListener('input', apply));
    apply();
})();
</script>
@endpush
