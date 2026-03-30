@extends('products.app')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h1 style="margin: 0; font-size: 28px; letter-spacing: -1px;">Inventory Management</h1>
        <p style="color: var(--text-dim); margin-top: 5px;">Track and manage your products in real time.</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn-primary">+ Add New Product</a>
</div>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px;">
    <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--glass-border); padding: 20px; border-radius: 16px;">
        <div style="color: var(--text-dim); font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Total Products</div>
        <div style="font-size: 24px; font-weight: 700; margin-top: 8px;">{{ $totalProducts }}</div>
    </div>

    <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--glass-border); padding: 20px; border-radius: 16px;">
        <div style="color: var(--text-dim); font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Total Stock</div>
        <div style="font-size: 24px; font-weight: 700; margin-top: 8px;">{{ $totalStock }} <span style="font-size: 14px; color: var(--text-dim);">pcs</span></div>
    </div>

    <div style="background: {{ $lowStockCount > 0 ? 'rgba(239, 68, 68, 0.1)' : 'rgba(255,255,255,0.03)' }}; border: 1px solid {{ $lowStockCount > 0 ? '#ef4444' : 'var(--glass-border)' }}; padding: 20px; border-radius: 16px;">
        <div style="color: {{ $lowStockCount > 0 ? '#ef4444' : 'var(--text-dim)' }}; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Low Stock Alerts</div>
        <div style="font-size: 24px; font-weight: 700; margin-top: 8px; color: {{ $lowStockCount > 0 ? '#ef4444' : 'white' }};">{{ $lowStockCount }}</div>
    </div>
</div>

<form action="{{ route('products.index') }}" method="GET" style="display: flex; gap: 12px; margin-bottom: 30px;">
    <input type="text" name="search" placeholder="Search by product name..." value="{{ request('search') }}" 
           style="flex: 1; padding: 14px; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); border-radius: 12px; color: white;">
    <button type="submit" class="btn-primary" style="border: none; cursor: pointer; padding: 0 25px;">Search</button>
    @if(request('search'))
        <a href="{{ route('products.index') }}" class="btn-primary" style="background: #475569;">Reset</a>
    @endif
</form>

@if(session('success'))
    <div id="success-alert" style="padding: 15px; background: rgba(56, 189, 248, 0.1); border: 1px solid var(--accent-blue); border-radius: 12px; color: var(--accent-blue); margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

<table>
    <thead>
        <tr>
            <th>Product Details</th>
            <th>Status</th>
            <th>Unit Price</th>
            <th>Stock Level</th>
            <th style="text-align: right;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
        <tr>
            <td>
                <div style="font-weight: 600; font-size: 16px;">{{ $product->productname }}</div>
                <div style="font-size: 11px; color: var(--text-dim);">ID: #{{ $product->id }}</div>
            </td>
            <td>
                @if($product->quantity < 5)
                    <span style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;">LOW STOCK</span>
                @else
                    <span style="background: rgba(34, 197, 94, 0.1); color: #22c55e; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;">IN STOCK</span>
                @endif
            </td>
            <td style="color: var(--accent-blue); font-weight: 600;">₱{{ number_format($product->price, 2) }}</td>
            <td>
                <span style="background: rgba(255,255,255,0.05); padding: 6px 12px; border-radius: 8px; font-size: 13px;">
                    {{ $product->quantity }} pcs
                </span>
            </td>
            <td style="text-align: right;">
                <a href="{{ route('products.edit', $product->id) }}" style="color: var(--text-dim); text-decoration: none; margin-right: 15px; font-size: 13px;">Edit</a>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete this product permanently?')" 
                            style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 13px; font-weight: 600;">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align: center; padding: 50px; color: var(--text-dim);">
                No products found in the database.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<script>
    setTimeout(function() {
        const alert = document.getElementById('success-alert');
        if (alert) {
            alert.style.transition = "opacity 0.6s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 600);
        }
    }, 3000);
</script>
@endsection